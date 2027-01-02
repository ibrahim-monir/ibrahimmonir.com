<x-filament-panels::page>
<style>
.pd{--b:rgba(128,128,128,.22);font-size:14px}
.pd-head{display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:12px;margin-bottom:18px}
.pd-head h2{font-size:22px;font-weight:800;letter-spacing:-.02em;margin:0}
.pd-head p{opacity:.65;font-size:12px;margin:2px 0 0}
.pd-btn{display:inline-block;padding:8px 16px;border-radius:10px;font-weight:600;font-size:13px;color:#fff!important;background:linear-gradient(135deg,#4f46e5,#7c3aed);box-shadow:0 4px 14px rgba(79,70,229,.35);text-decoration:none}
.pd-btn-ghost{display:inline-block;padding:8px 14px;border-radius:10px;font-weight:600;font-size:13px;border:1px solid var(--b);text-decoration:none;color:inherit;background:transparent;cursor:pointer}
.pd-kpis{display:grid;grid-template-columns:repeat(auto-fit,minmax(175px,1fr));gap:14px;margin-bottom:18px}
.pd-kpi{border-radius:16px;padding:18px;color:#fff;box-shadow:0 8px 24px rgba(0,0,0,.18);transition:transform .15s;position:relative;overflow:hidden}
.pd-kpi:hover{transform:translateY(-3px)}
.pd-kpi .ic{font-size:20px;line-height:1}
.pd-kpi .l{font-size:12px;font-weight:600;text-transform:uppercase;letter-spacing:.06em;opacity:.88;margin-top:8px}
.pd-kpi .v{font-size:30px;font-weight:800;line-height:1.15;margin-top:2px}
.pd-kpi .s{font-size:12px;opacity:.88;display:flex;align-items:center;gap:8px;flex-wrap:wrap}
.pd-trend{font-size:11px;font-weight:800;padding:2px 8px;border-radius:999px;background:rgba(255,255,255,.22)}
.pd-card{border:1px solid var(--b);border-radius:16px;padding:20px;margin-bottom:18px;box-shadow:0 2px 10px rgba(0,0,0,.05)}
.pd-card h3{font-size:15px;font-weight:700;margin:0 0 14px}
.pd-m{opacity:.65;font-size:12px}
.pd-tools{display:flex;flex-wrap:wrap;gap:10px;align-items:center;margin-bottom:16px}
.pd-tools input,.pd-tools select{padding:9px 12px;border-radius:10px;border:1px solid var(--b);background:transparent;color:inherit;font-size:13px;min-height:38px}
.pd-tools input{flex:1 1 220px}
.pd-tools select option{color:#111}
.pd-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(320px,1fr));gap:16px}
.pd-prod{border:1px solid var(--b);border-radius:16px;overflow:hidden;box-shadow:0 2px 10px rgba(0,0,0,.06);display:flex;flex-direction:column;transition:transform .15s,box-shadow .15s}
.pd-prod:hover{transform:translateY(-3px);box-shadow:0 10px 28px rgba(0,0,0,.14)}
.pd-banner{height:110px;background:linear-gradient(135deg,#1e293b,#4f46e5);position:relative}
.pd-banner img{width:100%;height:100%;object-fit:cover;display:block}
.pd-logo{position:absolute;left:16px;bottom:-22px;width:52px;height:52px;border-radius:14px;background:#fff;border:2px solid rgba(255,255,255,.9);box-shadow:0 4px 14px rgba(0,0,0,.25);object-fit:contain;padding:4px;box-sizing:border-box}
.pd-logo-fallback{position:absolute;left:16px;bottom:-22px;width:52px;height:52px;border-radius:14px;background:linear-gradient(135deg,#4f46e5,#06b6d4);color:#fff;font-weight:800;font-size:20px;display:flex;align-items:center;justify-content:center;box-shadow:0 4px 14px rgba(0,0,0,.25)}
.pd-body{padding:32px 18px 18px;display:flex;flex-direction:column;gap:12px;flex:1}
.pd-title{font-size:16px;font-weight:800;line-height:1.3}
.pd-pills{display:flex;flex-wrap:wrap;gap:6px}
.pd-pill{font-size:11px;font-weight:700;padding:2px 9px;border-radius:999px;background:rgba(128,128,128,.18)}
.pd-pill-on{background:rgba(22,163,74,.18);color:#16a34a}
.pd-pill-off{background:rgba(220,38,38,.15);color:#dc2626}
.pd-pill-feat{background:rgba(217,119,6,.18);color:#d97706}
.pd-metrics{display:grid;grid-template-columns:repeat(4,1fr);gap:8px;text-align:center}
.pd-metric{background:rgba(128,128,128,.08);border-radius:10px;padding:8px 2px}
.pd-metric .n{font-size:16px;font-weight:800}
.pd-metric .t{font-size:10px;opacity:.65;text-transform:uppercase;letter-spacing:.04em}
.pd-ranges{font-size:12px;display:grid;gap:4px}
.pd-ranges div{display:flex;justify-content:space-between}
.pd-bar{flex:1;background:rgba(128,128,128,.15);border-radius:999px;height:10px;overflow:hidden}
.pd-bar>div{height:100%;border-radius:999px;background:linear-gradient(90deg,#059669,#34d399)}
.pd-actions{display:flex;gap:8px;margin-top:auto}
.pd-actions a{flex:1;text-align:center;padding:8px 10px;border-radius:10px;font-size:13px;font-weight:600;text-decoration:none}
.pd-actions .go{color:#fff!important;background:linear-gradient(135deg,#0891b2,#06b6d4)}
.pd-actions .ed{border:1px solid var(--b);color:inherit}
.pd-empty{border:1px dashed var(--b);border-radius:16px;padding:44px 20px;text-align:center}
.pd-empty .big{font-size:40px}
@media(max-width:640px){.pd-grid{grid-template-columns:1fr}.pd-metrics{grid-template-columns:repeat(2,1fr)}.pd-tools select{flex:1 1 45%}}
</style>
<div class="pd" wire:poll.visible.30s="refreshStats">
@php $s = $stats; @endphp

<div class="pd-head"><div><h2>📦 Products Dashboard</h2>
<p>প্রতি ৩০ সেকেন্ডে auto-update · শেষ update: {{ $s['updated_at'] ?? '—' }} · trend = গত 7 দিন vs আগের 7 দিন</p></div>
<div style="display:flex;gap:8px;flex-wrap:wrap">
<a class="pd-btn-ghost" href="/admin/products">সব Product</a>
<a class="pd-btn" href="/admin/products/create">+ নতুন Product</a>
</div></div>

<div class="pd-kpis">
@foreach([
['📦','Products',($s['active'] ?? 0) . ' / ' . ($s['count'] ?? 0),'active / মোট',null,'linear-gradient(135deg,#4f46e5,#7c3aed)'],
['👀','Landing Visit',number_format($s['visits_total'] ?? 0),'আজ ' . number_format($s['visits_today'] ?? 0),$s['visits_trend'] ?? null,'linear-gradient(135deg,#2563eb,#38bdf8)'],
['🖱️','CTA Click',number_format($s['clicks_total'] ?? 0),'আজ ' . number_format($s['clicks_today'] ?? 0),$s['clicks_trend'] ?? null,'linear-gradient(135deg,#d97706,#f59e0b)'],
['📥','Download',number_format($s['downloads_total'] ?? 0),'আজ ' . number_format($s['downloads_today'] ?? 0),$s['downloads_trend'] ?? null,'linear-gradient(135deg,#059669,#34d399)'],
['🎯','Conversion',($s['conversion'] ?? 0) . '%','visit → CTA click',null,'linear-gradient(135deg,#db2777,#f472b6)'],
] as [$icon,$label,$value,$sub,$trend,$bg])
<div class="pd-kpi" style="background:{{ $bg }}">
<div class="ic">{{ $icon }}</div><div class="l">{{ $label }}</div><div class="v">{{ $value }}</div>
<div class="s"><span>{{ $sub }}</span>@if($trend)<span class="pd-trend">{{ $trend['label'] }}</span>@endif</div>
</div>
@endforeach
</div>

<div class="pd-card"><h3>📈 Last 14 Days — Visit / CTA Click / Download</h3>
<div class="pd-m" style="margin-bottom:12px"><span style="color:#2563eb">■</span> Visit <span style="color:#d97706">■</span> CTA Click <span style="color:#16a34a">■</span> Download</div>
@php $maxD = max(1, collect($s['days'] ?? [])->max(fn ($d) => max($d['visits'], $d['clicks'], $d['downloads']))); @endphp
<div style="display:flex;align-items:flex-end;gap:6px;height:150px;overflow-x:auto">
@foreach(($s['days'] ?? []) as $d)
<div style="flex:1;min-width:34px;text-align:center"><div style="display:flex;align-items:flex-end;justify-content:center;gap:2px;height:112px">
<div title="Visit {{ $d['visits'] }}" style="width:30%;background:linear-gradient(180deg,#38bdf8,#2563eb);border-radius:4px 4px 0 0;height:{{ max(2, round($d['visits'] / $maxD * 100)) }}px"></div>
<div title="CTA Click {{ $d['clicks'] }}" style="width:30%;background:linear-gradient(180deg,#f59e0b,#d97706);border-radius:4px 4px 0 0;height:{{ max(2, round($d['clicks'] / $maxD * 100)) }}px"></div>
<div title="Download {{ $d['downloads'] }}" style="width:30%;background:linear-gradient(180deg,#34d399,#059669);border-radius:4px 4px 0 0;height:{{ max(2, round($d['downloads'] / $maxD * 100)) }}px"></div>
</div><div class="pd-m" style="font-size:10px;margin-top:5px;white-space:nowrap">{{ $d['date'] }}</div></div>
@endforeach
</div></div>

<div class="pd-tools">
<input type="search" wire:model.live.debounce.400ms="search" placeholder="🔍 Product খুঁজুন (নাম / category)…">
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
<div class="pd-m" style="margin-bottom:12px">দেখানো হচ্ছে <b>{{ $s['shown'] ?? 0 }}</b> / {{ $s['count'] ?? 0 }} product</div>

@if(($s['count'] ?? 0) === 0)
<div class="pd-empty"><div class="big">📦</div>
<div style="font-weight:700;margin:8px 0 4px">এখনো কোনো product নেই</div>
<div class="pd-m" style="margin-bottom:16px">Product add করলেই তার landing page auto তৈরি হবে: ibrahimmonir.com/products/{slug}</div>
<a class="pd-btn" href="/admin/products/create">+ প্রথম Product add করো</a></div>
@elseif(($s['shown'] ?? 0) === 0)
<div class="pd-empty"><div class="big">🔍</div>
<div style="font-weight:700;margin:8px 0 4px">Filter-এ কোনো product মিলল না</div>
<div class="pd-m" style="margin-bottom:16px">Search বা filter বদলে আবার চেষ্টা করো।</div>
<button type="button" class="pd-btn" wire:click="resetFilters" style="border:0;cursor:pointer">Filter Reset করো</button></div>
@else
<div class="pd-grid">
@foreach(($s['products'] ?? []) as $p)
<div class="pd-prod" style="{{ $p['is_active'] ? '' : 'opacity:.65' }}">
<div class="pd-banner">
@if($p['banner_url'])<img src="{{ $p['banner_url'] }}" alt="{{ $p['title'] }}" loading="lazy" onerror="this.remove()">@endif
@if($p['logo_url'])<img class="pd-logo" src="{{ $p['logo_url'] }}" alt="" loading="lazy" onerror="this.remove()">
@else<div class="pd-logo-fallback">{{ mb_strtoupper(mb_substr($p['title'], 0, 1)) }}</div>@endif
</div>
<div class="pd-body">
<div class="pd-title">{{ $p['title'] }}</div>
<div class="pd-pills">
<span class="pd-pill">{{ $p['category'] }}</span>
<span class="pd-pill">{{ $p['price_label'] }}</span>
<span class="pd-pill {{ $p['is_active'] ? 'pd-pill-on' : 'pd-pill-off' }}">{{ $p['is_active'] ? '● Active' : '● Inactive' }}</span>
@if($p['is_featured'])<span class="pd-pill pd-pill-feat">★ Featured</span>@endif
<span class="pd-pill" title="Visit trend: গত 7 দিন vs আগের 7 দিন">{{ $p['trend']['label'] }} trend</span>
</div>
<div class="pd-metrics">
<div class="pd-metric"><div class="n">{{ number_format($p['total']['visits']) }}</div><div class="t">Visit</div></div>
<div class="pd-metric"><div class="n">{{ number_format($p['total']['unique']) }}</div><div class="t">Unique</div></div>
<div class="pd-metric"><div class="n">{{ number_format($p['total']['clicks']) }}</div><div class="t">CTA Click</div></div>
<div class="pd-metric"><div class="n">{{ number_format($p['total']['downloads']) }}</div><div class="t">Download</div></div>
</div>
<div class="pd-ranges">
<div><span class="pd-m">আজ</span><span>👀 {{ $p['today']['visits'] }} · 🖱️ {{ $p['today']['clicks'] }} · 📥 {{ $p['today']['downloads'] }}</span></div>
<div><span class="pd-m">7 দিন</span><span>👀 {{ $p['last7']['visits'] }} · 🖱️ {{ $p['last7']['clicks'] }} · 📥 {{ $p['last7']['downloads'] }}</span></div>
<div><span class="pd-m">30 দিন</span><span>👀 {{ $p['last30']['visits'] }} · 🖱️ {{ $p['last30']['clicks'] }} · 📥 {{ $p['last30']['downloads'] }}</span></div>
</div>
<div>
<div style="display:flex;justify-content:space-between;font-size:12px;margin-bottom:5px">
<span class="pd-m">Conversion (visit → click)</span><b>{{ $p['total']['conversion'] }}%</b></div>
<div class="pd-bar"><div style="width:{{ min(100, max(0, $p['total']['conversion'])) }}%"></div></div>
</div>
<div class="pd-actions">
<a class="go" href="{{ $p['landing_url'] }}" target="_blank" rel="noopener">Landing ↗</a>
<a class="ed" href="{{ $p['edit_url'] }}">Edit</a>
</div>
</div>
</div>
@endforeach
</div>
@endif

<div class="pd-m" style="margin-top:16px">Notun product add korlei landing page auto toiri hobe: ibrahimmonir.com/products/{slug} · Visit counting চালু হওয়ার দিন থেকে data জমছে, bot/preview count হয় না।</div>
</div>
</x-filament-panels::page>

{{-- SaaS dashboard v2 --}}
