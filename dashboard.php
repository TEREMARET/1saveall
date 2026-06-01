<?php
require 'config.php';
require 'auth_check.php';

// Проверка, что это не админ
if ($_SESSION['role'] === 'admin') {
    header("Location: admin_dashboard.php");
    exit;
}

// Получаем заявки пользователя
$stmt = $pdo->prepare("
    SELECT a.id, c.title, c.category, a.start_date, a.payment_method, a.status, a.created_at
    FROM applications a
    JOIN courses c ON a.course_id = c.id
    WHERE a.user_id = ?
    ORDER BY a.id DESC
");
$stmt->execute([$_SESSION['user_id']]);
$applications = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=390, initial-scale=1.0">
    <title>Личный кабинет - Учусь.РФ</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body {
            background: #f8f9fa;
            min-height: 100vh;
            padding: 20px 0;
        }
        .mobile-wrapper {
            max-width: 390px;
            margin: 0 auto;
            background: #fff;
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.1);
            padding: 30px 20px;
            min-height: 844px;
        }
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            border-radius: 15px;
            margin-bottom: 20px;
        }
        .header h4 {
            margin: 0;
            font-size: 20px;
        }
        .header p {
            margin: 5px 0 0 0;
            font-size: 14px;
            opacity: 0.9;
        }
        .carousel {
            border-radius: 15px;
            overflow: hidden;
            margin-bottom: 20px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        .carousel-item {
            height: 200px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 24px;
            font-weight: bold;
        }
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            margin-bottom: 15px;
            transition: transform 0.2s;
        }
        .card:hover {
            transform: translateY(-3px);
        }
        .card-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 15px 15px 0 0 !important;
            padding: 15px;
            font-weight: 500;
        }
        .badge-status {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
        }
        .btn-custom {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            color: white;
            border-radius: 10px;
            padding: 10px 20px;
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
            border-radius: 10px;
            padding: 8px 15px;
            font-weight: 500;
            transition: all 0.2s;
        }
        .btn-outline-custom:hover {
            background: #667eea;
            color: white;
        }
        .empty-state {
            text-align: center;
            padding: 40px 20px;
            color: #6c757d;
        }
        .empty-state i {
            font-size: 60px;
            margin-bottom: 15px;
            opacity: 0.3;
        }
    </style>
</head>
<body>
    <div class="mobile-wrapper">
        <!-- Шапка -->
        <div class="header d-flex justify-content-between align-items-center">
            <div>
                <h4><i class="bi bi-person-circle"></i> Личный кабинет</h4>
                <p><?= htmlspecialchars($_SESSION['user_fio']) ?></p>
            </div>
            <a href="logout.php" class="btn btn-light btn-sm">
                <i class="bi bi-box-arrow-right"></i> Выйти
            </a>
        </div>
        
        <!-- Слайдер -->
        <div id="promoSlider" class="carousel slide" data-bs-ride="carousel" data-bs-interval="3000">
            <div class="carousel-indicators">
                <button type="button" data-bs-target="#promoSlider" data-bs-slide-to="0" class="active"></button>
                <button type="button" data-bs-target="#promoSlider" data-bs-slide-to="1"></button>
                <button type="button" data-bs-target="#promoSlider" data-bs-slide-to="2"></button>
                <button type="button" data-bs-target="#promoSlider" data-bs-slide-to="3"></button>
            </div>
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <i class="bi bi-mortarboard-fill" style="font-size: 80px;"></i>
                </div>
                <div class="carousel-item">
                    <i class="bi bi-book-half" style="font-size: 80px;"></i>
                </div>
                <div class="carousel-item">
                    <i class="bi bi-award-fill" style="font-size: 80px;"></i>
                </div>
                <div class="carousel-item">
                    <i class="bi bi-graph-up-arrow" style="font-size: 80px;"></i>
                </div>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#promoSlider" data-bs-slide="prev">
                <span class="carousel-control-prev-icon"></span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#promoSlider" data-bs-slide="next">
                <span class="carousel-control-next-icon"></span>
            </button>
        </div>
        
        <!-- Кнопка создания заявки -->
        <a href="create_application.php" class="btn btn-custom w-100 mb-3">
            <i class="bi bi-plus-circle"></i> Подать новую заявку
        </a>
        
        <!-- Список заявок -->
        <h5 class="mb-3"><i class="bi bi-list-ul"></i> Мои заявки</h5>
        
        <?php if (empty($applications)): ?>
            <div class="empty-state">
                <i class="bi bi-inbox"></i>
                <p>У вас пока нет заявок.<br>Подайте первую заявку на курс!</p>
            </div>
        <?php else: ?>
            <?php foreach ($applications as $app): ?>
                <div class="card">
                    <div class="card-header">
                        <i class="bi bi-book"></i> <?= htmlspecialchars($app['title']) ?>
                    </div>
                    <div class="card-body">
                        <div class="mb-2">
                            <strong><i class="bi bi-tag"></i> Категория:</strong><br>
                            <?= htmlspecialchars($app['category']) ?>
                        </div>
                        <div class="mb-2">
                            <strong><i class="bi bi-calendar"></i> Дата начала:</strong><br>
                            <?= date('d.m.Y', strtotime($app['start_date'])) ?>
                        </div>
                        <div class="mb-2">
                            <strong><i class="bi bi-credit-card"></i> Оплата:</strong><br>
                            <?= htmlspecialchars($app['payment_method']) ?>
                        </div>
                        <div class="mb-3">
                            <strong><i class="bi bi-info-circle"></i> Статус:</strong><br>
                            <?php if ($app['status'] == 'Новая'): ?>
                                <span class="badge bg-warning text-dark badge-status">Новая</span>
                            <?php elseif ($app['status'] == 'Идет обучение'): ?>
                                <span class="badge bg-primary badge-status">Идет обучение</span>
                            <?php else: ?>
                                <span class="badge bg-success badge-status">Обучение завершено</span>
                            <?php endif; ?>
                        </div>
                        
                        <?php if ($app['status'] !== 'Новая'): ?>
                            <a href="leave_review.php?app_id=<?= $app['id'] ?>" class="btn btn-outline-custom w-100">
                                <i class="bi bi-chat-left-text"></i> Оставить отзыв
                            </a>
                        <?php else: ?>
                            <button class="btn btn-secondary w-100" disabled title="Отзыв доступен после изменения статуса заявки администратором">
                                <i class="bi bi-lock"></i> Оставить отзыв (недоступно)
                            </button>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>