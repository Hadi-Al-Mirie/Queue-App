<!doctype html>
<html lang="en">

    <head>
        <meta charset="utf-8">
        <meta name="x-apple-disable-message-reformatting">
        <meta name="viewport" content="width=device-width,initial-scale=1">
        <title>{{ $appName }} — New post</title>
        <style>
            body {
                margin: 0;
                padding: 0;
                background: #f3f6fb;
                color: #111827;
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
                max-width: 640px;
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
                margin: 0 0 10px;
                font-size: 20px;
                line-height: 1.3;
            }

            p {
                margin: 0 0 12px;
                font-size: 14px;
                line-height: 1.6;
                color: #475569;
            }

            .btn-row {
                text-align: center;
                padding: 18px 0 4px;
            }

            .btn {
                display: inline-block;
                background: #0d6efd;
                color: #fff !important;
                padding: 12px 18px;
                border-radius: 6px;
                font-weight: 600;
                font-size: 14px;
            }

            .footer {
                text-align: center;
                color: #94a3b8;
                font-size: 12px;
                padding: 16px 0;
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
                                <h1>New post from {{ $authorName }}</h1>
                                <p><strong>{{ $postTitle }}</strong></p>
                                <p>{{ $postSummary }}</p>
                                <div class="btn-row">
                                    <a href="{{ $postUrl }}" class="btn">Read post</a>
                                </div>
                                <p style="margin-top:12px;">You’re receiving this because you have an account on
                                    {{ $appName }}.</p>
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
