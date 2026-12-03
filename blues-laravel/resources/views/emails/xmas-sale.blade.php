<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>{{ $pct }}% OFF at {{ $siteName }}</title>
</head>
<body style="margin:0;padding:0;background:#0b1220;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Arial,sans-serif;">
<div style="max-width:520px;margin:0 auto;padding:28px 16px;">
  <div style="background:#13213b;border-radius:16px;overflow:hidden;border:1px solid #1f3358;">
    <div style="background:linear-gradient(135deg,#b91c1c,#166534);padding:30px 24px;text-align:center;">
      <div style="font-size:30px;line-height:1;">🎄🎁</div>
      <h1 style="color:#ffffff;font-size:28px;margin:12px 0 0;font-weight:800;">{{ $pct }}% OFF everything</h1>
      <p style="color:#fef3c7;font-size:14px;margin:8px 0 0;">{{ $siteName }} Christmas Special</p>
    </div>
    <div style="padding:24px;text-align:center;">
      <p style="color:#e2e8f0;font-size:15px;line-height:1.6;margin:0 0 20px;">Hi {{ $name }}, enjoy {{ $pct }}% off every purchase until January 6. It's applied automatically at checkout.</p>
      <a href="{{ $shopUrl }}" style="display:inline-block;background:#16a34a;color:#ffffff;text-decoration:none;font-weight:700;font-size:15px;padding:12px 30px;border-radius:10px;">Shop now</a>
    </div>
    <div style="padding:14px 24px 20px;border-top:1px solid #1f3358;text-align:center;">
      <p style="color:#64748b;font-size:12px;margin:0;"><a href="{{ $unsubscribe }}" style="color:#94a3b8;">Unsubscribe</a></p>
    </div>
  </div>
</div>
</body>
</html>
