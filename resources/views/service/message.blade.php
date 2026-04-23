<!DOCTYPE html>
<html lang="zh-Hant">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>第一個功能</title>
    <style>
        :root {
            --bg: #f8fafc;
            --card: #ffffff;
            --text: #1f2937;
            --muted: #64748b;
            --primary: #0f766e;
            --primary-dark: #115e59;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #ecfeff, #f8fafc 45%, #eef2ff);
            color: var(--text);
        }

        .wrap {
            max-width: 720px;
            margin: 0 auto;
            padding: 40px 20px;
        }

        .card {
            background: rgba(255, 255, 255, 0.92);
            border-radius: 24px;
            padding: 32px;
            box-shadow: 0 18px 40px rgba(15, 23, 42, 0.12);
            border: 1px solid rgba(148, 163, 184, 0.18);
            animation: rise 420ms ease-out;
        }

        h1 {
            margin: 0 0 10px;
            font-size: 38px;
        }

        p {
            color: var(--muted);
            line-height: 1.7;
        }

        .button {
            border: 0;
            border-radius: 999px;
            padding: 12px 18px;
            font-size: 16px;
            cursor: pointer;
            background: linear-gradient(135deg, var(--primary), #14b8a6);
            color: white;
            transition: transform 160ms ease, box-shadow 160ms ease;
            box-shadow: 0 14px 26px rgba(13, 148, 136, 0.18);
        }

        .button:hover {
            transform: translateY(-1px);
        }

        .button:active {
            transform: translateY(1px) scale(0.99);
        }

        .message {
            margin-top: 18px;
            border-radius: 18px;
            padding: 18px 20px;
            background: #ecfeff;
            border: 1px solid #99f6e4;
            color: #115e59;
            opacity: 0;
            transform: translateY(10px) scale(0.98);
            max-height: 0;
            overflow: hidden;
            transition: opacity 220ms ease, transform 220ms ease, max-height 280ms ease;
        }

        .message.show {
            opacity: 1;
            transform: translateY(0) scale(1);
            max-height: 160px;
            animation: pop 360ms ease;
        }

        .links {
            display: flex;
            gap: 14px;
            flex-wrap: wrap;
            margin-top: 24px;
        }

        .link {
            color: #2563eb;
            text-decoration: none;
        }

        .link:hover {
            text-decoration: underline;
        }

        @keyframes rise {
            from { opacity: 0; transform: translateY(12px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes pop {
            0% { transform: translateY(12px) scale(0.96); }
            70% { transform: translateY(-2px) scale(1.01); }
            100% { transform: translateY(0) scale(1); }
        }
    </style>
</head>
<body>
    <div class="wrap">
        <div class="card">
            <h1>第一個功能</h1>
            <p>這一頁是獨立的第一個畫面，按下按鈕後會在同一頁顯示訊息。</p>

            <button id="show-message" type="button" class="button">點我顯示第一個訊息</button>

            <div id="message-box" class="message" aria-live="polite">
                <strong>訊息：</strong> {{ $message }}
            </div>

            <div class="links">
                <a class="link" href="{{ url('/service/second-message') }}">前往第二個功能頁面</a>
                <a class="link" href="{{ url('/podcasts/456') }}">回到 Podcast 頁面</a>
            </div>
        </div>
    </div>

    <script>
        const button = document.getElementById('show-message');
        const messageBox = document.getElementById('message-box');

        button.addEventListener('click', () => {
            messageBox.classList.remove('show');
            void messageBox.offsetWidth;
            messageBox.classList.add('show');
        });
    </script>
</body>
</html>