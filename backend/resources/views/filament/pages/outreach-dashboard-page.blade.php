<x-filament-panels::page>
    <div wire:poll.visible.30s="refreshStats">
        @php $s = $stats; $card = 'background:rgba(128,128,128,.08);border:1px solid rgba(128,128,128,.25);border-radius:12px;padding:16px 20px'; @endphp

        <div style="opacity:.65;font-size:12px;margin-bottom:12px">প্রতি ৩০ সেকেন্ডে নিজে নিজে update হয় · শেষ update: {{ $s['updatedAt'] ?? '' }}</div>

        {{-- KPI cards --}}
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(150px,1fr));gap:12px;margin-bottom:16px">
            @foreach ([
                ['👥 Total Leads', $s['totalLeads'] ?? 0, ''],
                ['📨 Contacted', $s['contacted'] ?? 0, ''],
                ['📤 Sent আজ / Cap', ($s['sentToday'] ?? 0) . ' / ' . ($s['cap'] ?? 0), 'মোট sent ' . ($s['sentTotal'] ?? 0)],
                ['👀 Opens', $s['opens'] ?? 0, ($s['openRate'] ?? 0) . '% unique'],
                ['🖱️ Clicks', $s['clicks'] ?? 0, ($s['clickRate'] ?? 0) . '% unique'],
                ['💬 Replies+', $s['replies'] ?? 0, ''],
                ['🚫 Unsubscribed', $s['unsubscribed'] ?? 0, ''],
                ['⏳ Queued / ❌ Failed', ($s['queued'] ?? 0) . ' / ' . ($s['failed'] ?? 0), ''],
            ] as [$label, $value, $sub])
                <div style="{{ $card }}">
                    <div style="font-size:12px;opacity:.7">{{ $label }}</div>
                    <div style="font-size:26px;font-weight:700;margin-top:4px">{{ $value }}</div>
                    @if ($sub)<div style="font-size:12px;opacity:.65">{{ $sub }}</div>@endif
                </div>
            @endforeach
        </div>

        {{-- Funnel --}}
        <div style="{{ $card }};margin-bottom:16px">
            <div style="font-weight:600;margin-bottom:12px">🔻 Funnel</div>
            @php $maxF = max(1, collect($s['funnel'] ?? [])->max('value')); @endphp
            @foreach (($s['funnel'] ?? []) as $f)
                <div style="display:flex;align-items:center;gap:12px;margin-bottom:8px">
                    <div style="width:110px;font-size:13px">{{ $f['label'] }}</div>
                    <div style="flex:1;background:rgba(128,128,128,.15);border-radius:6px;height:20px">
                        <div style="background:#d97706;border-radius:6px;height:20px;width:{{ max(2, round($f['value'] / $maxF * 100)) }}%"></div>
                    </div>
                    <div style="width:90px;font-weight:700">{{ $f['value'] }} <span style="font-weight:400;opacity:.6;font-size:12px">{{ $maxF ? round($f['value'] / $maxF * 100) : 0 }}%</span></div>
                </div>
            @endforeach
        </div>

        {{-- Last 14 days chart --}}
        <div style="{{ $card }};margin-bottom:16px">
            <div style="font-weight:600;margin-bottom:4px">📈 Last 14 Days — Sent / Open / Click</div>
            <div style="font-size:12px;opacity:.7;margin-bottom:12px"><span style="color:#d97706">■</span> Sent &nbsp;<span style="color:#2563eb">■</span> Open &nbsp;<span style="color:#16a34a">■</span> Click</div>
            @php $maxD = max(1, collect($s['days'] ?? [])->max(fn ($d) => max($d['sent'], $d['opens'], $d['clicks']))); @endphp
            <div style="display:flex;align-items:flex-end;gap:6px;height:130px">
                @foreach (($s['days'] ?? []) as $d)
                    <div style="flex:1;text-align:center">
                        <div style="display:flex;align-items:flex-end;justify-content:center;gap:2px;height:96px">
                            <div title="Sent {{ $d['sent'] }}" style="width:30%;background:#d97706;border-radius:3px 3px 0 0;height:{{ max(2, round($d['sent'] / $maxD * 92)) }}px"></div>
                            <div title="Open {{ $d['opens'] }}" style="width:30%;background:#2563eb;border-radius:3px 3px 0 0;height:{{ max(2, round($d['opens'] / $maxD * 92)) }}px"></div>
                            <div title="Click {{ $d['clicks'] }}" style="width:30%;background:#16a34a;border-radius:3px 3px 0 0;height:{{ max(2, round($d['clicks'] / $maxD * 92)) }}px"></div>
                        </div>
                        <div style="font-size:10px;opacity:.65;margin-top:4px">{{ $d['date'] }}</div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Breakdowns --}}
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:12px;margin-bottom:16px">
            @foreach ([['🏷️ Category / Niche', $s['byNiche'] ?? []], ['📍 District / City', $s['byCity'] ?? []]] as [$title, $rows])
                <div style="{{ $card }}">
                    <div style="font-weight:600;margin-bottom:10px">{{ $title }}</div>
                    <table style="width:100%;font-size:13px;border-collapse:collapse">
                        <tr style="text-align:left;opacity:.7"><th style="padding:4px 8px 4px 0">নাম</th><th style="padding:4px 8px">Lead</th><th style="padding:4px 0 4px 8px">Contacted</th></tr>
                        @foreach ($rows as $r)
                            <tr style="border-top:1px solid rgba(128,128,128,.18)"><td style="padding:5px 8px 5px 0">{{ $r['name'] }}</td><td style="padding:5px 8px;font-weight:700">{{ $r['total'] }}</td><td style="padding:5px 0 5px 8px">{{ $r['contacted'] }}</td></tr>
                        @endforeach
                    </table>
                </div>
            @endforeach
            <div style="{{ $card }}">
                <div style="font-weight:600;margin-bottom:10px">📌 Status Breakdown</div>
                @foreach (($s['byStatus'] ?? []) as $r)
                    <div style="display:flex;justify-content:space-between;padding:5px 0;border-top:1px solid rgba(128,128,128,.18);font-size:13px">
                        <span>{{ ucfirst(str_replace('_', ' ', $r['name'])) }}</span><b>{{ $r['total'] }}</b>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Recent + top engaged --}}
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(320px,1fr));gap:12px">
            <div style="{{ $card }}">
                <div style="font-weight:600;margin-bottom:10px">🕐 Recent Messages</div>
                @forelse (($s['recent'] ?? []) as $m)
                    <div style="padding:7px 0;border-top:1px solid rgba(128,128,128,.18);font-size:13px">
                        <b>{{ $m['business'] }}</b> · <span style="opacity:.7">{{ $m['when'] }}</span>
                        <span style="float:right;font-weight:700;color:{{ $m['status'] === 'sent' ? '#16a34a' : ($m['status'] === 'failed' ? '#dc2626' : '#d97706') }}">{{ ucfirst($m['status']) }}</span>
                        <div style="opacity:.7;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">{{ $m['subject'] }}</div>
                        @if (!empty($m['error']))<div style="color:#dc2626;font-size:12px">{{ $m['error'] }}</div>@endif
                    </div>
                @empty
                    <div style="opacity:.65;font-size:13px">এখনো কোনো message পাঠানো হয়নি।</div>
                @endforelse
            </div>
            <div style="{{ $card }}">
                <div style="font-weight:600;margin-bottom:10px">🔥 Top Engaged Leads</div>
                @forelse (($s['topEngaged'] ?? []) as $l)
                    <div style="padding:7px 0;border-top:1px solid rgba(128,128,128,.18);font-size:13px">
                        <b>{{ $l['business'] }}</b>
                        <span style="float:right">👀 {{ $l['opens'] }} · 🖱️ {{ $l['clicks'] }}</span>
                        <div style="opacity:.7">{{ $l['niche'] }} · {{ $l['city'] }} · {{ ucfirst($l['status']) }}</div>
                    </div>
                @empty
                    <div style="opacity:.65;font-size:13px">Open/click এলে এখানে hot lead দেখাবে।</div>
                @endforelse
            </div>
        </div>
    </div>
</x-filament-panels::page>
