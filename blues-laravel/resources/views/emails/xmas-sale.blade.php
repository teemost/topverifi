<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>{{ $pct }}% OFF at {{ $siteName }}</title>
</head>
<body style="margin:0;padding:0;background:#0b1220;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Arial,sans-serif;">
<div style="max-width:560px;margin:0 auto;padding:32px 16px;">
  <div style="background:#13213b;border-radius:16px;overflow:hidden;border:1px solid #1f3358;">
    <div style="background:linear-gradient(135deg,#b91c1c,#166534);padding:32px 28px;text-align:center;">
      <div style="font-size:34px;line-height:1;">🎄🎁❄️</div>
      <p style="color:#fde68a;font-size:13px;font-weight:700;letter-spacing:1px;margin:14px 0 6px;text-transform:uppercase;">{{ $siteName }} Christmas Special</p>
      <h1 style="color:#ffffff;font-size:30px;margin:0;font-weight:800;">{{ $pct }}% OFF every purchase</h1>
      <p style="color:#fef3c7;font-size:14px;margin:10px 0 0;">Applied automatically at checkout. No code needed.</p>
    </div>
    <div style="padding:26px 28px 8px;">
      <p style="color:#e2e8f0;font-size:15px;line-height:1.6;margin:0 0 14px;">Hi {{ $name }},</p>
      <p style="color:#cbd5e1;font-size:15px;line-height:1.6;margin:0 0 18px;">Every virtual number and boosting order is {{ $pct }}% cheaper right now. <strong style="color:#fde68a;">{{ $daysLeft === 'Last day' ? 'Today is the last day' : $daysLeft . ' left' }}</strong> before the sale ends on January 6.</p>
      @if(!empty($services))
      <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border-collapse:collapse;margin:0 0 20px;">
        @foreach($services as $s)
        @php($new = round($s['old'] * (1 - $pctNum / 100), 2))
        <tr>
          <td style="padding:10px 0;border-bottom:1px solid #1f3358;color:#f1f5f9;font-size:14px;">{{ $s['name'] }} number</td>
          <td style="padding:10px 0;border-bottom:1px solid #1f3358;text-align:right;font-size:14px;white-space:nowrap;">
            <span style="color:#64748b;text-decoration:line-through;margin-right:6px;">from ₦{{ number_format($s['old']) }}</span>
            <span style="color:#4ade80;font-weight:700;">₦{{ number_format($new) }}</span>
          </td>
        </tr>
        @endforeach
      </table>
      @endif
      <div style="text-align:center;margin:6px 0 10px;">
        <a href="{{ $shopUrl }}" style="display:inline-block;background:#16a34a;color:#ffffff;text-decoration:none;font-weight:700;font-size:15px;padding:13px 30px;border-radius:10px;">Shop now</a>
      </div>
      <p style="text-align:center;margin:8px 0 22px;"><a href="{{ $boostUrl }}" style="color:#38bdf8;font-size:13px;">Or boost your socials for less</a></p>
    </div>
    <div style="padding:16px 28px 24px;border-top:1px solid #1f3358;text-align:center;">
      <p style="color:#64748b;font-size:12px;line-height:1.6;margin:0;">You're getting this because you have a {{ $siteName }} account with email updates on.<br>
      <a href="{{ $unsubscribe }}" style="color:#94a3b8;">Unsubscribe</a> from these emails.</p>
    </div>
  </div>
</div>
</body>
</html>
