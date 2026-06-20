<?php
session_start();
require_once 'koneksi.php';

// Jika sudah login, tampilkan dashboard sukses
if (isset($_SESSION['user_id'])) {
    showDashboard();
    exit();
}

$error = '';

// Proses login
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $error = 'Email dan password wajib diisi.';
    } else {
        $query = "SELECT id_user, nama, email, password, role FROM users WHERE email = ?";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, 's', $email);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        
        if ($user = mysqli_fetch_assoc($result)) {
            if (password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id_user'];
                $_SESSION['nama'] = $user['nama'];
                $_SESSION['email'] = $user['email'];
                $_SESSION['role'] = $user['role'];
                showDashboard();
                exit();
            } else {
                $error = 'Password salah.';
            }
        } else {
            $error = 'Email tidak terdaftar.';
        }
        mysqli_stmt_close($stmt);
    }
}

function showDashboard() {
    ?>
    <!DOCTYPE html>
    <html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Dashboard | Logistik</title>
        <style>
            * {
                margin: 0;
                padding: 0;
                box-sizing: border-box;
                font-family: 'Poppins', system-ui, -apple-system, sans-serif;
            }
            body {
                min-height: 100vh;
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                display: flex;
                align-items: center;
                justify-content: center;
                padding: 20px;
            }
            .dashboard-card {
                background: rgba(255,255,255,0.95);
                backdrop-filter: blur(10px);
                border-radius: 32px;
                padding: 40px;
                width: 100%;
                max-width: 500px;
                box-shadow: 0 25px 45px rgba(0,0,0,0.2);
                text-align: center;
                animation: fadeInUp 0.6s ease;
            }
            @keyframes fadeInUp {
                from {
                    opacity: 0;
                    transform: translateY(30px);
                }
                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }
            .avatar {
                width: 100px;
                height: 100px;
                background: linear-gradient(135deg, #667eea, #764ba2);
                border-radius: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
                margin: 0 auto 20px;
                font-size: 48px;
                color: white;
                box-shadow: 0 10px 20px rgba(0,0,0,0.2);
            }
            h1 {
                font-size: 28px;
                color: #333;
                margin-bottom: 8px;
            }
            .role-badge {
                display: inline-block;
                background: #e9ecef;
                padding: 6px 16px;
                border-radius: 40px;
                font-size: 14px;
                font-weight: 600;
                color: #4a5568;
                margin-bottom: 24px;
            }
            .info-item {
                background: #f8f9fa;
                border-radius: 16px;
                padding: 16px;
                margin: 16px 0;
                text-align: left;
            }
            .info-label {
                font-size: 12px;
                color: #6c757d;
                letter-spacing: 0.5px;
                margin-bottom: 4px;
            }
            .info-value {
                font-size: 18px;
                font-weight: 600;
                color: #2d3748;
                word-break: break-all;
            }
            .logout-btn {
                display: inline-block;
                background: #ef4444;
                color: white;
                text-decoration: none;
                padding: 12px 28px;
                border-radius: 40px;
                font-weight: 600;
                margin-top: 20px;
                transition: all 0.3s ease;
                box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            }
            .logout-btn:hover {
                background: #dc2626;
                transform: translateY(-2px);
                box-shadow: 0 8px 20px rgba(0,0,0,0.15);
            }
            footer {
                margin-top: 24px;
                font-size: 12px;
                color: #adb5bd;
            }
        </style>
    </head>
    <body>
        <div class="dashboard-card">
            <div class="avatar">
                <?= strtoupper(substr($_SESSION['nama'], 0, 1)) ?>
            </div>
            <h1>Selamat datang, <?= htmlspecialchars($_SESSION['nama']) ?>!</h1>
            <div class="role-badge"><?= htmlspecialchars($_SESSION['role']) ?></div>
            
            <div class="info-item">
                <div class="info-label">Email</div>
                <div class="info-value"><?= htmlspecialchars($_SESSION['email']) ?></div>
            </div>
            <div class="info-item">
                <div class="info-label">Status</div>
                <div class="info-value">✅ Aktif</div>
            </div>
            
            <a href="logout.php" class="logout-btn">🚪 Logout</a>
            <footer>Sistem Logistik &copy; 2026</footer>
        </div>
    </body>
    </html>
    <?php
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Sistem Logistik</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', system-ui, -apple-system, sans-serif;
        }
        body {
            min-height: 100vh;
            background: linear-gradient(120deg, #a1c4fd 0%, #c2e9fb 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .login-container {
            background: rgba(255,255,255,0.95);
            border-radius: 32px;
            padding: 40px 32px;
            width: 100%;
            max-width: 440px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
            backdrop-filter: blur(4px);
            animation: slideIn 0.5s ease;
        }
        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateX(-30px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }
        .logo {
            text-align: center;
            margin-bottom: 32px;
        }
        .logo h2 {
            font-size: 28px;
            color: #1e3c72;
            letter-spacing: -0.5px;
        }
        .logo p {
            color: #4a627a;
            font-size: 14px;
            margin-top: 6px;
        }
        .input-group {
            margin-bottom: 20px;
        }
        .input-group label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 8px;
        }
        .input-group input {
            width: 100%;
            padding: 14px 16px;
            border: 1px solid #e2e8f0;
            border-radius: 24px;
            font-size: 15px;
            transition: all 0.3s;
            background: #f8fafc;
        }
        .input-group input:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59,130,246,0.2);
            background: white;
        }
        button {
            width: 100%;
            background: linear-gradient(135deg, #3b82f6, #2563eb);
            color: white;
            border: none;
            padding: 14px;
            border-radius: 40px;
            font-weight: 700;
            font-size: 16px;
            cursor: pointer;
            transition: 0.2s;
            margin-top: 8px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        button:hover {
            transform: scale(1.02);
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
        }
        .error {
            background: #fee2e2;
            color: #b91c1c;
            padding: 12px 16px;
            border-radius: 28px;
            font-size: 13px;
            margin-bottom: 20px;
            text-align: center;
            border-left: 4px solid #ef4444;
        }
        .footer-note {
            text-align: center;
            margin-top: 24px;
            font-size: 12px;
            color: #5b6e8c;
        }
        @media (max-width: 480px) {
            .login-container {
                padding: 28px 20px;
            }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="logo">
            <h2>📦 Logistik Pro</h2>
            <p>Silakan masuk ke akun Anda</p>
        </div>

        <?php if ($error): ?>
            <div class="error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="input-group">
                <label>Email</label>
                <input type="email" name="email" placeholder="contoh@email.com" required autofocus>
            </div>
            <div class="input-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="********" required>
            </div>
            <button type="submit">Masuk →</button>
        </form>
        <div class="footer-note">
            Demo: admin@logistik.com / password
        </div>
    </div>
</body>
</html>