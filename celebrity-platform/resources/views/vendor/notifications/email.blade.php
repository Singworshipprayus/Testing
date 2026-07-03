<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $subject ?? config('app.name') }}</title>
</head>
<body style="margin:0;padding:0;background:#f5f7fb;font-family:Arial,Helvetica,sans-serif;">
<table width="100%" cellpadding="0" cellspacing="0" style="background:#f5f7fb;padding:30px 0;">
    <tr>
        <td align="center">
            <table width="600" cellpadding="0" cellspacing="0" style="background:#ffffff;border-radius:8px;overflow:hidden;">
                
                {{-- Header --}}
                <tr>
                    <td style="background:#0f172a;padding:20px 30px;color:#ffffff;">
                        <strong style="font-size:16px;">
                            {{ config('app.name') }}
                        </strong>
                    </td>
                </tr>

                {{-- Body --}}
                <tr>
                    <td style="padding:30px;color:#0f172a;font-size:14px;line-height:1.6;">
                        @foreach ($introLines as $line)
                            <p style="margin:0 0 15px 0;">{{ $line }}</p>
                        @endforeach

                        @isset($actionText)
                            <p style="text-align:center;margin:30px 0;">
                                <a href="{{ $actionUrl }}"
                                   style="
                                   display:inline-block;
                                   padding:12px 22px;
                                   background:#2563eb;
                                   color:#ffffff;
                                   text-decoration:none;
                                   border-radius:6px;
                                   font-weight:600;">
                                    {{ $actionText }}
                                </a>
                            </p>
                        @endisset

                        @foreach ($outroLines as $line)
                            <p style="margin:15px 0 0 0;">{{ $line }}</p>
                        @endforeach
                    </td>
                </tr>

                {{-- Footer --}}
                <tr>
                    <td style="background:#f1f5f9;padding:20px 30px;font-size:12px;color:#475569;text-align:center;">
                        © {{ date('Y') }} {{ config('app.name') }}. All rights reserved.
                    </td>
                </tr>

            </table>
        </td>
    </tr>
</table>
</body>
</html>
