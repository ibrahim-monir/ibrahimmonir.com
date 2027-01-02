<x-filament-panels::page>
    {{-- Products section: per-product landing visits / CTA clicks /
         downloads / conversion. Polls every 30s while tab is visible. --}}
    <div wire:poll.visible.30s="refreshStats">
        {{-- KPI cards --}}
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(170px,1fr));gap:14px;margin-bottom:20px">
            @foreach ([
                ['📦 Products', ($stats['active'] ?? 0) . ' active / ' . ($stats['count'] ?? 0) . ' total'],
                ['👀 Landing Visit', 'আজ ' . ($stats['visits_today'] ?? 0) . ' · মোট ' . ($stats['visits_total'] ?? 0)],
                ['🖱️ CTA Click', 'আজ ' . ($stats['clicks_today'] ?? 0) . ' · মোট ' . ($stats['clicks_total'] ?? 0)],
                ['📥 Download', 'আজ ' . ($stats['downloads_today'] ?? 0) . ' · মোট ' . ($stats['downloads_total'] ?? 0)],
                ['🎯 Conversion', ($stats['conversion'] ?? 0) . '%'],
            ] as [$label, $value])
                <div style="background:rgba(128,128,128,.08);border:1px solid rgba(128,128,128,.25);border-radius:12px;padding:16px 18px">
                    <div style="font-size:13px;opacity:.75">{{ $label }}</div>
                    <div style="font-size:20px;font-weight:700;margin-top:4px">{{ $value }}</div>
                </div>
            @endforeach
        </div>

        {{-- Per-product table --}}
        <div style="background:rgba(128,128,128,.08);border:1px solid rgba(128,128,128,.25);border-radius:12px;padding:16px 20px;overflow-x:auto">
            <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:8px;margin-bottom:10px">
                <div style="font-weight:600">📊 প্রত্যেক Product-এর Data</div>
                <div style="font-size:12px;opacity:.6">শেষ update: {{ $stats['updated_at'] ?? '—' }} · প্রতি ৩০ সেকেন্ডে auto-refresh</div>
            </div>
            <table style="width:100%;font-size:13px;border-collapse:collapse;min-width:860px">
                <thead>
                    <tr style="text-align:left;opacity:.7">
                        <th style="padding:6px 8px 6px 0">Product</th>
                        <th style="padding:6px 8px">Visit<br><span style="font-weight:400">আজ / 7d / 30d / মোট</span></th>
                        <th style="padding:6px 8px">Unique<br><span style="font-weight:400">আজ / মোট</span></th>
                        <th style="padding:6px 8px">CTA Click<br><span style="font-weight:400">আজ / 7d / 30d / মোট</span></th>
                        <th style="padding:6px 8px">Download<br><span style="font-weight:400">আজ / 7d / 30d / মোট</span></th>
                        <th style="padding:6px 8px">Conversion</th>
                        <th style="padding:6px 0 6px 8px">Link</th>
                    </tr>
                </thead>
                <tbody>
                @forelse (($stats['products'] ?? []) as $p)
                    <tr style="border-top:1px solid rgba(128,128,128,.18);{{ $p['is_active'] ? '' : 'opacity:.5' }}">
                        <td style="padding:8px 8px 8px 0">
                            <b>{{ $p['title'] }}</b>
                            <div style="font-size:12px;opacity:.65">{{ $p['category'] }} · {{ $p['price_label'] }}{{ $p['is_active'] ? '' : ' · Inactive' }}</div>
                        </td>
                        <td style="padding:8px"><b>{{ $p['today']['visits'] }}</b> / {{ $p['last7']['visits'] }} / {{ $p['last30']['visits'] }} / <b>{{ $p['total']['visits'] }}</b></td>
                        <td style="padding:8px">{{ $p['today']['unique'] }} / {{ $p['total']['unique'] }}</td>
                        <td style="padding:8px"><b>{{ $p['today']['clicks'] }}</b> / {{ $p['last7']['clicks'] }} / {{ $p['last30']['clicks'] }} / <b>{{ $p['total']['clicks'] }}</b></td>
                        <td style="padding:8px"><b>{{ $p['today']['downloads'] }}</b> / {{ $p['last7']['downloads'] }} / {{ $p['last30']['downloads'] }} / <b>{{ $p['total']['downloads'] }}</b></td>
                        <td style="padding:8px"><b>{{ $p['total']['conversion'] }}%</b></td>
                        <td style="padding:8px 0 8px 8px;white-space:nowrap">
                            <a href="{{ $p['landing_url'] }}" target="_blank" rel="noopener" style="text-decoration:underline">Landing ↗</a>
                            &nbsp;·&nbsp;
                            <a href="{{ $p['edit_url'] }}" style="text-decoration:underline">Edit</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" style="padding:16px 0;opacity:.7">কোনো product নেই — Products থেকে add করলেই landing page auto তৈরি হবে।</td></tr>
                @endforelse
                </tbody>
            </table>
            <div style="margin-top:10px;font-size:12px;opacity:.6">
                Notun product add korlei landing page auto toiri hobe: ibrahimmonir.com/products/{slug} ·
                Visit counting চালু হওয়ার দিন থেকে data জমছে, bot/preview count হয় না।
            </div>
        </div>
    </div>
</x-filament-panels::page>
