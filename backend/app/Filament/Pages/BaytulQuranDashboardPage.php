<?php

namespace App\Filament\Pages;

use App\Models\BqCourse;
use App\Models\BqEnrollment;
use App\Models\BqPayment;
use App\Models\User;
use Filament\Pages\Page;
use Illuminate\Support\Facades\Schema;

class BaytulQuranDashboardPage extends Page
{
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-academic-cap';
    protected static ?string $navigationLabel = 'Quran Academy Dashboard';
    protected static ?string $title = 'Quran Academy Dashboard (কুরআন একাডেমি)';
    protected static string|\UnitEnum|null $navigationGroup = 'Quran Academy';
    protected static ?int $navigationSort = 1;
    protected static ?string $slug = 'quran-academy-dashboard';

    protected string $view = 'filament.pages.quran-academy-dashboard-page';

    public array $stats = [];

    public function mount(): void
    {
        $this->refreshStats();
    }

    /** Polled every 30s from the blade view (tab visible only). */
    public function refreshStats(): void
    {
        if (! Schema::hasTable('bq_courses')) {
            $this->stats = [
                'ready' => false,
                'updated_at' => now('Asia/Dhaka')->format('h:i:s A'),
            ];

            return;
        }

        $recentEnrollments = BqEnrollment::query()
            ->with('course:id,title_bn,slug')
            ->orderByDesc('id')
            ->limit(10)
            ->get()
            ->map(fn (BqEnrollment $enrollment) => [
                'id' => $enrollment->id,
                'student_name' => $enrollment->student_name,
                'phone' => $enrollment->phone,
                'course' => $enrollment->course?->title_bn ?? '—',
                'status' => $enrollment->status,
                'amount' => (float) $enrollment->amount,
                'created_at' => $enrollment->created_at?->timezone('Asia/Dhaka')->format('d M Y, h:i A'),
                'edit_url' => '/admin/quran-academy-enrollments/' . $enrollment->id . '/edit',
            ])
            ->all();

        $recentPayments = BqPayment::query()
            ->with('enrollment:id,student_name,course_id', 'enrollment.course:id,title_bn')
            ->orderByDesc('id')
            ->limit(10)
            ->get()
            ->map(fn (BqPayment $payment) => [
                'id' => $payment->id,
                'student_name' => $payment->enrollment?->student_name ?? '—',
                'course' => $payment->enrollment?->course?->title_bn ?? '—',
                'method' => strtoupper($payment->method),
                'txn_id' => $payment->txn_id ?: '—',
                'amount' => (float) $payment->amount,
                'status' => $payment->status,
                'created_at' => $payment->created_at?->timezone('Asia/Dhaka')->format('d M Y, h:i A'),
                'edit_url' => '/admin/quran-academy-payments/' . $payment->id . '/edit',
            ])
            ->all();

        $this->stats = [
            'ready' => true,
            'courses' => BqCourse::count(),
            'active_courses' => BqCourse::where('is_active', true)->count(),
            'students' => User::where('role', 'student')->count(),
            'enrollments' => BqEnrollment::count(),
            'active_enrollments' => BqEnrollment::where('status', 'active')->count(),
            'pending_enrollments' => BqEnrollment::where('status', 'pending')->count(),
            'pending_payments' => BqPayment::where('status', 'pending')->count(),
            'verified_revenue' => (float) BqPayment::where('status', 'verified')->sum('amount'),
            'recent_enrollments' => $recentEnrollments,
            'recent_payments' => $recentPayments,
            'updated_at' => now('Asia/Dhaka')->format('h:i:s A'),
        ];
    }
}
