<x-filament-panels::page>
<style>
.pd{--b:rgba(128,128,128,.18);--mut:rgba(160,160,160,.85);--acc:#f59e0b;font-size:13.5px}
.pd-head{display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:10px;margin-bottom:14px}
.pd-head h2{font-size:18px;font-weight:700;letter-spacing:-.01em;margin:0}
.pd-head p{color:var(--mut);font-size:12px;margin:2px 0 0}
.pd-btn{display:inline-block;padding:7px 14px;border-radius:8px;font-weight:600;font-size:13px;color:#111!important;background:var(--acc);text-decoration:none;border:1px solid var(--acc)}
.pd-btn-ghost{display:inline-block;padding:7px 13px;border-radius:8px;font-weight:500;font-size:13px;border:1px solid var(--b);text-decoration:none;color:inherit;background:transparent;cursor:pointer}
.pd-btn-ghost:hover{border-color:rgba(128,128,128,.45)}
.pd-kpis{display:grid;grid-template-columns:repeat(auto-fit,minmax(150px,1fr));border:1px solid var(--b);border-radius:12px;margin-bottom:14px;overflow:hidden}
.pd-kpi{padding:14px 16px;border-right:1px solid var(--b)}
.pd-kpi:last-child{border-right:0}
.pd-kpi .l{font-size:11px;font-weight:600;text-transform:uppercase;letter-spacing:.05em;color:var(--mut)}
.pd-kpi .v{font-size:22px;font-weight:700;line-height:1.25;margin-top:2px}
.pd-kpi .s{font-size:12px;color:var(--mut);display:flex;align-items:center;gap:7px;flex-wrap:wrap}
.pd-trend{font-size:11px;font-weight:600;color:var(--mut)}
.pd-trend.up{color:#4ade80}.pd-trend.down{color:#f87171}
.pd-card{border:1px solid var(--b);border-radius:12px;padding:16px;margin-bottom:14px}
.pd-card h3{font-size:13.5px;font-weight:600;margin:0 0 10px}
.pd-m{color:var(--mut);font-size:12px}
.pd-tools{display:flex;flex-wrap:wrap;gap:8px;align-items:center;margin-bottom:10px}
.pd-tools input,.pd-tools select{padding:7px 11px;border-radius:8px;border:1px solid var(--b);background:transparent;color:inherit;font-size:13px;min-height:34px}
.pd-tools input{flex:1 1 200px}
.pd-tools select option{color:#111}
.pd-tablewrap{border:1px solid var(--b);border-radius:12px;overflow-x:auto}
.pd-table{width:100%;border-collapse:collapse;min-width:820px}
.pd-table th{text-align:left;font-size:11px;font-weight:600;text-transform:uppercase;letter-spacing:.05em;color:var(--mut);padding:10px 14px;border-bottom:1px solid var(--b);white-space:nowrap}
.pd-table td{padding:12px 14px;border-bottom:1px solid var(--b);vertical-align:middle;white-space:nowrap}
.pd-table tr:last-child td{border-bottom:0}
.pd-table tbody tr:hover{background:rgba(128,128,128,.05)}
.pd-prodcell{display:flex;align-items:center;gap:11px;min-width:230px}
.pd-logo{width:36px;height:36px;border-radius:9px;object-fit:contain;background:rgba(128,128,128,.1);border:1px solid var(--b);padding:3px;box-sizing:border-box;flex:none}
.pd-logo-fallback{width:36px;height:36px;border-radius:9px;background:rgba(128,128,128,.14);border:1px solid var(--b);font-weight:700;font-size:15px;display:flex;align-items:center;justify-content:center;flex:none}
.pd-title{font-size:13.5px;font-weight:600;line-height:1.3;white-space:normal}
.pd-sub{font-size:12px;color:var(--mut);margin-top:1px}
.pd-dot{display:inline-block;width:7px;height:7px;border-radius:50%;background:#4ade80;margin-right:4px}
.pd-dot.off{background:#f87171}
.pd-num{font-weight:600}
.pd-ranges{font-size:11.5px;color:var(--mut);margin-top:1px}
.pd-conv{display:flex;align-items:center;gap:9px;min-width:130px}
.pd-bar{flex:1;background:rgba(128,128,128,.16);border-radius:999px;height:4px;overflow:hidden}
.pd-bar>div{height:100%;border-radius:999px;background:var(--acc)}
.pd-links a{font-size:13px;font-weight:500;text-decoration:none;color:inherit}
.pd-links a:hover{color:var(--acc)}
.pd-links span{color:var(--mut);margin:0 5px}
.pd-empty{border:1px dashed var(--b);border-radius:12px;padding:36px 20px;text-align:center}
@media(max-width:760px){.pd-kpi{border-bottom:1px solid var(--b)}.pd-tools select{flex:1 1 45%}}
</style>
<div class="pd" wire:poll.visible.30s="refreshStats">
@php $s = $stats; @endphp

<div class="pd-head"><div><h2>Products Dashboard</h2>
<p>প্রতি ৩০ সেকেন্ডে auto-update · শেষ update: {{ $s['updated_at'] ?? '—' }} · trend = গত 7 দিন vs আগের 7 দিন</p></div>
<div style="display:flex;gap:8px;flex-wrap:wrap">
<a class="pd-btn-ghost" href="/admin/products">সব Product</a>
<a class="pd-btn" href="/admin/products/create">+ নতুন Product</a>
</div></div>

<div class="pd-kpis">
@foreach([
['Products',($s['active'] ?? 0) . ' / ' . ($s['count'] ?? 0),'active / মোট',null],
['Landing Visit',number_format($s['visits_total'] ?? 0),'আজ ' . number_format($s['visits_today'] ?? 0),$s['visits_trend'] ?? null],
['CTA Click',number_format($s['clicks_total'] ?? 0),'আজ ' . number_format($s['clicks_today'] ?? 0),$s['clicks_trend'] ?? null],
['Download',number_format($s['downloads_total'] ?? 0),'আজ ' . number_format($s['downloads_today'] ?? 0),$s['downloads_trend'] ?? null],
['Conversion',($s['conversion'] ?? 0) . '%','visit → CTA click',null],
] as [$label,$value,$sub,$trend])
<div class="pd-kpi">
<div class="l">{{ $label }}</div><div class="v">{{ $value }}</div>
<div class="s"><span>{{ $sub }}</span>@if($trend)<span class="pd-trend {{ $trend['dir'] }}">{{ $trend['label'] }}</span>@endif</div>
</div>
@endforeach
</div>

<div class="pd-card"><h3>Last 14 Days <span class="pd-m" style="font-weight:400">· <span style="color:#a3a3a3">■</span> Visit <span style="color:#f59e0b">■</span> CTA Click <span style="color:#4ade80">■</span> Download</span></h3>
@php $maxD = max(1, collect($s['days'] ?? [])->max(fn ($d) => max($d['visits'], $d['clicks'], $d['downloads']))); @endphp
<div style="display:flex;align-items:flex-end;gap:5px;height:92px;overflow-x:auto">
@foreach(($s['days'] ?? []) as $d)
<div style="flex:1;min-width:30px;text-align:center"><div style="display:flex;align-items:flex-end;justify-content:center;gap:2px;height:64px">
<div title="Visit {{ $d['visits'] }}" style="width:30%;background:#a3a3a3;border-radius:3px 3px 0 0;height:{{ max(2, round($d['visits'] / $maxD * 60)) }}px"></div>
<div title="CTA Click {{ $d['clicks'] }}" style="width:30%;background:#f59e0b;border-radius:3px 3px 0 0;height:{{ max(2, round($d['clicks'] / $maxD * 60)) }}px"></div>
<div title="Download {{ $d['downloads'] }}" style="width:30%;background:#4ade80;border-radius:3px 3px 0 0;height:{{ max(2, round($d['downloads'] / $maxD * 60)) }}px"></div>
</div><div class="pd-m" style="font-size:10px;margin-top:4px;white-space:nowrap">{{ $d['date'] }}</div></div>
@endforeach
</div></div>

<div class="pd-tools">
<input type="search" wire:model.live.debounce.400ms="search" placeholder="Product খুঁজুন (নাম / category)…">
<select wire:model.live="categoryFilter">
<option value="all">সব Category</option>
@foreach(($s['categories'] ?? []) as $c)<option value="{{ $c['key'] }}">{{ $c['label'] }}</option>@endforeach
</select>
<select wire:model.live="statusFilter">
<option value="all">সব Status</option><option value="active">Active</option><option value="inactive">Inactive</option>
</select>
<select wire:model.live="sortBy">
<option value="featured">Sort: Featured</option><option value="visits">Sort: বেশি Visit</option>
<option value="downloads">Sort: বেশি Download</option><option value="conversion">Sort: বেশি Conversion</option>
<option value="name">Sort: নাম (A–Z)</option>
</select>
<button type="button" class="pd-btn-ghost" wire:click="resetFilters">Reset</button>
</div>
<div class="pd-m" style="margin-bottom:10px">দেখানো হচ্ছে <b>{{ $s['shown'] ?? 0 }}</b> / {{ $s['count'] ?? 0 }} product</div>

@if(($s['count'] ?? 0) === 0)
<div class="pd-empty">
<div style="font-weight:600;margin:0 0 4px">এখনো কোনো product নেই</div>
<div class="pd-m" style="margin-bottom:14px">Product add করলেই তার landing page auto তৈরি হবে: ibrahimmonir.com/products/{slug}</div>
<a class="pd-btn" href="/admin/products/create">+ প্রথম Product add করো</a></div>
@elseif(($s['shown'] ?? 0) === 0)
<div class="pd-empty">
<div style="font-weight:600;margin:0 0 4px">Filter-এ কোনো product মিলল না</div>
<div class="pd-m" style="margin-bottom:14px">Search বা filter বদলে আবার চেষ্টা করো।</div>
<button type="button" class="pd-btn" wire:click="resetFilters" style="cursor:pointer">Filter Reset করো</button></div>
@else
<div class="pd-tablewrap"><table class="pd-table">
<thead><tr>
<th>Product</th><th>Visit</th><th>Unique</th><th>CTA Click</th><th>Download</th><th>Conversion</th><th></th>
</tr></thead>
<tbody>
@foreach(($s['products'] ?? []) as $p)
<tr style="{{ $p['is_active'] ? '' : 'opacity:.55' }}">
<td><div class="pd-prodcell">
@if($p['logo_url'])<img class="pd-logo" src="{{ $p['logo_url'] }}" alt="" loading="lazy" onerror="this.remove()">
@else<div class="pd-logo-fallback">{{ mb_strtoupper(mb_substr($p['title'], 0, 1)) }}</div>@endif
<div>
<div class="pd-title">{{ $p['title'] }}</div>
<div class="pd-sub">{{ $p['category'] }} · {{ $p['price_label'] }} · <span class="pd-dot {{ $p['is_active'] ? '' : 'off' }}"></span>{{ $p['is_active'] ? 'Active' : 'Inactive' }}@if($p['is_featured']) · ★ Featured @endif</div>
</div>
</div></td>
<td><span class="pd-num">{{ number_format($p['total']['visits']) }}</span>
<div class="pd-ranges">আজ {{ $p['today']['visits'] }} · 7d {{ $p['last7']['visits'] }} · 30d {{ $p['last30']['visits'] }} · <span class="pd-trend {{ $p['trend']['dir'] }}">{{ $p['trend']['label'] }}</span></div></td>
<td><span class="pd-num">{{ number_format($p['total']['unique']) }}</span></td>
<td><span class="pd-num">{{ number_format($p['total']['clicks']) }}</span>
<div class="pd-ranges">আজ {{ $p['today']['clicks'] }} · 7d {{ $p['last7']['clicks'] }} · 30d {{ $p['last30']['clicks'] }}</div></td>
<td><span class="pd-num">{{ number_format($p['total']['downloads']) }}</span>
<div class="pd-ranges">আজ {{ $p['today']['downloads'] }} · 7d {{ $p['last7']['downloads'] }} · 30d {{ $p['last30']['downloads'] }}</div></td>
<td><div class="pd-conv"><div class="pd-bar"><div style="width:{{ min(100, max(0, $p['total']['conversion'])) }}%"></div></div><b>{{ $p['total']['conversion'] }}%</b></div></td>
<td class="pd-links"><a href="{{ $p['landing_url'] }}" target="_blank" rel="noopener">Landing ↗</a><span>·</span><a href="{{ $p['edit_url'] }}">Edit</a></td>
</tr>
@endforeach
</tbody></table></div>
@endif

<div class="pd-m" style="margin-top:12px">Notun product add korlei landing page auto toiri hobe: ibrahimmonir.com/products/{slug} · Visit counting চালু হওয়ার দিন থেকে data জমছে, bot/preview count হয় না।</div>
</div>
</x-filament-panels::page>

{{-- Minimal professional dashboard v3 --}}
