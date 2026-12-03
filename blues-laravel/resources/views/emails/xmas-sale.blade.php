<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="color-scheme" content="light">
<title>{{ $siteName }}</title>
</head>
<body style="margin:0;padding:0;background:#f3efe9;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Helvetica,Arial,sans-serif;color:#1f2937;">
<div style="display:none;max-height:0;overflow:hidden;opacity:0;">Your {{ $pct }}% Christmas discount is on every order until January 6.</div>
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f3efe9;">
  <tr><td align="center" style="padding:28px 12px;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:540px;background:#ffffff;border-radius:14px;overflow:hidden;box-shadow:0 2px 10px rgba(0,0,0,0.06);">

      <!-- Festive header -->
      <tr><td style="background:#14532d;background-image:linear-gradient(135deg,#14532d 0%,#166534 55%,#1f7a43 100%);padding:30px 28px 26px;text-align:center;">
        <div style="font-size:13px;letter-spacing:4px;color:#fcd34d;">&#10052; &#10022; &#10052; &#10022; &#10052;</div>
        <div style="margin-top:10px;font-size:22px;font-weight:700;color:#ffffff;letter-spacing:0.3px;">{{ $siteName }}</div>
        <div style="margin-top:4px;font-size:14px;color:#d1fae5;">Merry Christmas from all of us</div>
      </td></tr>
      <tr><td style="height:5px;background:#b91c1c;background-image:repeating-linear-gradient(90deg,#b91c1c 0 18px,#ffffff 18px 26px);font-size:0;line-height:0;">&nbsp;</td></tr>

      <!-- Offer badge -->
      <tr><td align="center" style="padding:30px 28px 6px;">
        <table role="presentation" cellpadding="0" cellspacing="0" style="border:2px dashed #b91c1c;border-radius:12px;">
          <tr><td align="center" style="padding:14px 30px;">
            <div style="font-size:40px;font-weight:800;color:#b91c1c;line-height:1;">{{ $pct }}% OFF</div>
            <div style="margin-top:6px;font-size:12px;letter-spacing:1.5px;text-transform:uppercase;color:#6b7280;">Every order &middot; until January 6</div>
          </td></tr>
        </table>
      </td></tr>

      <!-- Letter -->
      <tr><td style="padding:22px 32px 6px;font-size:15px;line-height:1.65;color:#374151;">
        <p style="margin:0 0 14px;">Hi {{ $name }},</p>
        <p style="margin:0 0 14px;">Thanks for being part of {{ $siteName }} this year. As our Christmas thank-you, every purchase on your account is {{ $pct }}% off until January 6.</p>
        <p style="margin:0 0 22px;">It's applied automatically at checkout, so there's no code to enter.</p>
      </td></tr>

      <!-- Button -->
      <tr><td align="center" style="padding:0 28px 28px;">
        <a href="{{ $shopUrl }}" style="display:inline-block;background:#b91c1c;color:#ffffff;text-decoration:none;font-weight:700;font-size:15px;padding:13px 34px;border-radius:8px;">Go to your dashboard</a>
      </td></tr>

      <tr><td style="padding:0 32px 26px;font-size:15px;line-height:1.6;color:#374151;">
        Warm wishes,<br><strong style="color:#14532d;">The {{ $siteName }} team</strong>
      </td></tr>

      <!-- Footer -->
      <tr><td style="background:#faf7f2;padding:18px 32px 22px;font-size:12px;line-height:1.6;color:#6b7280;border-top:1px solid #eee7dc;text-align:center;">
        You're receiving this because you have an account at {{ $siteName }} (topverifi.com).<br>Questions? Just reply to this email.<br>
        <a href="{{ $unsubscribe }}" style="color:#6b7280;text-decoration:underline;">Unsubscribe from promotional emails</a>
      </td></tr>

    </table>
  </td></tr>
</table>
</body>
</html>
