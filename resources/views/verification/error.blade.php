<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Vérification de document - ShelbyCampus</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background: linear-gradient(135deg, #dc2626, #7C3AED);
            margin: 0;
            padding: 20px;
        }
        .card {
            background: white;
            border-radius: 20px;
            padding: 30px;
            max-width: 500px;
            width: 100%;
            text-align: center;
            box-shadow: 0 20px 40px rgba(0,0,0,0.2);
        }
        .error-icon {
            font-size: 64px;
            color: #dc2626;
            margin-bottom: 20px;
        }
        .title {
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 20px;
            color: #dc2626;
        }
        .message {
            margin: 20px 0;
            color: #666;
        }
        .footer {
            margin-top: 20px;
            font-size: 12px;
            color: #999;
        }
    </style>
</head>
<body>
    <div class="card">
        <div class="error-icon">❌</div>
        <div class="title">Document invalide</div>
        <div class="message">{{ $message }}</div>
        <div class="footer">Veuillez contacter le centre pour plus d'informations</div>
    </div>
</body>
</html>
