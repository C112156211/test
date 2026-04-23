<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $podcast['title'] }}</title>
    <style>
        :root {
            --bg: #f6f7fb;
            --card: #ffffff;
            --text: #172033;
            --muted: #60708f;
            --primary: #2563eb;
            --primary-dark: #1d4ed8;
            --shadow: 0 18px 40px rgba(23, 32, 51, 0.12);
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: radial-gradient(circle at top, #ffffff 0%, var(--bg) 58%, #eef2ff 100%);
            color: var(--text);
        }

        .page {
            max-width: 760px;
            margin: 0 auto;
            padding: 40px 20px 56px;
        }

        .card {
            background: rgba(255, 255, 255, 0.88);
            backdrop-filter: blur(8px);
            border: 1px solid rgba(148, 163, 184, 0.2);
            border-radius: 24px;
            box-shadow: var(--shadow);
            padding: 32px;
            animation: floatIn 420ms ease-out;
        }

        h1 {
            margin-top: 0;
            margin-bottom: 12px;
            font-size: 44px;
            letter-spacing: -0.03em;
        }

        h2 {
            margin-top: 28px;
            margin-bottom: 14px;
            font-size: 28px;
        }

        p {
            line-height: 1.7;
            margin: 0 0 12px;
            color: var(--muted);
        }

        strong {
            color: var(--text);
        }

        ul {
            margin: 0;
            padding-left: 24px;
        }

        li {
            margin-bottom: 8px;
            font-size: 17px;
        }

        .actions {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 28px;
        }

        .button {
            border: 0;
            border-radius: 999px;
            padding: 12px 18px;
            font-size: 16px;
            cursor: pointer;
            transition: transform 160ms ease, box-shadow 160ms ease, background 160ms ease;
        }

        .button-primary {
            background: linear-gradient(135deg, var(--primary), #4f46e5);
            color: white;
            box-shadow: 0 14px 26px rgba(37, 99, 235, 0.24);
        }

        .button-primary:hover {
            background: linear-gradient(135deg, var(--primary-dark), #4338ca);
            transform: translateY(-1px);
        }

        .button-primary:active {
            transform: translateY(1px) scale(0.99);
        }

        .button-secondary {
            background: white;
            border: 1px solid #dbe3f0;
            color: var(--text);
        }

        .button-secondary:hover {
            transform: translateY(-1px);
        }

        .message-box {
            margin-top: 20px;
            border-radius: 20px;
            padding: 18px 20px;
            background: linear-gradient(135deg, #eff6ff, #eef2ff);
            border: 1px solid #bfdbfe;
            color: #1e3a8a;
            opacity: 0;
            transform: translateY(10px) scale(0.98);
            max-height: 0;
            overflow: hidden;
            transition: opacity 220ms ease, transform 220ms ease, max-height 280ms ease;
        }

        .message-box.show {
            opacity: 1;
            transform: translateY(0) scale(1);
            max-height: 160px;
            animation: pop 360ms ease;
        }

        .message-title {
            font-weight: 700;
            font-size: 18px;
            margin-bottom: 8px;
        }

        .message-text {
            margin: 0;
            color: #1d4ed8;
        }

        .pulse {
            animation: pulse 420ms ease;
        }

        .footer-link {
            display: inline-block;
            margin-top: 20px;
            color: var(--primary);
            text-decoration: none;
        }

        .footer-link:hover {
            text-decoration: underline;
        }

        @keyframes floatIn {
            from {
                opacity: 0;
                transform: translateY(12px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes pop {
            0% {
                transform: translateY(12px) scale(0.96);
            }

            70% {
                transform: translateY(-2px) scale(1.01);
            }

            100% {
                transform: translateY(0) scale(1);
            }
        }

        @keyframes pulse {
            0% {
                box-shadow: 0 0 0 0 rgba(37, 99, 235, 0.3);
            }

            100% {
                box-shadow: 0 0 0 22px rgba(37, 99, 235, 0);
            }
        }
    </style>
</head>
<body>
    <div class="page">
        <div class="card">
            <h1>{{ $podcast['title'] }}</h1>

            <p><strong>Author:</strong> {{ $podcast['author'] }}</p>
            <p><strong>Description:</strong> {{ $podcast['description'] }}</p>

            <h2>Episodes</h2>
            <ul>
                @foreach ($podcast['episodes'] as $episode)
                    <li>{{ $episode['title'] }} - {{ $episode['duration'] }}</li>
                @endforeach
            </ul>

            <div class="actions">
                <a class="button button-primary" href="{{ url('/service/message') }}" style="text-decoration:none; display:inline-flex; align-items:center;">
                    前往第一個功能頁
                </a>
                <a class="button button-secondary" href="{{ url('/service/second-message') }}" style="text-decoration:none; display:inline-flex; align-items:center;">
                    前往第二個功能頁
                </a>
                <a class="button button-secondary" href="{{ route('podcasts.show', ['id' => $podcast['id']]) }}" style="text-decoration:none; display:inline-flex; align-items:center;">
                    Reload Podcast
                </a>
            </div>

            <p style="margin-top: 18px; color: var(--muted);">
                這個頁面現在只當作入口，兩個功能已拆成不同畫面顯示。
            </p>
        </div>
    </div>
</body>
</html>