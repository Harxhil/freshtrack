<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Email Verification | FreshTrack</title>
</head>
<body style="margin:0;padding:0;background:#f4f4f4;font-family:Arial,sans-serif;">

    <div style="max-width:420px;margin:40px auto;background:#ffffff;
                padding:24px;border-radius:10px;text-align:center;">

        <h2 style="margin-top:0;color:#333;">Verify Your Email</h2>

        <p style="color:#555;">
            Use the verification code below to activate your FreshTrack account.
        </p>

        <div style="
            font-size:32px;
            font-weight:bold;
            letter-spacing:6px;
            margin:20px 0;
            color:#5f7f6b;
        ">
            {{ $code }}
        </div>

        <p style="font-size:13px;color:#777;">
            If you did not create this account, you can safely ignore this email.
        </p>

        <p style="font-size:12px;color:#aaa;margin-top:20px;">
            © {{ date('Y') }} FreshTrack
        </p>
    </div>

</body>
</html>
