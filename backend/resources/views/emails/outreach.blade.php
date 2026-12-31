<!DOCTYPE html>
<html lang="en">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"></head>
<body style="margin:0;padding:24px;background:#f6f7f9;font-family:Arial,Helvetica,sans-serif;color:#1f2937;">
<div style="max-width:600px;margin:0 auto;background:#ffffff;border-radius:12px;padding:32px;">
@foreach(preg_split("/\n\s*\n/", trim($bodyText)) as $paragraph)
<p style="margin:0 0 16px;line-height:1.65;font-size:15px;">{!! preg_replace('#(https?://[^\s<]+)#', '<a href="$1" style="color:#b45309;font-weight:bold;">$1</a>', nl2br(e(trim($paragraph)))) !!}</p>
@endforeach
<hr style="border:none;border-top:1px solid #e5e7eb;margin:24px 0 16px;">
<p style="margin:0;font-size:12px;line-height:1.6;color:#6b7280;">
Ibrahim Monir · Web Developer &amp; Tech Entrepreneur · Dhaka, Bangladesh · since 2016<br>
<a href="https://ibrahimmonir.com" style="color:#6b7280;">ibrahimmonir.com</a><br>
You received this because your business contact is publicly listed.
<a href="{{ $unsubscribeUrl }}" style="color:#6b7280;text-decoration:underline;">Unsubscribe</a> — no more emails from me.
</p>
</div>
<img src="{{ $pixelUrl }}" width="1" height="1" alt="" style="display:none;">
</body>
</html>
