<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Password reset code</title>
</head>
<body style="margin:0;padding:24px;background:#020617;font-family:Arial,Helvetica,sans-serif;color:#e2e8f0;">
    <div style="max-width:520px;margin:0 auto;border:1px solid #1e293b;border-radius:14px;background:#0f172a;padding:28px;">
        <h1 style="margin:0 0 12px;font-size:20px;color:#f8fafc;">Hello {{ $userName }},</h1>
        <p style="margin:0 0 18px;line-height:1.6;color:#94a3b8;">
            Use the verification code below to reset your shaqo-yar password. This code expires in 30 minutes.
        </p>
        <p style="margin:0 0 18px;font-size:34px;font-weight:bold;letter-spacing:10px;color:#34d399;text-align:center;">
            {{ $code }}
        </p>
        <p style="margin:0;line-height:1.6;color:#64748b;font-size:13px;">
            If you did not request a password reset, you can safely ignore this email.
        </p>
    </div>
</body>
</html>
