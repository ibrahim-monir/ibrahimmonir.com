<?php

namespace Tests\Feature;

use App\Models\BqCourse;
use App\Models\BqEnrollment;
use App\Models\BqLesson;
use App\Models\BqPayment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BaytulQuranTest extends TestCase
{
    use RefreshDatabase;

    private function makeCourseWithLessons(): BqCourse
    {
        $course = BqCourse::create([
            'slug' => 'test-tajwid-course',
            'title_bn' => 'টেস্ট তাজবিদ কোর্স',
            'title_en' => 'Test Tajwid Course',
            'category' => 'তিলাওয়াত',
            'level' => 'সকল স্তর',
            'price' => 2500,
            'old_price' => 4000,
            'features' => "লাইভ ক্লাস\nসার্টিফিকেট",
            'is_active' => true,
            'sort_order' => 99,
        ]);

        BqLesson::create([
            'course_id' => $course->id,
            'title' => 'ফ্রি পরিচিতি লেসন',
            'video_url' => 'https://example.com/free-lesson',
            'duration_min' => 10,
            'is_free' => true,
            'sort_order' => 1,
        ]);

        BqLesson::create([
            'course_id' => $course->id,
            'title' => 'লক করা লেসন',
            'video_url' => 'https://example.com/locked-lesson',
            'duration_min' => 30,
            'is_free' => false,
            'sort_order' => 2,
        ]);

        return $course;
    }

    private function enrollPayload(array $overrides = []): array
    {
        return array_merge([
            'course_slug' => 'test-tajwid-course',
            'name' => 'টেস্ট শিক্ষার্থী',
            'email' => 'student@example.com',
            'password' => 'secret-password',
            'phone' => '01700000000',
            'payment_method' => 'bkash',
            'txn_id' => 'TXN123456',
        ], $overrides);
    }

    public function test_courses_list_includes_seeded_and_active_courses_without_video_urls(): void
    {
        $this->makeCourseWithLessons();

        $response = $this->getJson('/api/quran-academy/courses')
            ->assertOk()
            ->assertJsonFragment(['slug' => 'test-tajwid-course'])
            // Seeded by the Quran Academy migration.
            ->assertJsonFragment(['slug' => 'quran-hifz-program']);

        $this->assertStringNotContainsString('locked-lesson', $response->getContent());

        $this->getJson('/api/quran-academy/courses/test-tajwid-course')
            ->assertOk()
            ->assertJsonPath('course.slug', 'test-tajwid-course')
            ->assertJsonPath('course.lessons.0.is_free', true)
            ->assertJsonPath('course.lessons.1.locked', true)
            ->assertJsonMissing(['video_url' => 'https://example.com/locked-lesson']);

        $this->getJson('/api/quran-academy/teachers')->assertOk();
        $this->getJson('/api/quran-academy/stats')
            ->assertOk()
            ->assertJsonPath('stats.courses', BqCourse::where('is_active', true)->count());
    }

    public function test_enroll_creates_student_pending_enrollment_and_pending_payment(): void
    {
        $course = $this->makeCourseWithLessons();

        $this->postJson('/api/quran-academy/enroll', $this->enrollPayload())
            ->assertCreated()
            ->assertJsonStructure(['token', 'user', 'enrollment', 'course', 'message'])
            ->assertJsonPath('user.role', 'student')
            ->assertJsonPath('enrollment.status', 'pending')
            ->assertJsonPath('course.slug', 'test-tajwid-course');

        $user = User::where('email', 'student@example.com')->first();
        $this->assertNotNull($user);
        $this->assertSame('student', $user->role);

        $enrollment = BqEnrollment::where('user_id', $user->id)
            ->where('course_id', $course->id)
            ->first();
        $this->assertNotNull($enrollment);
        $this->assertSame('pending', $enrollment->status);
        $this->assertSame('2500.00', (string) $enrollment->amount);

        $payment = BqPayment::where('enrollment_id', $enrollment->id)->first();
        $this->assertNotNull($payment);
        $this->assertSame('bkash', $payment->method);
        $this->assertSame('TXN123456', $payment->txn_id);
        $this->assertSame('pending', $payment->status);
    }

    public function test_duplicate_enrollment_is_blocked_and_wrong_password_rejected(): void
    {
        $this->makeCourseWithLessons();

        $this->postJson('/api/quran-academy/enroll', $this->enrollPayload())
            ->assertCreated();

        // Same student, same course again → 422, no second enrollment/payment.
        $this->postJson('/api/quran-academy/enroll', $this->enrollPayload())
            ->assertStatus(422);

        $this->assertSame(1, BqEnrollment::count());
        $this->assertSame(1, BqPayment::count());

        // Existing email with a wrong password must not enroll anyone.
        $this->postJson('/api/quran-academy/enroll', $this->enrollPayload([
            'course_slug' => 'quran-hifz-program',
            'password' => 'wrong-password',
        ]))->assertStatus(422);

        $this->assertSame(1, BqEnrollment::count());
    }

    public function test_lessons_stay_locked_until_enrollment_is_active(): void
    {
        $course = $this->makeCourseWithLessons();
        $lockedLesson = BqLesson::where('course_id', $course->id)
            ->where('is_free', false)->first();

        $this->postJson('/api/quran-academy/enroll', $this->enrollPayload())
            ->assertCreated();

        $student = User::where('email', 'student@example.com')->first();

        // Pending enrollment: free lesson open, paid lesson locked (no URL).
        $this->actingAs($student, 'sanctum')
            ->getJson('/api/quran-academy/my-courses/test-tajwid-course/lessons')
            ->assertOk()
            ->assertJsonPath('has_access', false)
            ->assertJsonPath('enrollment_status', 'pending')
            ->assertJsonPath('lessons.0.video_url', 'https://example.com/free-lesson')
            ->assertJsonPath('lessons.1.locked', true)
            ->assertJsonPath('lessons.1.video_url', null);

        // Completing a locked lesson is forbidden.
        $this->actingAs($student, 'sanctum')
            ->postJson('/api/quran-academy/lessons/' . $lockedLesson->id . '/complete')
            ->assertForbidden();

        // Admin verifies payment + activates enrollment → lessons unlock.
        BqEnrollment::where('user_id', $student->id)
            ->where('course_id', $course->id)
            ->update(['status' => 'active']);

        $this->actingAs($student, 'sanctum')
            ->getJson('/api/quran-academy/my-courses/test-tajwid-course/lessons')
            ->assertOk()
            ->assertJsonPath('has_access', true)
            ->assertJsonPath('lessons.1.locked', false)
            ->assertJsonPath('lessons.1.video_url', 'https://example.com/locked-lesson');

        $this->actingAs($student, 'sanctum')
            ->postJson('/api/quran-academy/lessons/' . $lockedLesson->id . '/complete')
            ->assertOk()
            ->assertJsonPath('completed_lessons', 1)
            ->assertJsonPath('total_lessons', 2)
            ->assertJsonPath('percent', 50);

        $this->actingAs($student, 'sanctum')
            ->getJson('/api/quran-academy/me')
            ->assertOk()
            ->assertJsonPath('role', 'student')
            ->assertJsonPath('enrollments.0.status', 'active')
            ->assertJsonPath('enrollments.0.progress.percent', 50);
    }
}
