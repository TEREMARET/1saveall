<?php
require 'config.php';

if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit;
}

$errors = [];
$old = ['login' => '', 'fio' => '', 'phone' => '', 'email' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = trim($_POST['login']);
    $password = $_POST['password'];
    $password_confirm = $_POST['password_confirm'];
    $fio = trim($_POST['fio']);
    $phone = trim($_POST['phone']);
    $email = trim($_POST['email']);
    
    $old = compact('login', 'fio', 'phone', 'email');
    
    // Валидация логина
    if (empty($login)) {
        $errors['login'] = 'Логин обязателен для заполнения';
    } elseif (!preg_match('/^[a-zA-Z0-9]{6,}$/', $login)) {
        $errors['login'] = 'Логин: только латиница и цифры, мин. 6 символов';
    } else {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE login = ?");
        $stmt->execute([$login]);
        if ($stmt->fetch()) {
            $errors['login'] = 'Пользователь с таким логином уже существует';
        }
    }
    
    // Валидация пароля
    if (empty($password)) {
        $errors['password'] = 'Пароль обязателен для заполнения';
    } elseif (strlen($password) < 8) {
        $errors['password'] = 'Пароль должен быть не менее 8 символов';
    } elseif ($password !== $password_confirm) {
        $errors['password'] = 'Пароли не совпадают';
    }
    
    // Валидация остальных полей
    if (empty($fio)) {
        $errors['fio'] = 'ФИО обязательно для заполнения';
    }
    
    if (empty($phone)) {
        $errors['phone'] = 'Телефон обязателен для заполнения';
    }
    
    if (empty($email)) {
        $errors['email'] = 'E-mail обязателен для заполнения';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Некорректный формат E-mail';
    }
    
    // Если ошибок нет - регистрируем
    if (empty($errors)) {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO users (login, password, fio, phone, email, role) VALUES (?, ?, ?, ?, ?, 'user')");
        $stmt->execute([$login, $hashedPassword, $fio, $phone, $email]);
        
        $_SESSION['success'] = 'Регистрация успешна! Теперь вы можете войти в систему.';
        header("Location: login.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=390, initial-scale=1.0">
    <title>Регистрация - Учусь.РФ</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px 0;
        }
        .mobile-wrapper {
            max-width: 390px;
            margin: 0 auto;
            background: #fff;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            padding: 30px;
        }
        .logo {
            text-align: center;
            margin-bottom: 25px;
        }
        .logo h2 {
            color: #667eea;
            font-size: 28px;
            font-weight: bold;
        }
        .form-control {
            border-radius: 10px;
            padding: 12px;
            border: 2px solid #e9ecef;
        }
        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }
        .btn-custom {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            color: white;
            padding: 12px;
            border-radius: 10px;
            font-weight: 500;
            width: 100%;
        }
        .btn-custom:hover {
            color: white;
            transform: translateY(-2px);
            transition: transform 0.2s;
        }
    </style>
</head>
<body>
    <div class="mobile-wrapper">
        <div class="logo">
            <h2><i class="bi bi-person-plus-fill"></i> Регистрация</h2>
        </div>
        
        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?= $_SESSION['success'] ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php unset($_SESSION['success']); ?>
        <?php endif; ?>
        
        <form method="POST" novalidate>
            <div class="mb-3">
                <label class="form-label">Логин *</label>
                <input type="text" name="login" class="form-control <?= isset($errors['login']) ? 'is-invalid' : '' ?>" 
                       value="<?= htmlspecialchars($old['login']) ?>" required>
                <div class="invalid-feedback"><?= $errors['login'] ?? '' ?></div>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Пароль *</label>
                <input type="password" name="password" class="form-control <?= isset($errors['password']) ? 'is-invalid' : '' ?>" required>
                <div class="invalid-feedback"><?= $errors['password'] ?? '' ?></div>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Подтверждение пароля *</label>
                <input type="password" name="password_confirm" class="form-control" required>
            </div>
            
            <div class="mb-3">
                <label class="form-label">ФИО *</label>
                <input type="text" name="fio" class="form-control <?= isset($errors['fio']) ? 'is-invalid' : '' ?>" 
                       value="<?= htmlspecialchars($old['fio']) ?>" required>
                <div class="invalid-feedback"><?= $errors['fio'] ?? '' ?></div>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Телефон *</label>
                <input type="tel" name="phone" class="form-control <?= isset($errors['phone']) ? 'is-invalid' : '' ?>" 
                       value="<?= htmlspecialchars($old['phone']) ?>" placeholder="+7 (999) 123-45-67" required>
                <div class="invalid-feedback"><?= $errors['phone'] ?? '' ?></div>
            </div>
            
            <div class="mb-3">
                <label class="form-label">E-mail *</label>
                <input type="email" name="email" class="form-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>" 
                       value="<?= htmlspecialchars($old['email']) ?>" required>
                <div class="invalid-feedback"><?= $errors['email'] ?? '' ?></div>
            </div>
            
            <button type="submit" class="btn btn-custom mt-3">Зарегистрироваться</button>
            
            <div class="text-center mt-3">
                <a href="login.php" class="text-decoration-none">Уже зарегистрированы? Войти</a>
            </div>
        </form>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>