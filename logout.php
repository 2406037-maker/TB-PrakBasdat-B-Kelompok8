<?php
session_start();
session_destroy();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logout | Logistik Pro</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: system-ui, 'Poppins', sans-serif;
        }
        body {
            min-height: 100vh;
            background: linear-gradient(145deg, #c2e9fb 0%, #a1c4fd 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
        }
        .logout-card {
            background: white;
            border-radius: 48px;
            padding: 48px 32px;
            text-align: center;
            max-width: 450px;
            width: 90%;
            box-shadow: 0 30px 50px rgba(0,0,0,0.2);
            animation: fadeIn 0.5s;
        }
        @keyframes fadeIn {
            from { opacity: 0; scale: 0.95; }
            to { opacity: 1; scale: 1; }
        }
        .icon {
            font-size: 72px;
            margin-bottom: 16px;
        }
        h2 {
            font-size: 32px;
            color: #1e293b;
            margin-bottom: 12px;
        }
        p {
            color: #475569;
            margin-bottom: 32px;
            font-size: 18px;
        }
        .btn-login {
            display: inline-block;
            background: linear-gradient(135deg, #3b82f6, #2563eb);
            color: white;
            text-decoration: none;
            padding: 12px 32px;
            border-radius: 40px;
            font-weight: 600;
            transition: 0.2s;
            box-shadow: 0 5px 10px rgba(0,0,0,0.1);
        }
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
        }
        .auto-redirect {
            margin-top: 24px;
            font-size: 13px;
            color: #6c757d;
        }
    </style>
    <meta http-equiv="refresh" content="3;url=login.php">
</head>
<body>
    <div class="logout-card">
        <div class="icon">👋</div>
        <h2>Anda telah logout</h2>
        <p>Sampai jumpa kembali!</p>
        <a href="login.php" class="btn-login">Login kembali</a>
        <div class="auto-redirect">Redirect otomatis dalam 3 detik...</div>
    </div>
</body>
</html>