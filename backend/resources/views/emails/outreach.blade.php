<!DOCTYPE html>
<html lang="{{ preg_match('/\p{Bengali}/u', $bodyText) ? 'bn' : 'en' }}">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="color-scheme" content="light">
<title>Ibrahim Monir</title>
</head>
@php
    $isBn = (bool) preg_match('/\p{Bengali}/u', $bodyText);
    $paragraphs = preg_split("/\n\s*\n/", trim($bodyText));
    $whatsapp = preg_replace('/\D+/', '', (string) config('outreach.whatsapp'));
@endphp
<body style="margin:0;padding:0;background:#eef1f5;font-family:'Segoe UI',Arial,Helvetica,sans-serif;color:#1f2937;">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#eef1f5;padding:28px 12px;">
<tr><td align="center">
<table role="presentation" width="600" cellpadding="0" cellspacing="0" style="width:100%;max-width:600px;background:#ffffff;border-radius:16px;overflow:hidden;box-shadow:0 4px 24px rgba(15,23,42,.08);">

  {{-- Branded header --}}
  <tr><td style="background:linear-gradient(135deg,#0f172a 0%,#1e3a5f 60%,#b45309 130%);padding:28px 36px;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0"><tr>
      <td style="vertical-align:middle;">
        <div style="font-size:24px;font-weight:800;color:#ffffff;letter-spacing:.2px;">Ibrahim <span style="color:#fbbf24;">Monir</span></div>
        <div style="font-size:13px;color:#cbd5e1;margin-top:4px;">Full-Stack Developer &middot; Web Developer, Tech Entrepreneur</div>
      </td>
      <td align="right" style="vertical-align:middle;">
        <span style="display:inline-block;background:rgba(251,191,36,.15);border:1px solid rgba(251,191,36,.45);color:#fde68a;font-size:11px;font-weight:700;padding:6px 12px;border-radius:999px;white-space:nowrap;">Since 2016 &middot; 450+ Projects</span>
      </td>
    </tr></table>
  </td></tr>

  {{-- Body --}}
  <tr><td style="padding:34px 36px 8px;">
    @foreach($paragraphs as $paragraph)
      @php $p = trim($paragraph); @endphp
      @if(preg_match('#^https?://\S+$#', $p))
        {{-- Proposal CTA button --}}
        <table role="presentation" cellpadding="0" cellspacing="0" style="margin:6px auto 22px;"><tr>
          <td align="center" bgcolor="#b45309" style="border-radius:10px;">
            <a href="{{ $p }}" target="_blank" style="display:inline-block;padding:14px 34px;font-size:16px;font-weight:700;color:#ffffff;text-decoration:none;border-radius:10px;">{{ $isBn ? 'আপনার প্রস্তাবটি দেখুন' : 'View Your Proposal' }} &rarr;</a>
          </td>
        </tr></table>
      @elseif(str_starts_with($p, 'ধন্যবাদান্তে') || str_starts_with($p, 'ভালো থাকবেন') || str_starts_with($p, 'Best regards') || str_starts_with($p, 'All the best'))
        {{-- Sign-off handled by signature block below --}}
        <p style="margin:0 0 6px;line-height:1.7;font-size:15.5px;color:#374151;">{{ strtok($p, "\n") }}</p>
      @else
        <p style="margin:0 0 17px;line-height:1.75;font-size:15.5px;color:#374151;">{!! preg_replace('#(https?://[^\s<]+)#', '<a href="$1" style="color:#b45309;font-weight:600;text-decoration:none;">$1</a>', nl2br(e($p))) !!}</p>
      @endif
    @endforeach
  </td></tr>

  {{-- Services strip --}}
  <tr><td style="padding:10px 36px 4px;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f8fafc;border:1px solid #e5e7eb;border-radius:12px;">
      <tr><td style="padding:16px 20px;">
        <div style="font-size:11px;font-weight:800;letter-spacing:1.4px;color:#b45309;text-transform:uppercase;margin-bottom:10px;">{{ $isBn ? 'আমি যা তৈরি করি' : 'What I Build' }}</div>
        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="font-size:13.5px;color:#374151;line-height:1.5;">
          <tr>
            <td style="padding:3px 8px 3px 0;vertical-align:top;">&#10003;&nbsp; WordPress / WooCommerce</td>
            <td style="padding:3px 0;vertical-align:top;">&#10003;&nbsp; Laravel &amp; Next.js / React</td>
          </tr>
          <tr>
            <td style="padding:3px 8px 3px 0;vertical-align:top;">&#10003;&nbsp; {{ $isBn ? 'ই-কমার্স ও অনলাইন অর্ডার' : 'E-commerce Stores' }}</td>
            <td style="padding:3px 0;vertical-align:top;">&#10003;&nbsp; {{ $isBn ? 'POS / CRM / ইনভেন্টরি সিস্টেম' : 'SaaS, POS, CRM &amp; APIs' }}</td>
          </tr>
        </table>
      </td></tr>
    </table>
  </td></tr>

  {{-- Signature --}}
  <tr><td style="padding:24px 36px 30px;">
    <table role="presentation" cellpadding="0" cellspacing="0"><tr>
      <td style="vertical-align:top;padding-right:16px;">
        <div style="width:52px;height:52px;border-radius:50%;background:linear-gradient(135deg,#1e3a5f,#b45309);color:#ffffff;font-size:19px;font-weight:800;text-align:center;line-height:52px;">IM</div>
      </td>
      <td style="vertical-align:top;">
        <div style="font-size:16px;font-weight:800;color:#111827;">Ibrahim Monir</div>
        <div style="font-size:13px;color:#6b7280;margin:2px 0 8px;">Full-Stack Developer &middot; Dhaka, Bangladesh</div>
        <div style="font-size:13.5px;line-height:1.7;">
          <a href="https://ibrahimmonir.com" style="color:#b45309;font-weight:600;text-decoration:none;">ibrahimmonir.com</a>
          @if($whatsapp)
            &nbsp;&middot;&nbsp; <a href="tel:+{{ $whatsapp }}" style="color:#374151;text-decoration:none;">+{{ $whatsapp }}</a>
            &nbsp;&middot;&nbsp; <a href="https://wa.me/{{ $whatsapp }}" style="color:#15803d;font-weight:600;text-decoration:none;">WhatsApp</a>
          @endif
        </div>
      </td>
    </tr></table>
  </td></tr>

  {{-- Footer --}}
  <tr><td style="background:#f8fafc;border-top:1px solid #e5e7eb;padding:18px 36px;">
    <p style="margin:0;font-size:12px;line-height:1.65;color:#9ca3af;text-align:center;">
      {{ $isBn ? 'আপনার ব্যবসার যোগাযোগের তথ্য পাবলিকভাবে তালিকাভুক্ত থাকায় এই ইমেইলটি পাঠানো হয়েছে।' : 'You received this because your business contact is publicly listed.' }}<br>
      <a href="{{ $unsubscribeUrl }}" style="color:#6b7280;text-decoration:underline;">{{ $isBn ? 'আর ইমেইল পেতে না চাইলে আনসাবস্ক্রাইব করুন' : 'Unsubscribe' }}</a>
      &nbsp;&middot;&nbsp; Ibrahim Monir &middot; Dhaka, Bangladesh
    </p>
  </td></tr>

</table>
</td></tr>
</table>
<img src="{{ $pixelUrl }}" width="1" height="1" alt="" style="display:none;">
</body>
</html>
