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
        <div style="margin-top:6px;font-size:12px;opacity:.6">প্রতি ৩০ সেকেন্ডে নিজে নিজে update হয় — page reload লাগবে না</div>
    </div>

    {{ $this->form }}
</x-filament-panels::page>
