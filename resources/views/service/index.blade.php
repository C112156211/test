<!DOCTYPE html>
<html lang="zh-Hant">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>功能入口頁</title>
    <style>
        :root {
            --bg: #f6f7fb;
            --card: #ffffff;
            --text: #172033;
            --muted: #60708f;
            --primary: #2563eb;
            --secondary: #0f766e;
            --shadow: 0 18px 40px rgba(23, 32, 51, 0.12);
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: radial-gradient(circle at top, #ffffff 0%, var(--bg) 56%, #eef2ff 100%);
            color: var(--text);
        }

        .wrap {
            min-height: 100vh;
            display: grid;
            place-items: center;
            padding: 24px;
        }

        .card {
            width: min(760px, 100%);
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(8px);
            border-radius: 28px;
            padding: 36px;
            box-shadow: var(--shadow);
            border: 1px solid rgba(148, 163, 184, 0.2);
            animation: floatIn 420ms ease-out;
        }

        h1 {
            margin: 0 0 12px;
            font-size: 42px;
            letter-spacing: -0.03em;
        }

        p {
            margin: 0 0 26px;
            color: var(--muted);
            line-height: 1.7;
        }

        .buttons {
            display: flex;
            flex-wrap: wrap;
            gap: 14px;
        }

        .button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 14px 20px;
            border-radius: 999px;
            font-size: 16px;
            font-weight: 700;
            border: 0;
            cursor: pointer;
            color: white;
            transition: transform 160ms ease, box-shadow 160ms ease, filter 160ms ease;
        }

        .button:hover {
            transform: translateY(-1px);
            filter: brightness(1.02);
        }

        .button:active {
            transform: translateY(1px) scale(0.99);
        }

        .primary {
            background: linear-gradient(135deg, var(--primary), #4f46e5);
            box-shadow: 0 14px 26px rgba(37, 99, 235, 0.24);
        }

        .secondary {
            background: linear-gradient(135deg, var(--secondary), #14b8a6);
            box-shadow: 0 14px 26px rgba(15, 118, 110, 0.2);
        }

        .message {
            margin-top: 18px;
            border-radius: 18px;
            padding: 18px 20px;
            background: #ffffff;
            border: 1px solid rgba(148, 163, 184, 0.22);
            color: var(--text);
            opacity: 0;
            transform: translateY(10px) scale(0.98);
            max-height: 0;
            overflow: hidden;
            transition: opacity 220ms ease, transform 220ms ease, max-height 280ms ease;
        }

        .message.show {
            opacity: 1;
            transform: translateY(0) scale(1);
            max-height: 180px;
            animation: pop 360ms ease;
        }

        .message-title {
            font-weight: 700;
            margin-bottom: 6px;
        }

        .message-text {
            margin: 0;
            color: var(--muted);
        }

        @keyframes floatIn {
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
            <h1>功能入口頁</h1>

            <div class="buttons">
                <button id="first-button" type="button" class="button primary">第一個功能</button>
                <button id="second-button" type="button" class="button secondary">第二個功能</button>
            </div>

            <div id="first-message" class="message" aria-live="polite">
                <p class="message-text">{{ $firstMessage }}</p>
            </div>

            <div id="second-message" class="message" aria-live="polite">
                <p class="message-text">{{ $secondMessage }}</p>
            </div>
        </div>
    </div>

    <script>
        const firstButton = document.getElementById('first-button');
        const secondButton = document.getElementById('second-button');
        const firstMessage = document.getElementById('first-message');
        const secondMessage = document.getElementById('second-message');

        function showMessage(element) {
            element.classList.remove('show');
            void element.offsetWidth;
            element.classList.add('show');
        }

        firstButton.addEventListener('click', () => {
            showMessage(firstMessage);
        });

        secondButton.addEventListener('click', () => {
            showMessage(secondMessage);
        });
    </script>
</body>
</html>