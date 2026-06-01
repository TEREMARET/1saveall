<?php
require 'config.php';

if (isset($_SESSION['user_id'])) {
    if ($_SESSION['role'] === 'admin') {
        header("Location: admin_dashboard.php");
    } else {
        header("Location: dashboard.php");
    }
    exit;
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=390, initial-scale=1.0">
    <title>Учусь.РФ - Портал онлайн курсов</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .mobile-wrapper {
            max-width: 390px;
            width: 100%;
            margin: 0 auto;
            background: #fff;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            padding: 40px 30px;
        }
        .logo {
            text-align: center;
            margin-bottom: 30px;
        }
        .logo h1 {
            color: #667eea;
            font-size: 32px;
            font-weight: bold;
        }
        .logo p {
            color: #6c757d;
            font-size: 14px;
        }
        .btn-custom {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            color: white;
            padding: 12px;
            border-radius: 10px;
            font-weight: 500;
            transition: transform 0.2s;
        }
        .btn-custom:hover {
            transform: translateY(-2px);
            color: white;
        }
        .btn-outline-custom {
            border: 2px solid #667eea;
            color: #667eea;
            padding: 10px;
            border-radius: 10px;
            font-weight: 500;
            transition: all 0.2s;
        }
        .btn-outline-custom:hover {
            background: #667eea;
            color: white;
        }
    </style>
</head>
<body>
    <div class="mobile-wrapper">
        <div class="logo">
            <h1><i class="bi bi-mortarboard-fill"></i> Учусь.РФ</h1>
            <p>Портал онлайн курсов повышения квалификации</p>
        </div>
        
        <div class="d-grid gap-3">
            <a href="login.php" class="btn btn-custom btn-lg">
                <i class="bi bi-box-arrow-in-right"></i> Войти в систему
            </a>
            <a href="register.php" class="btn btn-outline-custom btn-lg">
                <i class="bi bi-person-plus"></i> Регистрация
            </a>
        </div>
        
        <div class="mt-4 text-center text-muted small">
            <p>Онлайн курсы:<br>Повышение квалификации • Переподготовка • Охрана труда</p>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>