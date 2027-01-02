<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\BqCourse;
use App\Models\BqEnrollment;
use App\Models\BqLesson;
use App\Models\BqLessonProgress;
use App\Models\BqPayment;
use App\Models\BqTeacher;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

/**
 * Quran Academy — Online Quran Learning Platform API.
 *
 * Public: course catalog, course detail (lesson list WITHOUT video URLs),
 * teachers, stats, enrollment (creates a student account + pending payment).
 * Authenticated (Sanctum): student dashboard, unlocked lessons, lesson
 * completion, teacher dashboard + adding lessons.
 *
 * Lesson access rule: admin, the course's own teacher, or a student with an
 * ACTIVE enrollment (admin activates after verifying payment). Free preview
 * lessons are open to any signed-in user.
 */
class BaytulQuranController extends Controller
{
    /** GET /api/quran-academy/courses */
    public function courses(): JsonResponse
    {
        $courses = BqCourse::query()
            ->active()
            ->with('teacher:id,name,title,photo,expertise')
            ->withCount(['lessons', 'enrollments'])
            ->orderByDesc('is_featured')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->map(fn (BqCourse $course) => $this->coursePayload($course));

        return response()->json([
            'data' => $courses,
            'courses' => $courses,
        ]);
    }

    /** GET /api/quran-academy/courses/{slug} — lessons listed, video URLs hidden. */
    public function course(string $slug): JsonResponse
    {
        $course = BqCourse::query()
            ->active()
            ->with('teacher:id,name,title,bio,photo,expertise')
            ->withCount(['lessons', 'enrollments'])
            ->where('slug', $slug)
            ->first();

        if (! $course) {
            return response()->json(['message' => 'কোর্সটি পাওয়া যায়নি।'], 404);
        }

        $payload = $this->coursePayload($course);
        $payload['lessons'] = $course->lessons()
            ->get(['id', 'course_id', 'title', 'description', 'duration_min', 'is_free', 'sort_order'])
            ->map(fn (BqLesson $lesson) => [
                'id' => $lesson->id,
                'title' => $lesson->title,
                'description' => $lesson->description,
                'duration_min' => (int) $lesson->duration_min,
                'is_free' => (bool) $lesson->is_free,
                'sort_order' => (int) $lesson->sort_order,
                'locked' => ! $lesson->is_free,
            ])
            ->all();

        return response()->json([
            'data' => $payload,
            'course' => $payload,
        ]);
    }

    /** GET /api/quran-academy/teachers */
    public function teachers(): JsonResponse
    {
        $teachers = BqTeacher::query()
            ->active()
            ->withCount('courses')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get(['id', 'name', 'title', 'bio', 'expertise', 'photo', 'sort_order']);

        return response()->json([
            'data' => $teachers,
            'teachers' => $teachers,
        ]);
    }

    /** GET /api/quran-academy/stats */
    public function stats(): JsonResponse
    {
        $stats = [
            'courses' => BqCourse::active()->count(),
            'teachers' => BqTeacher::active()->count(),
            'lessons' => BqLesson::count(),
            'students' => User::where('role', 'student')->count(),
            'enrollments' => BqEnrollment::count(),
            'active_enrollments' => BqEnrollment::where('status', 'active')->count(),
        ];

        return response()->json(array_merge($stats, ['stats' => $stats]));
    }

    /**
     * POST /api/quran-academy/enroll
     *
     * Creates (or reuses, after password check) a student account, a pending
     * enrollment and a pending payment. Admin verifies the payment and
     * activates the enrollment from Filament → Quran Academy → Enrollments.
     */
    public function enroll(Request $request): JsonResponse
    {
        $data = $request->validate([
            'course_slug' => ['required', 'string'],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'password' => ['required', 'string', 'min:8'],
            'phone' => ['required', 'string', 'max:30'],
            'guardian_name' => ['nullable', 'string', 'max:255'],
            'age' => ['nullable', 'integer', 'min:3', 'max:100'],
            'address' => ['nullable', 'string', 'max:500'],
            'schedule' => ['nullable', 'string', 'max:255'],
            'payment_method' => ['required', 'in:' . implode(',', BqPayment::METHODS)],
            // COD needs no transaction id; every other method does.
            'txn_id' => ['nullable', 'string', 'max:100', 'required_unless:payment_method,cod'],
        ]);

        $course = BqCourse::active()->where('slug', $data['course_slug'])->first();
        if (! $course) {
            return response()->json([
                'message' => 'কোর্সটি পাওয়া যায়নি অথবা এখন ভর্তি বন্ধ আছে।',
                'errors' => ['course_slug' => ['কোর্সটি পাওয়া যায়নি অথবা এখন ভর্তি বন্ধ আছে।']],
            ], 422);
        }

        $user = User::where('email', $data['email'])->first();
        if ($user && ! Hash::check($data['password'], $user->password)) {
            return response()->json([
                'message' => 'এই ইমেইলে আগেই অ্যাকাউন্ট আছে, কিন্তু পাসওয়ার্ড মিলছে না। সঠিক পাসওয়ার্ড দিন অথবা অন্য ইমেইল ব্যবহার করুন।',
                'errors' => ['email' => ['এই ইমেইলে আগেই অ্যাকাউন্ট আছে, কিন্তু পাসওয়ার্ড মিলছে না।']],
            ], 422);
        }

        if ($user) {
            $existing = BqEnrollment::where('user_id', $user->id)
                ->where('course_id', $course->id)
                ->first();
            if ($existing && $existing->status !== 'cancelled') {
                return response()->json([
                    'message' => 'আপনি ইতিমধ্যে এই কোর্সে ভর্তি আছেন। ড্যাশবোর্ড থেকে কোর্সটি দেখুন।',
                    'errors' => ['course_slug' => ['আপনি ইতিমধ্যে এই কোর্সে ভর্তি আছেন।']],
                ], 422);
            }
        }

        [$user, $enrollment, $payment] = DB::transaction(function () use ($data, $course, $user) {
            if (! $user) {
                $user = User::create([
                    'name' => $data['name'],
                    'email' => $data['email'],
                    'password' => $data['password'], // hashed by model cast
                    'role' => 'student',
                ]);
            }

            // A previously cancelled enrollment is reactivated instead of
            // violating the unique(user_id, course_id) constraint.
            $enrollment = BqEnrollment::updateOrCreate(
                ['user_id' => $user->id, 'course_id' => $course->id],
                [
                    'student_name' => $data['name'],
                    'phone' => $data['phone'],
                    'email' => $data['email'],
                    'guardian_name' => $data['guardian_name'] ?? null,
                    'age' => $data['age'] ?? null,
                    'address' => $data['address'] ?? null,
                    'schedule' => $data['schedule'] ?? null,
                    'status' => 'pending',
                    'amount' => $course->price,
                ]
            );

            $payment = BqPayment::create([
                'enrollment_id' => $enrollment->id,
                'method' => $data['payment_method'],
                'txn_id' => $data['txn_id'] ?? null,
                'amount' => $course->price,
                'status' => 'pending',
            ]);

            return [$user, $enrollment, $payment];
        });

        return response()->json([
            'message' => 'ভর্তির আবেদন সফলভাবে জমা হয়েছে। পেমেন্ট যাচাই শেষে আপনার এনরোলমেন্ট সক্রিয় করা হবে, ইনশাআল্লাহ।',
            'token' => $user->createToken('quran-academy')->plainTextToken,
            'user' => $this->userPayload($user),
            'enrollment' => $enrollment,
            'payment' => $payment,
            'course' => $this->coursePayload($course->loadMissing('teacher')),
        ], 201);
    }

    /** GET /api/quran-academy/me — student dashboard. */
    public function me(Request $request): JsonResponse
    {
        $user = $request->user();

        $enrollments = BqEnrollment::query()
            ->where('user_id', $user->id)
            ->with(['course.teacher:id,name,title,photo', 'payments'])
            ->orderByDesc('id')
            ->get();

        $completedByCourse = BqLessonProgress::query()
            ->where('bq_lesson_progress.user_id', $user->id)
            ->whereNotNull('completed_at')
            ->join('bq_lessons', 'bq_lessons.id', '=', 'bq_lesson_progress.lesson_id')
            ->selectRaw('bq_lessons.course_id, COUNT(*) as completed')
            ->groupBy('bq_lessons.course_id')
            ->pluck('completed', 'course_id');

        $enrollmentPayloads = $enrollments->map(function (BqEnrollment $enrollment) use ($completedByCourse) {
            $course = $enrollment->course;
            $totalLessons = $course ? $course->lessons()->count() : 0;
            $completed = (int) ($completedByCourse[$enrollment->course_id] ?? 0);

            return [
                'id' => $enrollment->id,
                'status' => $enrollment->status,
                'amount' => (float) $enrollment->amount,
                'student_name' => $enrollment->student_name,
                'phone' => $enrollment->phone,
                'schedule' => $enrollment->schedule,
                'created_at' => $enrollment->created_at,
                'course' => $course ? $this->coursePayload($course) : null,
                'progress' => [
                    'completed_lessons' => $completed,
                    'total_lessons' => $totalLessons,
                    'percent' => $totalLessons > 0
                        ? (int) round($completed / $totalLessons * 100)
                        : 0,
                ],
                'payments' => $enrollment->payments->map(fn (BqPayment $payment) => [
                    'id' => $payment->id,
                    'method' => $payment->method,
                    'txn_id' => $payment->txn_id,
                    'amount' => (float) $payment->amount,
                    'status' => $payment->status,
                    'created_at' => $payment->created_at,
                ])->all(),
            ];
        })->all();

        $payments = $enrollments->flatMap(fn (BqEnrollment $enrollment) => $enrollment->payments)
            ->map(fn (BqPayment $payment) => [
                'id' => $payment->id,
                'enrollment_id' => $payment->enrollment_id,
                'method' => $payment->method,
                'txn_id' => $payment->txn_id,
                'amount' => (float) $payment->amount,
                'status' => $payment->status,
                'created_at' => $payment->created_at,
            ])->values()->all();

        return response()->json([
            'user' => $this->userPayload($user),
            'role' => $user->role,
            'enrollments' => $enrollmentPayloads,
            'payments' => $payments,
        ]);
    }

    /**
     * GET /api/quran-academy/my-courses/{slug}/lessons
     *
     * Video URLs are included only for lessons the user may watch: free
     * preview lessons, or every lesson when the user has access (admin,
     * course teacher, or active enrollment).
     */
    public function myLessons(Request $request, string $slug): JsonResponse
    {
        $user = $request->user();

        $course = BqCourse::with('teacher')->where('slug', $slug)->first();
        if (! $course) {
            return response()->json(['message' => 'কোর্সটি পাওয়া যায়নি।'], 404);
        }

        $hasAccess = $this->hasCourseAccess($user, $course);
        $enrollment = BqEnrollment::where('user_id', $user->id)
            ->where('course_id', $course->id)
            ->first();

        $completedIds = BqLessonProgress::where('user_id', $user->id)
            ->whereNotNull('completed_at')
            ->pluck('lesson_id')
            ->all();

        $lessons = $course->lessons()->get()->map(function (BqLesson $lesson) use ($hasAccess, $completedIds) {
            $unlocked = $hasAccess || $lesson->is_free;

            return [
                'id' => $lesson->id,
                'title' => $lesson->title,
                'description' => $lesson->description,
                'duration_min' => (int) $lesson->duration_min,
                'is_free' => (bool) $lesson->is_free,
                'sort_order' => (int) $lesson->sort_order,
                'locked' => ! $unlocked,
                'video_url' => $unlocked ? $lesson->video_url : null,
                'completed' => in_array($lesson->id, $completedIds, true),
            ];
        })->all();

        return response()->json([
            'course' => $this->coursePayload($course),
            'has_access' => $hasAccess,
            'enrollment_status' => $enrollment?->status,
            'lessons' => $lessons,
        ]);
    }

    /** POST /api/quran-academy/lessons/{id}/complete */
    public function completeLesson(Request $request, int $id): JsonResponse
    {
        $user = $request->user();

        $lesson = BqLesson::with('course.teacher')->find($id);
        if (! $lesson) {
            return response()->json(['message' => 'লেসনটি পাওয়া যায়নি।'], 404);
        }

        if (! $lesson->is_free && ! $this->hasCourseAccess($user, $lesson->course)) {
            return response()->json([
                'message' => 'এই লেসনটি লক করা আছে। কোর্সে ভর্তি সক্রিয় হলে লেসনটি খুলবে।',
            ], 403);
        }

        $progress = BqLessonProgress::updateOrCreate(
            ['user_id' => $user->id, 'lesson_id' => $lesson->id],
            ['completed_at' => now()]
        );

        $totalLessons = $lesson->course->lessons()->count();
        $completed = BqLessonProgress::query()
            ->where('bq_lesson_progress.user_id', $user->id)
            ->whereNotNull('completed_at')
            ->join('bq_lessons', 'bq_lessons.id', '=', 'bq_lesson_progress.lesson_id')
            ->where('bq_lessons.course_id', $lesson->course_id)
            ->count();

        return response()->json([
            'message' => 'লেসনটি সম্পন্ন হিসেবে চিহ্নিত হয়েছে।',
            'progress' => $progress,
            'completed_lessons' => $completed,
            'total_lessons' => $totalLessons,
            'percent' => $totalLessons > 0 ? (int) round($completed / $totalLessons * 100) : 0,
        ]);
    }

    /**
     * GET /api/quran-academy/teacher
     *
     * Teachers see only their own courses (matched via bq_teachers.user_id);
     * admin sees every course. Includes student lists, pending payment count
     * and verified revenue for the visible scope.
     */
    public function teacherDashboard(Request $request): JsonResponse
    {
        $user = $request->user();

        if (! in_array($user->role, ['teacher', 'admin'], true)) {
            return response()->json(['message' => 'শুধুমাত্র শিক্ষক ও অ্যাডমিন এই ড্যাশবোর্ড দেখতে পারবেন।'], 403);
        }

        $teacher = BqTeacher::where('user_id', $user->id)->first();

        if ($user->role === 'teacher' && ! $teacher) {
            return response()->json([
                'message' => 'আপনার শিক্ষক প্রোফাইল এখনো তৈরি হয়নি। অ্যাডমিনের সাথে যোগাযোগ করুন।',
            ], 404);
        }

        $coursesQuery = BqCourse::query()
            ->with(['teacher:id,name,title,photo', 'enrollments.user:id,name,email', 'enrollments.payments'])
            ->withCount(['lessons', 'enrollments'])
            ->orderBy('sort_order')
            ->orderBy('id');

        if ($user->role === 'teacher') {
            $coursesQuery->where('teacher_id', $teacher->id);
        }

        $courses = $coursesQuery->get();

        $courseIds = $courses->pluck('id');
        $enrollmentIds = $courses->flatMap(fn (BqCourse $course) => $course->enrollments->pluck('id'));

        $pendingPayments = BqPayment::whereIn('enrollment_id', $enrollmentIds)
            ->where('status', 'pending')
            ->count();

        $verifiedRevenue = (float) BqPayment::whereIn('enrollment_id', $enrollmentIds)
            ->where('status', 'verified')
            ->sum('amount');

        $coursePayloads = $courses->map(function (BqCourse $course) {
            $payload = $this->coursePayload($course);
            $payload['students'] = $course->enrollments->map(fn (BqEnrollment $enrollment) => [
                'enrollment_id' => $enrollment->id,
                'user_id' => $enrollment->user_id,
                'name' => $enrollment->student_name,
                'email' => $enrollment->email,
                'phone' => $enrollment->phone,
                'guardian_name' => $enrollment->guardian_name,
                'age' => $enrollment->age,
                'schedule' => $enrollment->schedule,
                'status' => $enrollment->status,
                'amount' => (float) $enrollment->amount,
                'enrolled_at' => $enrollment->created_at,
            ])->all();
            $payload['active_students'] = $course->enrollments->where('status', 'active')->count();
            $payload['pending_students'] = $course->enrollments->where('status', 'pending')->count();

            return $payload;
        })->all();

        return response()->json([
            'user' => $this->userPayload($user),
            'teacher' => $teacher,
            'courses' => $coursePayloads,
            'stats' => [
                'courses' => $courses->count(),
                'students' => $enrollmentIds->count(),
                'pending_payments' => $pendingPayments,
                'verified_revenue' => $verifiedRevenue,
            ],
            'pending_payments_count' => $pendingPayments,
            'verified_revenue' => $verifiedRevenue,
        ]);
    }

    /** POST /api/quran-academy/teacher/courses/{slug}/lessons */
    public function teacherAddLesson(Request $request, string $slug): JsonResponse
    {
        $user = $request->user();

        if (! in_array($user->role, ['teacher', 'admin'], true)) {
            return response()->json(['message' => 'শুধুমাত্র শিক্ষক ও অ্যাডমিন লেসন যোগ করতে পারবেন।'], 403);
        }

        $course = BqCourse::with('teacher')->where('slug', $slug)->first();
        if (! $course) {
            return response()->json(['message' => 'কোর্সটি পাওয়া যায়নি।'], 404);
        }

        $ownsCourse = $course->teacher && (int) $course->teacher->user_id === (int) $user->id;
        if ($user->role !== 'admin' && ! $ownsCourse) {
            return response()->json(['message' => 'এটি আপনার কোর্স নয়, তাই লেসন যোগ করা যাবে না।'], 403);
        }

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'video_url' => ['nullable', 'url', 'max:500'],
            'duration_min' => ['nullable', 'integer', 'min:0', 'max:10000'],
            'is_free' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $lesson = BqLesson::create([
            'course_id' => $course->id,
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'video_url' => $data['video_url'] ?? null,
            'duration_min' => $data['duration_min'] ?? 0,
            'is_free' => $data['is_free'] ?? false,
            'sort_order' => $data['sort_order']
                ?? ((int) $course->lessons()->max('sort_order') + 1),
        ]);

        return response()->json([
            'message' => 'লেসনটি সফলভাবে যোগ হয়েছে।',
            'lesson' => $lesson,
        ], 201);
    }

    /** Admin, the course's teacher, or a student with an active enrollment. */
    private function hasCourseAccess(User $user, ?BqCourse $course): bool
    {
        if (! $course) {
            return false;
        }

        if ($user->role === 'admin') {
            return true;
        }

        $teacher = $course->relationLoaded('teacher')
            ? $course->teacher
            : $course->teacher()->first();

        if ($teacher && (int) $teacher->user_id === (int) $user->id) {
            return true;
        }

        return BqEnrollment::where('user_id', $user->id)
            ->where('course_id', $course->id)
            ->where('status', 'active')
            ->exists();
    }

    private function coursePayload(BqCourse $course): array
    {
        $teacher = $course->relationLoaded('teacher') ? $course->teacher : null;

        return [
            'id' => $course->id,
            'slug' => $course->slug,
            'title_bn' => $course->title_bn,
            'title_en' => $course->title_en,
            'subtitle' => $course->subtitle,
            'description' => $course->description,
            'category' => $course->category,
            'level' => $course->level,
            'price' => (float) $course->price,
            'old_price' => $course->old_price !== null ? (float) $course->old_price : null,
            'duration_label' => $course->duration_label,
            'total_hours_label' => $course->total_hours_label,
            'features' => $course->featureList(),
            'is_featured' => (bool) $course->is_featured,
            'is_active' => (bool) $course->is_active,
            'sort_order' => (int) $course->sort_order,
            'lessons_count' => isset($course->lessons_count)
                ? (int) $course->lessons_count
                : $course->lessons()->count(),
            'enrollments_count' => isset($course->enrollments_count)
                ? (int) $course->enrollments_count
                : $course->enrollments()->count(),
            'teacher' => $teacher ? [
                'id' => $teacher->id,
                'name' => $teacher->name,
                'title' => $teacher->title,
                'bio' => $teacher->bio ?? null,
                'expertise' => $teacher->expertise ?? null,
                'photo' => $teacher->photo ?? null,
            ] : null,
        ];
    }

    private function userPayload(User $user): array
    {
        return [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'role' => $user->role,
        ];
    }
}
