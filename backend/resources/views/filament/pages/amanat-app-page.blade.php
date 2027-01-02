<x-filament-panels::page>
    {{-- Live stats card: polls refreshStats() every 30s while the tab is
         visible, so counts update without reloading. It sits outside the
         release form, so typing/uploading there is never disturbed. --}}
    <div wire:poll.visible.30s="refreshStats"
         style="background:rgba(128,128,128,.08);border:1px solid rgba(128,128,128,.25);border-radius:12px;padding:16px 20px;margin-bottom:24px">
        <div style="font-weight:600;margin-bottom:8px">এখন Live আছে</div>
        <div style="font-size:20px;font-weight:700">আমানত v{{ $stats['version_name'] ?? '—' }}
            <span style="font-size:14px;font-weight:400">(versionCode {{ $stats['version_code'] ?? '—' }})</span>
        </div>
        <div style="margin-top:8px">📥 APK Download: আজ <b>{{ $stats['dl_today'] ?? 0 }}</b> · মোট <b>{{ $stats['dl_total'] ?? 0 }}</b>
            &nbsp;|&nbsp; 📱 iPhone/Web ব্যবহার: আজ <b>{{ $stats['op_today'] ?? 0 }}</b> · মোট <b>{{ $stats['op_total'] ?? 0 }}</b>
        </div>
        {{-- Landing analytics: visits / unique / conversion + last 7d bars + 30d table --}}
        <div style="margin-top:16px;border-top:1px solid rgba(128,128,128,.25);padding-top:14px">
            <div style="font-weight:600;margin-bottom:8px">📊 Landing Page Analytics (/amanat)</div>
            <div>👀 Visit: আজ <b>{{ $stats['visit_today'] ?? 0 }}</b> · মোট <b>{{ $stats['visit_total'] ?? 0 }}</b>
                &nbsp;|&nbsp; 🧑 Unique visitor: আজ <b>{{ $stats['visit_unique_today'] ?? 0 }}</b> · মোট <b>{{ $stats['visit_unique_total'] ?? 0 }}</b>
                &nbsp;|&nbsp; 🎯 Download conversion: <b>{{ $stats['conversion'] ?? 0 }}%</b>
            </div>
            @php $last7 = array_reverse(array_slice($stats['days'] ?? [], 0, 7)); $maxV = max(1, collect($last7)->max('visits')); @endphp
            <div style="display:flex;align-items:flex-end;gap:10px;height:90px;margin-top:14px">
                @foreach ($last7 as $d)
                    <div style="flex:1;text-align:center">
                        <div style="font-size:11px">{{ $d['visits'] }}</div>
                        <div style="background:#17614B;border-radius:4px 4px 0 0;height:{{ max(3, round($d['visits'] / $maxV * 56)) }}px"></div>
                        <div style="font-size:11px;opacity:.65;margin-top:3px">{{ $d['date'] }}</div>
                    </div>
                @endforeach
            </div>
            <div style="overflow-x:auto;margin-top:14px">
                <table style="width:100%;font-size:13px;border-collapse:collapse">
                    <thead><tr style="text-align:left;opacity:.7">
                        <th style="padding:4px 8px 4px 0">তারিখ</th><th style="padding:4px 8px">Visit</th>
                        <th style="padding:4px 8px">Unique</th><th style="padding:4px 8px">Download</th>
                        <th style="padding:4px 8px">iPhone/Web</th><th style="padding:4px 0 4px 8px">Conversion</th>
                    </tr></thead>
                    <tbody>
                    @foreach (($stats['days'] ?? []) as $d)
                        <tr style="border-top:1px solid rgba(128,128,128,.18)">
                            <td style="padding:4px 8px 4px 0">{{ $d['date'] }}</td>
                            <td style="padding:4px 8px"><b>{{ $d['visits'] }}</b></td>
                            <td style="padding:4px 8px">{{ $d['unique'] }}</td>
                            <td style="padding:4px 8px">{{ $d['downloads'] }}</td>
                            <td style="padding:4px 8px">{{ $d['opens'] }}</td>
                            <td style="padding:4px 0 4px 8px">{{ $d['conversion'] }}%</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
            <div style="margin-top:6px;font-size:12px;opacity:.6">Visit counting চালু হওয়ার দিন থেকে data জমছে — আগের visit-এর record নেই</div>
        </div>
        <div style="margin-top:6px;font-size:12px;opacity:.6">প্রতি ৩০ সেকেন্ডে নিজে নিজে update হয় — page reload লাগবে না</div>
    </div>

    {{ $this->form }}
</x-filament-panels::page>
