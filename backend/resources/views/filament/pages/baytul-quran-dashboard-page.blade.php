<x-filament-panels::page>
    {{-- Quran Academy LMS overview. Polls every 30s while tab is visible. --}}
    <div wire:poll.visible.30s="refreshStats">
        @if (! ($stats['ready'] ?? false))
            <div style="background:rgba(128,128,128,.08);border:1px solid rgba(128,128,128,.25);border-radius:12px;padding:20px">
                কুরআন একাডেমি (Quran Academy) tables এখনো তৈরি হয়নি — migration চালানোর পর এই dashboard-এ data দেখাবে।
            </div>
        @else
            {{-- KPI cards --}}
            <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(170px,1fr));gap:14px;margin-bottom:20px">
                @foreach ([
                    ['📚 Courses', ($stats['active_courses'] ?? 0) . ' active / ' . ($stats['courses'] ?? 0) . ' total'],
                    ['🎓 Students', (string) ($stats['students'] ?? 0)],
                    ['📝 Enrollments', ($stats['active_enrollments'] ?? 0) . ' active · ' . ($stats['pending_enrollments'] ?? 0) . ' pending / ' . ($stats['enrollments'] ?? 0) . ' total'],
                    ['⏳ Pending Payments', (string) ($stats['pending_payments'] ?? 0)],
                    ['💰 Verified Revenue', '৳' . number_format($stats['verified_revenue'] ?? 0)],
                ] as [$label, $value])
                    <div style="background:rgba(128,128,128,.08);border:1px solid rgba(128,128,128,.25);border-radius:12px;padding:16px 18px">
                        <div style="font-size:13px;opacity:.75">{{ $label }}</div>
                        <div style="font-size:20px;font-weight:700;margin-top:4px">{{ $value }}</div>
                    </div>
                @endforeach
            </div>

            <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:8px;margin-bottom:14px">
                <div style="font-size:13px">
                    <a href="/admin/quran-academy-courses" style="text-decoration:underline">Courses</a> ·
                    <a href="/admin/quran-academy-lessons" style="text-decoration:underline">Lessons</a> ·
                    <a href="/admin/quran-academy-teachers" style="text-decoration:underline">Teachers</a> ·
                    <a href="/admin/quran-academy-students" style="text-decoration:underline">Students</a> ·
                    <a href="/admin/quran-academy-enrollments" style="text-decoration:underline">Enrollments</a> ·
                    <a href="/admin/quran-academy-payments" style="text-decoration:underline">Payments</a> ·
                    <a href="https://ibrahimmonir.com/quran-academy" target="_blank" rel="noopener" style="text-decoration:underline">Live Demo ↗</a>
                </div>
                <div style="font-size:12px;opacity:.6">শেষ update: {{ $stats['updated_at'] ?? '—' }} · প্রতি ৩০ সেকেন্ডে auto-refresh</div>
            </div>

            {{-- Recent enrollments --}}
            <div style="background:rgba(128,128,128,.08);border:1px solid rgba(128,128,128,.25);border-radius:12px;padding:16px 20px;overflow-x:auto;margin-bottom:16px">
                <div style="font-weight:600;margin-bottom:10px">📝 সাম্প্রতিক Enrollments</div>
                <table style="width:100%;font-size:13px;border-collapse:collapse;min-width:720px">
                    <thead>
                        <tr style="text-align:left;opacity:.7">
                            <th style="padding:6px 8px 6px 0">Student</th>
                            <th style="padding:6px 8px">Course</th>
                            <th style="padding:6px 8px">Status</th>
                            <th style="padding:6px 8px">Amount</th>
                            <th style="padding:6px 8px">Date</th>
                            <th style="padding:6px 0 6px 8px"></th>
                        </tr>
                    </thead>
                    <tbody>
                    @forelse (($stats['recent_enrollments'] ?? []) as $enrollment)
                        <tr style="border-top:1px solid rgba(128,128,128,.18)">
                            <td style="padding:8px 8px 8px 0"><b>{{ $enrollment['student_name'] }}</b><div style="font-size:12px;opacity:.65">{{ $enrollment['phone'] }}</div></td>
                            <td style="padding:8px">{{ $enrollment['course'] }}</td>
                            <td style="padding:8px">{{ ucfirst($enrollment['status']) }}</td>
                            <td style="padding:8px">৳{{ number_format($enrollment['amount']) }}</td>
                            <td style="padding:8px">{{ $enrollment['created_at'] }}</td>
                            <td style="padding:8px 0 8px 8px;white-space:nowrap"><a href="{{ $enrollment['edit_url'] }}" style="text-decoration:underline">Manage</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="6" style="padding:16px 0;opacity:.7">এখনো কোনো enrollment নেই — কেউ ভর্তি হলেই এখানে দেখাবে।</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Recent payments --}}
            <div style="background:rgba(128,128,128,.08);border:1px solid rgba(128,128,128,.25);border-radius:12px;padding:16px 20px;overflow-x:auto">
                <div style="font-weight:600;margin-bottom:10px">💳 সাম্প্রতিক Payments</div>
                <table style="width:100%;font-size:13px;border-collapse:collapse;min-width:720px">
                    <thead>
                        <tr style="text-align:left;opacity:.7">
                            <th style="padding:6px 8px 6px 0">Student</th>
                            <th style="padding:6px 8px">Course</th>
                            <th style="padding:6px 8px">Method / Txn</th>
                            <th style="padding:6px 8px">Amount</th>
                            <th style="padding:6px 8px">Status</th>
                            <th style="padding:6px 8px">Date</th>
                            <th style="padding:6px 0 6px 8px"></th>
                        </tr>
                    </thead>
                    <tbody>
                    @forelse (($stats['recent_payments'] ?? []) as $payment)
                        <tr style="border-top:1px solid rgba(128,128,128,.18)">
                            <td style="padding:8px 8px 8px 0"><b>{{ $payment['student_name'] }}</b></td>
                            <td style="padding:8px">{{ $payment['course'] }}</td>
                            <td style="padding:8px">{{ $payment['method'] }}<div style="font-size:12px;opacity:.65">{{ $payment['txn_id'] }}</div></td>
                            <td style="padding:8px">৳{{ number_format($payment['amount']) }}</td>
                            <td style="padding:8px">{{ ucfirst($payment['status']) }}</td>
                            <td style="padding:8px">{{ $payment['created_at'] }}</td>
                            <td style="padding:8px 0 8px 8px;white-space:nowrap"><a href="{{ $payment['edit_url'] }}" style="text-decoration:underline">Verify</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="7" style="padding:16px 0;opacity:.7">এখনো কোনো payment নেই।</td></tr>
                    @endforelse
                    </tbody>
                </table>
                <div style="margin-top:10px;font-size:12px;opacity:.6">
                    Payment verify করে enrollment status <b>active</b> করলেই student-এর সব lesson unlock হবে।
                </div>
            </div>
        @endif
    </div>
</x-filament-panels::page>
