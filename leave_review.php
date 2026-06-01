<?php
require 'config.php';
require 'auth_check.php';

if ($_SESSION['role'] === 'admin') {
    header("Location: admin_dashboard.php");
    exit;
}

$app_id = $_GET['app_id'] ?? 0;
$errors = [];
$success = false;

// Получаем данные о заявке
$stmt = $pdo->prepare("SELECT a.*, c.title FROM applications a JOIN courses c ON a.course_id = c.id WHERE a.id = ? AND a.user_id = ?");
$stmt->execute([$app_id, $_SESSION['user_id']]);
$app = $stmt->fetch();

// ПРОВЕРКА БИЗНЕС-ЛОГИКИ: Заявка должна существовать и НЕ быть в статусе "Новая"
if (!$app) {
    die('<div style="text-align:center; padding:50px; font-family:sans-serif;"><h2>❌ Заявка не найдена</h2><a href="dashboard.php">Вернуться в кабинет</a></div>');
}
if ($app['status'] === 'Новая') {
    die('<div style="text-align:center; padding:50px; font-family:sans-serif;"><h2>⏳ Нельзя оставить отзыв</h2><p>Администратор еще не рассмотрел заявку.</p><a href="dashboard.php">Вернуться в кабинет</a></div>');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $text = trim($_POST['review_text']);
    $rating = (int)($_POST['rating'] ?? 0);

    if (empty($text)) {
        $errors['text'] = 'Введите текст отзыва';
    }
    if ($rating < 1 || $rating > 5) {
        $errors['rating'] = 'Выберите оценку от 1 до 5';
    }

    if (empty($errors)) {
        // Проверяем, не оставлял ли уже отзыв на эту заявку
        $check = $pdo->prepare("SELECT id FROM reviews WHERE application_id = ? AND user_id = ?");
        $check->execute([$app_id, $_SESSION['user_id']]);
        
        if ($check->fetch()) {
            $errors['general'] = 'Вы уже оставили отзыв на эту заявку!';
        } else {
            $stmt = $pdo->prepare("INSERT INTO reviews (user_id, application_id, text, rating) VALUES (?, ?, ?, ?)");
            $stmt->execute([$_SESSION['user_id'], $app_id, $text, $rating]);
            $success = true;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=390, initial-scale=1.0">
    <title>Отзыв - Учусь.РФ</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; padding: 20px 0; }
        .mobile-wrapper { max-width: 390px; margin: 0 auto; background: #fff; border-radius: 20px; box-shadow: 0 20px 60px rgba(0,0,0,0.3); padding: 30px; animation: fadeIn 0.5s ease; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
        .header { text-align: center; margin-bottom: 25px; }
        .header h3 { color: #667eea; font-size: 24px; font-weight: bold; }
        .form-control, .form-select { border-radius: 10px; padding: 12px; border: 2px solid #e9ecef; transition: border-color 0.3s; }
        .form-control:focus, .form-select:focus { border-color: #667eea; box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25); }
        .btn-custom { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none; color: white; padding: 12px; border-radius: 10px; font-weight: 500; width: 100%; transition: transform 0.2s; }
        .btn-custom:hover { color: white; transform: translateY(-2px); }
        .rating-group { display: flex; gap: 10px; justify-content: center; margin: 15px 0; }
        .rating-group input[type="radio"] { display: none; }
        .rating-group label { font-size: 30px; color: #ddd; cursor: pointer; transition: color 0.2s, transform 0.2s; }
        .rating-group input[type="radio"]:checked ~ label, .rating-group label:hover, .rating-group label:hover ~ label { color: #ffc107; }
        .rating-group label:hover { transform: scale(1.2); }
    </style>
</head>
<body>
    <div class="mobile-wrapper">
        <div class="header">
            <h3><i class="bi bi-chat-left-quote"></i> Отзыв</h3>
            <p class="text-muted">Курс: <strong><?= htmlspecialchars($app['title']) ?></strong></p>
        </div>

        <?php if ($success): ?>
            <div class="alert alert-success text-center">
                <i class="bi bi-check-circle-fill" style="font-size: 40px;"></i>
                <h5 class="mt-2">Спасибо за ваш отзыв!</h5>
                <a href="dashboard.php" class="btn btn-custom mt-3">Вернуться в кабинет</a>
            </div>
        <?php else: ?>
            <?php if (isset($errors['general'])): ?>
                <div class="alert alert-warning"><?= $errors['general'] ?></div>
            <?php endif; ?>

            <form method="POST" novalidate>
                <div class="mb-3">
                    <label class="form-label">Ваша оценка *</label>
                    <div class="rating-group">
                        <input type="radio" name="rating" id="star5" value="5" required><label for="star5">★</label>
                        <input type="radio" name="rating" id="star4" value="4"><label for="star4">★</label>
                        <input type="radio" name="rating" id="star3" value="3"><label for="star3">★</label>
                        <input type="radio" name="rating" id="star2" value="2"><label for="star2">★</label>
                        <input type="radio" name="rating" id="star1" value="1"><label for="star1">★</label>
                    </div>
                    <div class="text-danger small"><?= $errors['rating'] ?? '' ?></div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Текст отзыва *</label>
                    <textarea name="review_text" class="form-control <?= isset($errors['text']) ? 'is-invalid' : '' ?>" rows="4" placeholder="Поделитесь впечатлениями..." required></textarea>
                    <div class="invalid-feedback"><?= $errors['text'] ?? '' ?></div>
                </div>

                <button type="submit" class="btn btn-custom">
                    <i class="bi bi-send-fill"></i> Отправить отзыв
                </button>
                <a href="dashboard.php" class="btn btn-outline-secondary w-100 mt-2" style="border-radius: 10px;">Отмена</a>
            </form>
        <?php endif; ?>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>