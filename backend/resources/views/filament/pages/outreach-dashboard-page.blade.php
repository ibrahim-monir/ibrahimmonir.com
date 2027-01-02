<x-filament-panels::page>
<style>
.od{--b:rgba(128,128,128,.22);font-size:14px}
.od-head{display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:12px;margin-bottom:18px}
.od-head h2{font-size:22px;font-weight:800;letter-spacing:-.02em;margin:0}
.od-head p{opacity:.65;font-size:12px;margin:2px 0 0}
.od-btn{display:inline-block;padding:8px 16px;border-radius:10px;font-weight:600;font-size:13px;color:#fff!important;background:linear-gradient(135deg,#4f46e5,#7c3aed);box-shadow:0 4px 14px rgba(79,70,229,.35);text-decoration:none}
.od-kpis{display:grid;grid-template-columns:repeat(auto-fit,minmax(160px,1fr));gap:14px;margin-bottom:18px}
.od-kpi{display:block;text-decoration:none;border-radius:16px;padding:18px;color:#fff;box-shadow:0 8px 24px rgba(0,0,0,.18);transition:transform .15s}
.od-kpi:hover{transform:translateY(-3px)}
.od-kpi .l{font-size:12px;font-weight:600;text-transform:uppercase;letter-spacing:.06em;opacity:.85}
.od-kpi .v{font-size:32px;font-weight:800;line-height:1.15;margin-top:4px}
.od-kpi .s{font-size:12px;opacity:.85}
.od-card{border:1px solid var(--b);border-radius:16px;padding:20px;margin-bottom:18px;box-shadow:0 2px 10px rgba(0,0,0,.05)}
.od-card h3{font-size:15px;font-weight:700;margin:0 0 14px}
.od-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(320px,1fr));gap:14px;margin-bottom:18px}
.od-grid .od-card{margin-bottom:0}
.od-row{display:flex;align-items:center;gap:12px;padding:7px 6px;border-radius:8px;text-decoration:none;color:inherit;font-size:13px}
a.od-row:hover{background:rgba(128,128,128,.12)}
.od-bar{flex:1;background:rgba(128,128,128,.15);border-radius:999px;height:10px;overflow:hidden}
.od-bar>div{height:100%;border-radius:999px;background:linear-gradient(90deg,#4f46e5,#06b6d4)}
.od-pill{font-size:11px;font-weight:700;padding:2px 9px;border-radius:999px;background:rgba(128,128,128,.18)}
.od-m{opacity:.65;font-size:12px}
</style>
<div class="od" wire:poll.visible.30s="refreshStats">
@php
$s=$stats; $leadsUrl='/admin/outreach-leads';
$filterUrl=fn($k,$v)=>($v===null||$v==='')?$leadsUrl:$leadsUrl.'?tableFilters['.$k.'][value]='.urlencode($v);
@endphp
<div class="od-head"><div><h2>🚀 Outreach Dashboard</h2>
<p>প্রতি ৩০ সেকেন্ডে auto-update · শেষ update: {{ $s['updatedAt'] ?? '' }} · card/row click করলে filtered lead list খুলবে</p></div>
<a class="od-btn" href="{{ $leadsUrl }}">👥 সব Lead দেখো →</a></div>

<div class="od-kpis">
@foreach([
['👥 Total Leads',$s['totalLeads']??0,'সব lead','linear-gradient(135deg,#4f46e5,#7c3aed)',$leadsUrl],
['📨 Contacted',$s['contacted']??0,'email পাঠানো হয়েছে','linear-gradient(135deg,#0891b2,#06b6d4)',$filterUrl('status','contacted')],
['📤 Sent আজ / Cap',($s['sentToday']??0).' / '.($s['cap']??0),'মোট sent '.($s['sentTotal']??0),'linear-gradient(135deg,#d97706,#f59e0b)','/admin/outreach-messages'],
['👀 Opens',$s['opens']??0,($s['openRate']??0).'% unique open rate','linear-gradient(135deg,#2563eb,#38bdf8)','/admin/outreach-messages'],
['🖱️ Clicks',$s['clicks']??0,($s['clickRate']??0).'% unique click rate','linear-gradient(135deg,#059669,#34d399)','/admin/outreach-messages'],
['💬 Replies+',$s['replies']??0,'replied / meeting / won','linear-gradient(135deg,#db2777,#f472b6)',$filterUrl('status','replied')],
['🚫 Unsubscribed',$s['unsubscribed']??0,'','linear-gradient(135deg,#475569,#94a3b8)',$filterUrl('status','unsubscribed')],
['⏳ Queued / ❌ Failed',($s['queued']??0).' / '.($s['failed']??0),'','linear-gradient(135deg,#dc2626,#f97316)','/admin/outreach-messages'],
] as [$label,$value,$sub,$bg,$href])
<a class="od-kpi" style="background:{{ $bg }}" href="{{ $href }}"><div class="l">{{ $label }}</div><div class="v">{{ $value }}</div>@if($sub)<div class="s">{{ $sub }}</div>@endif</a>
@endforeach
</div>

<div class="od-card"><h3>🔻 Conversion Funnel</h3>
@php $maxF=max(1,collect($s['funnel']??[])->max('value')); @endphp
@foreach(($s['funnel']??[]) as $f)
<div class="od-row"><div style="width:120px;font-weight:600">{{ $f['label'] }}</div>
<div class="od-bar"><div style="width:{{ max(2,round($f['value']/$maxF*100)) }}%"></div></div>
<div style="width:100px;text-align:right"><b>{{ $f['value'] }}</b> <span class="od-m">{{ round($f['value']/$maxF*100) }}%</span></div></div>
@endforeach</div>

<div class="od-card"><h3>📈 Last 14 Days — Sent / Open / Click</h3>
<div class="od-m" style="margin-bottom:12px"><span style="color:#d97706">■</span> Sent <span style="color:#2563eb">■</span> Open <span style="color:#16a34a">■</span> Click</div>
@php $maxD=max(1,collect($s['days']??[])->max(fn($d)=>max($d['sent'],$d['opens'],$d['clicks']))); @endphp
<div style="display:flex;align-items:flex-end;gap:6px;height:140px">
@foreach(($s['days']??[]) as $d)
<div style="flex:1;text-align:center"><div style="display:flex;align-items:flex-end;justify-content:center;gap:2px;height:104px">
<div title="Sent {{ $d['sent'] }}" style="width:30%;background:linear-gradient(180deg,#f59e0b,#d97706);border-radius:4px 4px 0 0;height:{{ max(2,round($d['sent']/$maxD*100)) }}px"></div>
<div title="Open {{ $d['opens'] }}" style="width:30%;background:linear-gradient(180deg,#38bdf8,#2563eb);border-radius:4px 4px 0 0;height:{{ max(2,round($d['opens']/$maxD*100)) }}px"></div>
<div title="Click {{ $d['clicks'] }}" style="width:30%;background:linear-gradient(180deg,#34d399,#059669);border-radius:4px 4px 0 0;height:{{ max(2,round($d['clicks']/$maxD*100)) }}px"></div>
</div><div class="od-m" style="font-size:10px;margin-top:5px">{{ $d['date'] }}</div></div>
@endforeach</div></div>

<div class="od-grid">
@foreach([['🏷️ Category / Niche',$s['byNiche']??[],'niche'],['📍 District / City',$s['byCity']??[],'city']] as [$title,$rows,$fk])
<div class="od-card"><h3>{{ $title }}</h3>
@php $maxR=max(1,collect($rows)->max('total')); @endphp
@foreach($rows as $r)
<a class="od-row" href="{{ $filterUrl($fk,$r['key']??null) }}">
<div style="width:42%;white-space:nowrap;overflow:hidden;text-overflow:ellipsis" title="{{ $r['name'] }}">{{ $r['name'] }}</div>
<div class="od-bar"><div style="width:{{ max(3,round($r['total']/$maxR*100)) }}%"></div></div>
<div style="width:86px;text-align:right"><b>{{ $r['total'] }}</b> <span class="od-m">· {{ $r['contacted'] }} sent</span></div></a>
@endforeach</div>
@endforeach
<div class="od-card"><h3>📌 Status Breakdown</h3>
@foreach(($s['byStatus']??[]) as $r)
<a class="od-row" href="{{ $filterUrl('status',$r['key']??null) }}"><span class="od-pill">{{ ucfirst(str_replace('_',' ',$r['name'])) }}</span><span style="flex:1"></span><b>{{ $r['total'] }}</b></a>
@endforeach</div>
</div>

<div class="od-grid">
<div class="od-card"><h3>🕐 Recent Messages</h3>
@forelse(($s['recent']??[]) as $m)
<a class="od-row" style="display:block" href="{{ $leadsUrl }}/{{ $m['lead_id'] }}">
<b>{{ $m['business'] }}</b> <span class="od-m">· {{ $m['when'] }}</span>
<span style="float:right;font-weight:700;color:{{ $m['status']==='sent'?'#16a34a':($m['status']==='failed'?'#dc2626':'#d97706') }}">{{ ucfirst($m['status']) }}</span>
<div class="od-m" style="white-space:nowrap;overflow:hidden;text-overflow:ellipsis">{{ $m['subject'] }}</div>
@if(!empty($m['error']))<div style="color:#dc2626;font-size:12px">{{ $m['error'] }}</div>@endif</a>
@empty<div class="od-m">এখনো কোনো message পাঠানো হয়নি।</div>@endforelse</div>

<div class="od-card"><h3>🔥 Top Engaged Leads</h3>
@forelse(($s['topEngaged']??[]) as $l)
<a class="od-row" style="display:block" href="{{ $leadsUrl }}/{{ $l['lead_id'] }}">
<b>{{ $l['business'] }}</b><span style="float:right">👀 {{ $l['opens'] }} · 🖱️ {{ $l['clicks'] }}</span>
<div class="od-m">{{ $l['niche'] }} · {{ $l['city'] }} · {{ ucfirst($l['status']) }}</div></a>
@empty<div class="od-m">Open/click এলে এখানে hot lead দেখাবে।</div>@endforelse</div>
</div>
</div>
</x-filament-panels::page>
