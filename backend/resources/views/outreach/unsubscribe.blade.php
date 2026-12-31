<!DOCTYPE html>
<html lang="en">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Unsubscribe — Ibrahim Monir</title></head>
<body style="margin:0;padding:40px 20px;background:#f6f7f9;font-family:Arial,Helvetica,sans-serif;color:#1f2937;">
<div style="max-width:480px;margin:0 auto;background:#fff;border-radius:12px;padding:32px;text-align:center;">
@if($done)
<h1 style="font-size:20px;margin:0 0 12px;">You are unsubscribed</h1>
<p style="line-height:1.6;color:#4b5563;">{{ $lead->email }} will not receive any more outreach emails from Ibrahim Monir. Sorry for the interruption.</p>
@else
<h1 style="font-size:20px;margin:0 0 12px;">Unsubscribe {{ $lead->business_name }}?</h1>
<p style="line-height:1.6;color:#4b5563;">Confirm and {{ $lead->email }} will never receive outreach emails from me again.</p>
<form method="POST" action="{{ url('/outreach/unsubscribe/' . $lead->token) }}">
@csrf
<button type="submit" style="background:#b45309;color:#fff;border:none;border-radius:8px;padding:12px 28px;font-size:15px;cursor:pointer;">Yes, unsubscribe me</button>
</form>
@endif
<p style="margin-top:24px;font-size:12px;color:#9ca3af;"><a href="https://ibrahimmonir.com" style="color:#9ca3af;">ibrahimmonir.com</a></p>
</div>
</body>
</html>
