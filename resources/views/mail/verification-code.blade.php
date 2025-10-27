<!doctype html>
<html lang="en">

    <head>
        <meta charset="utf-8">
        <meta name="x-apple-disable-message-reformatting">
        <meta name="viewport" content="width=device-width,initial-scale=1">
        <title>{{ $appName }} verification</title>
        <style>
            body {
                margin: 0;
                padding: 0;
                background: #f3f6fb;
                color: #111827;
            }

            img {
                border: 0;
                outline: none;
                text-decoration: none;
            }

            table {
                border-collapse: collapse;
            }

            a {
                color: #0d6efd;
                text-decoration: none;
            }

            .container {
                width: 100%;
                padding: 24px;
            }

            .card {
                max-width: 1080px;
                width: 100%;
                margin: 0 auto;
                background: #ffffff;
                border-radius: 8px;
            }

            .inner {
                padding: 28px 28px 24px;
                font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, "Apple Color Emoji", "Segoe UI Emoji";
            }

            h1 {
                margin: 0 0 12px;
                font-size: 22px;
                line-height: 1.3;
            }

            p {
                margin: 0 0 12px;
                font-size: 14px;
                line-height: 1.6;
                color: #475569;
            }

            .code-wrap {
                margin: 18px 0 6px;
                text-align: center;
            }

            .code {
                display: inline-block;
                font-size: 34px;
                font-weight: 700;
                letter-spacing: 4px;
                color: #20242a;
                padding: 12px 18px;
                border-radius: 6px;
                background: #d2d2d2;
            }

            .btn-row {
                text-align: center;
                padding: 20px 0 4px;
            }

            .btn {
                display: inline-block;
                background: #0d6efd;
                color: #ffffff !important;
                padding: 12px 18px;
                border-radius: 6px;
                font-weight: 600;
                font-size: 14px;
            }

            .footer {
                text-align: center;
                color: #94a3b8;
                font-size: 12px;
                padding: 20px 0;
            }
        </style>
    </head>

    <body>
        <table role="presentation" width="100%" class="container">
            <tr>
                <td align="center">
                    <table role="presentation" class="card">
                        <tr>
                            <td class="inner">
                                <h1>Hi {{ $recipientName }},</h1>
                                <p>
                                    Use the {{ $type === 'registration' ? 'email confirmation' : 'login' }} code below:
                                </p>
                                <div class="code-wrap">
                                    <span class="code">{{ $code }}</span>
                                </div>
                                <p>This code expires in <strong>10 minutes</strong>.</p>
                                <div class="btn-row">
                                    <a href="{{ $appUrl }}" class="btn">Open {{ $appName }}</a>
                                </div>
                                <p style="margin-top:18px;">If you didn't request this, you can ignore this email.</p>
                            </td>
                        </tr>
                    </table>
                    <div class="footer">
                        &copy; {{ date('Y') }} {{ $appName }}. All rights reserved.
                    </div>
                </td>
            </tr>
        </table>
    </body>

</html>
