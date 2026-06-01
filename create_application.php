<?php
require 'config.php';
require 'auth_check.php';

// Проверка, что это не админ
if ($_SESSION['role'] === 'admin') {
    header("Location: admin_dashboard.php");
    exit;
}

// Получаем список курсов
$courses = $pdo->query("SELECT id, title FROM courses ORDER BY title")->fetchAll();

$errors = [];
$old = ['course_id' => '', 'start_date' => '', 'payment_method' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $course_id = $_POST['course_id'] ?? '';
    $start_date = $_POST['start_date'] ?? '';
    $payment_method = $_POST['payment_method'] ?? '';
    
    $old = compact('course_id', 'start_date', 'payment_method');
    
    // Валидация
    if (empty($course_id)) {
        $errors['course_id'] = 'Выберите курс';
    }
    
    if (empty($start_date)) {
        $errors['start_date'] = 'Укажите дату начала';
    } else {
        // Парсим дату формата ДД.ММ.ГГГГ
        $date = DateTime::createFromFormat('d.m.Y', $start_date);
        if (!$date || $date->format('d.m.Y') !== $start_date) {
            $errors['start_date'] = 'Неверный формат даты. Используйте ДД.ММ.ГГГГ';
        } else {
            $start_date_mysql = $date->format('Y-m-d');
        }
    }
    
    if (empty($payment_method)) {
        $errors['payment_method'] = 'Выберите способ оплаты';
    }
    
    // Если ошибок нет - создаем заявку
    if (empty($errors)) {
        $stmt = $pdo->prepare("INSERT INTO applications (user_id, course_id, start_date, payment_method, status) 
                               VALUES (?, ?, ?, ?, 'Новая')");
        $stmt->execute([$_SESSION['user_id'], $course_id, $start_date_mysql, $payment_method]);
        
        $_SESSION['success'] = 'Заявка успешно создана и отправлена на согласование!';
        header("Location: dashboard.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=390, initial-scale=1.0">
    <title>Новая заявка - Учусь.РФ</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.inputmask/5.0.8/jquery.inputmask.min.js"></script>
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
        .header {
            text-align: center;
            margin-bottom: 25px;
        }
        .header h3 {
            color: #667eea;
            font-size: 24px;
            font-weight: bold;
        }
        .form-control, .form-select {
            border-radius: 10px;
            padding: 12px;
            border: 2px solid #e9ecef;
        }
        .form-control:focus, .form-select:focus {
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
            transition: transform 0.2s;
        }
        .btn-custom:hover {
            color: white;
            transform: translateY(-2px);
        }
        .btn-back {
            border: 2px solid #6c757d;
            color: #6c757d;
            border-radius: 10px;
            padding: 10px;
            width: 100%;
            margin-top: 10px;
            transition: all 0.2s;
        }
        .btn-back:hover {
            background: #6c757d;
            color: white;
        }
    </style>
</head>
<body>
    <div class="mobile-wrapper">
        <div class="header">
            <h3><i class="bi bi-plus-circle"></i> Новая заявка</h3>
            <p class="text-muted">Заполните форму для записи на курс</p>
        </div>
        
        <form method="POST" novalidate>
            <div class="mb-3">
                <label class="form-label">Выберите курс *</label>
                <select name="course_id" class="form-select <?= isset($errors['course_id']) ? 'is-invalid' : '' ?>" required>
                    <option value="">-- Выберите курс --</option>
                    <?php foreach ($courses as $course): ?>
                        <option value="<?= $course['id'] ?>" <?= $old['course_id'] == $course['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($course['title']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <div class="invalid-feedback"><?= $errors['course_id'] ?? '' ?></div>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Дата начала обучения *</label>
                <input type="text" name="start_date" id="date-input" 
                       class="form-control <?= isset($errors['start_date']) ? 'is-invalid' : '' ?>" 
                       placeholder="дд.мм.гггг" value="<?= htmlspecialchars($old['start_date']) ?>" required>
                <div class="invalid-feedback"><?= $errors['start_date'] ?? '' ?></div>
                <small class="text-muted">Формат: ДД.ММ.ГГГГ (например, 15.01.2026)</small>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Способ оплаты *</label>
                <select name="payment_method" class="form-select <?= isset($errors['payment_method']) ? 'is-invalid' : '' ?>" required>
                    <option value="">-- Выберите способ оплаты --</option>
                    <option value="Банковская карта" <?= $old['payment_method'] == 'Банковская карта' ? 'selected' : '' ?>>Банковская карта</option>
                    <option value="Наличные" <?= $old['payment_method'] == 'Наличные' ? 'selected' : '' ?>>Наличные</option>
                    <option value="Счет от юр. лица" <?= $old['payment_method'] == 'Счет от юр. лица' ? 'selected' : '' ?>>Счет от юр. лица</option>
                    <option value="Электронный кошелек" <?= $old['payment_method'] == 'Электронный кошелек' ? 'selected' : '' ?>>Электронный кошелек</option>
                </select>
                <div class="invalid-feedback"><?= $errors['payment_method'] ?? '' ?></div>
            </div>
            
            <button type="submit" class="btn btn-custom">
                <i class="bi bi-send"></i> Отправить заявку
            </button>
            
            <a href="dashboard.php" class="btn btn-back">
                <i class="bi bi-arrow-left"></i> Назад в личный кабинет
            </a>
        </form>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Применяем маску к полю даты
        $(document).ready(function(){
            Inputmask("datetime", { 
                inputformat: "dd.mm.yyyy", 
                outputformat: "dd.mm.yyyy",
                placeholder: "дд.мм.гггг",
                clearIncomplete: true
            }).mask("#date-input");
        });
    </script>
</body>
</html>