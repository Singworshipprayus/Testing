<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Reset Password</title>
</head>
<body style="margin:0;padding:0;background:#f4f6f8;font-family:Arial,sans-serif;">
    <table width="100%" cellpadding="0" cellspacing="0">
        <tr>
            <td align="center" style="padding:40px 10px;">
                <table width="600" cellpadding="0" cellspacing="0" style="background:#ffffff;border-radius:8px;padding:32px;">
                    <tr>
                        <td>
                            <h2 style="margin:0 0 16px;color:#111;">
                                Reset your password
                            </h2>

                            <p style="color:#444;font-size:14px;line-height:1.6;">
                                Hello {{ $user->name ?? 'there' }},
                            </p>

                            <p style="color:#444;font-size:14px;line-height:1.6;">
                                We received a request to reset your password. Click the button below to proceed.
                            </p>

                            <p style="margin:30px 0;">
                                <a href="{{ $url }}"
                                   style="background:#b91c1c;color:#fff;text-decoration:none;padding:12px 20px;border-radius:6px;font-size:14px;">
                                    Reset Password
                                </a>
                            </p>

                            <p style="color:#666;font-size:12px;line-height:1.6;">
                                If you did not request a password reset, you can safely ignore this email.
                            </p>

                            <p style="color:#999;font-size:11px;margin-top:30px;">
                                © {{ date('Y') }} {{ config('app.name') }}
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
