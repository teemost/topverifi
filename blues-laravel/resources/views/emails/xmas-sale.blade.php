<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>{{ $siteName }}</title>
</head>
<body style="margin:0;padding:0;background:#f4f5f7;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Arial,sans-serif;color:#1f2937;">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f4f5f7;">
  <tr><td align="center" style="padding:24px 12px;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:520px;background:#ffffff;border-radius:10px;">
      <tr><td style="padding:24px 28px 8px;font-size:18px;font-weight:700;color:#111827;">{{ $siteName }}</td></tr>
      <tr><td style="padding:8px 28px 4px;font-size:15px;line-height:1.6;">
        <p style="margin:0 0 14px;">Hi {{ $name }},</p>
        <p style="margin:0 0 14px;">Thanks for using {{ $siteName }} this year. As a Christmas thank-you, every purchase on your account is {{ $pct }}% off until January 6. The discount is applied automatically at checkout, so there's nothing to enter.</p>
        <p style="margin:0 0 20px;"><a href="{{ $shopUrl }}" style="display:inline-block;background:#166534;color:#ffffff;text-decoration:none;font-weight:600;padding:10px 22px;border-radius:6px;">Go to your dashboard</a></p>
        <p style="margin:0 0 6px;">Merry Christmas,<br>The {{ $siteName }} team</p>
      </td></tr>
      <tr><td style="padding:16px 28px 22px;font-size:12px;line-height:1.5;color:#6b7280;border-top:1px solid #e5e7eb;">
        You're receiving this because you have an account at {{ $siteName }} (topverifi.com). Questions? Just reply to this email.<br>
        <a href="{{ $unsubscribe }}" style="color:#6b7280;">Unsubscribe from promotional emails</a>
      </td></tr>
    </table>
  </td></tr>
</table>
</body>
</html>
