<x-filament-panels::page>
    {{ $this->infolist }}

    @php $t = $this->timeline(); @endphp
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(340px,1fr));gap:16px;margin-top:16px">
        <div style="border:1px solid rgba(128,128,128,.25);border-radius:16px;padding:20px">
            <div style="font-weight:700;font-size:15px;margin-bottom:12px">📨 Messages Sent ({{ count($t['messages']) }})</div>
            @forelse ($t['messages'] as $m)
                <div style="padding:10px 0;border-top:1px solid rgba(128,128,128,.18);font-size:13px">
                    <b>{{ $m['subject'] }}</b>
                    <span style="float:right;font-weight:700;color:{{ $m['status'] === 'sent' ? '#16a34a' : ($m['status'] === 'failed' ? '#dc2626' : '#d97706') }}">{{ ucfirst($m['status']) }}</span>
                    <div style="opacity:.7;margin-top:2px">{{ $m['when'] }} · 👀 {{ $m['opens'] }} opens · 🖱️ {{ $m['clicks'] }} clicks</div>
                    @if (!empty($m['error']))<div style="color:#dc2626;font-size:12px;margin-top:2px">{{ $m['error'] }}</div>@endif
                    @if (!empty($m['body']))
                        <details style="margin-top:6px">
                            <summary style="cursor:pointer;opacity:.8">Email body preview</summary>
                            <div style="white-space:pre-wrap;background:rgba(128,128,128,.08);border-radius:8px;padding:10px;margin-top:6px;max-height:300px;overflow:auto">{{ $m['body'] }}</div>
                        </details>
                    @endif
                </div>
            @empty
                <div style="opacity:.65;font-size:13px">এখনো এই lead-কে কোনো email পাঠানো হয়নি।</div>
            @endforelse
        </div>

        <div style="border:1px solid rgba(128,128,128,.25);border-radius:16px;padding:20px">
            <div style="font-weight:700;font-size:15px;margin-bottom:12px">🕐 Activity Timeline</div>
            @forelse ($t['events'] as $e)
                <div style="display:flex;gap:10px;padding:8px 0;border-top:1px solid rgba(128,128,128,.18);font-size:13px">
                    <span>{{ ['open' => '👀', 'click' => '🖱️', 'unsubscribe' => '🚫', 'bounce' => '⚠️'][$e['type']] ?? '•' }}</span>
                    <div>
                        <b>{{ ucfirst($e['type']) }}</b> <span style="opacity:.7">· {{ $e['when'] }}</span>
                        @if (!empty($e['url']))<div style="opacity:.7;word-break:break-all">{{ $e['url'] }}</div>@endif
                    </div>
                </div>
            @empty
                <div style="opacity:.65;font-size:13px">Open/click এলে এখানে timeline দেখাবে।</div>
            @endforelse
        </div>
    </div>
</x-filament-panels::page>
