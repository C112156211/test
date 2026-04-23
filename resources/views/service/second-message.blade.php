<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Second Service Message</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 40px;
            background: #f7f7f7;
        }

        button {
            padding: 12px 20px;
            border: none;
            border-radius: 8px;
            background: #2563eb;
            color: white;
            font-size: 16px;
            cursor: pointer;
        }

        button:hover {
            background: #1d4ed8;
        }
    </style>
</head>
<body>
    <h1>第二個功能：按鈕跳出訊息</h1>
    <p>請點下面按鈕顯示從 Service 注入回來的訊息。</p>

    <button type="button" onclick="alert('{{ $message }}')">點我顯示訊息</button>
</body>
</html>