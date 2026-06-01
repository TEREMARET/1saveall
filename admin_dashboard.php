<?php
require 'config.php';
require 'auth_check.php';

if ($_SESSION['role'] !== 'admin') {
    die("Доступ запрещен!");
}

// 1. ОБРАБОТКА ИЗМЕНЕНИЯ СТАТУСА (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $app_id = $_POST['app_id'];
    $new_status = $_POST['new_status'];
    $allowed = ['Новая', 'Идет обучение', 'Обучение завершено'];
    
    if (in_array($new_status, $allowed)) {
        $stmt = $pdo->prepare("UPDATE applications SET status = ? WHERE id = ?");
        $stmt->execute([$new_status, $app_id]);
        $_SESSION['toast'] = "Статус заявки №{$app_id} изменен на '{$new_status}'";
    }
    header("Location: admin_dashboard.php?" . $_SERVER['QUERY_STRING']);
    exit;
}

// 2. ФИЛЬТРАЦИЯ И СОРТИРОВКА (GET)
$filter_status = $_GET['status'] ?? '';
$sort_by = $_GET['sort'] ?? 'id_desc';
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$limit = 5;
$offset = ($page - 1) * $limit;

// Формируем WHERE
$where = "";
$params = [];
if ($filter_status) {
    $where = "WHERE a.status = ?";
    $params[] = $filter_status;
}

// Формируем ORDER BY
$order = "ORDER BY a.id DESC";
if ($sort_by === 'fio_asc') $order = "ORDER BY u.fio ASC";
elseif ($sort_by === 'fio_desc') $order = "ORDER BY u.fio DESC";
elseif ($sort_by === 'date_asc') $order = "ORDER BY a.start_date ASC";

// Считаем общее количество для пагинации
$countStmt = $pdo->prepare("SELECT COUNT(*) FROM applications a JOIN users u ON a.user_id = u.id $where");
$countStmt->execute($params);
$total_records = $countStmt->fetchColumn();
$total_pages = ceil($total_records / $limit);

// Получаем данные
$stmt = $pdo->prepare("
    SELECT a.id, u.fio, u.phone, c.title, a.start_date, a.payment_method, a.status 
    FROM applications a
    JOIN users u ON a.user_id = u.id
    JOIN courses c ON a.course_id = c.id
    $where $order LIMIT $limit OFFSET $offset
");
$stmt->execute($params);
$applications = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=390, initial-scale=1.0">
    <title>Админ-панель - Учусь.РФ</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { background: #f0f2f5; min-height: 100vh; padding: 20px 0; }
        .mobile-wrapper { max-width: 390px; margin: 0 auto; background: #fff; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); padding: 20px; min-height: 844px; }
        
        /* Микроанимации (Модуль 3) */
        @keyframes slideIn { from { opacity: 0; transform: translateX(-20px); } to { opacity: 1; transform: translateX(0); } }
        .app-card { animation: slideIn 0.4s ease forwards; opacity: 0; border: none; border-radius: 15px; box-shadow: 0 4px 10px rgba(0,0,0,0.05); margin-bottom: 15px; transition: transform 0.2s, box-shadow 0.2s; }
        .app-card:hover { transform: translateY(-3px); box-shadow: 0 8px 20px rgba(0,0,0,0.1); }
        .app-card:nth-child(1) { animation-delay: 0.1s; }
        .app-card:nth-child(2) { animation-delay: 0.2s; }
        .app-card:nth-child(3) { animation-delay: 0.3s; }
        
        .btn-admin { background: linear-gradient(135deg, #ff416c 0%, #ff4b2b 100%); border: none; color: white; border-radius: 10px; padding: 8px 15px; font-size: 14px; transition: transform 0.2s; }
        .btn-admin:hover { transform: scale(1.05); color: white; }
        
        .toast-notification { position: fixed; top: 20px; left: 50%; transform: translateX(-50%); z-index: 1050; min-width: 300px; }
        .form-select-sm, .form-control-sm { border-radius: 8px; font-size: 13px; }
    </style>
</head>
<body>
    <!-- Всплывающее уведомление (Toast) -->
    <?php if (isset($_SESSION['toast'])): ?>
        <div class="toast-notification">
            <div class="alert alert-success alert-dismissible fade show shadow" role="alert">
                <i class="bi bi-check-circle-fill"></i> <?= $_SESSION['toast'] ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        </div>
        <?php unset($_SESSION['toast']); ?>
    <?php endif; ?>

    <div class="mobile-wrapper">
        <!-- Шапка -->
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="m-0 text-primary"><i class="bi bi-shield-lock-fill"></i> Админ</h4>
            <a href="logout.php" class="btn btn-outline-danger btn-sm">
                <i class="bi bi-box-arrow-right"></i> Выйти
            </a>
        </div>

        <!-- Фильтры и Сортировка -->
        <form method="GET" class="row g-2 mb-3 p-2 bg-light rounded">
            <div class="col-6">
                <select name="status" class="form-select form-select-sm">
                    <option value="">Все статусы</option>
                    <option value="Новая" <?= $filter_status=='Новая'?'selected':'' ?>>Новая</option>
                    <option value="Идет обучение" <?= $filter_status=='Идет обучение'?'selected':'' ?>>Идет обучение</option>
                    <option value="Обучение завершено" <?= $filter_status=='Обучение завершено'?'selected':'' ?>>Завершено</option>
                </select>
            </div>
            <div class="col-6">
                <select name="sort" class="form-select form-select-sm">
                    <option value="id_desc" <?= $sort_by=='id_desc'?'selected':'' ?>>Сначала новые</option>
                    <option value="fio_asc" <?= $sort_by=='fio_asc'?'selected':'' ?>>ФИО (А-Я)</option>
                    <option value="date_asc" <?= $sort_by=='date_asc'?'selected':'' ?>>По дате старта</option>
                </select>
            </div>
            <div class="col-12">
                <button type="submit" class="btn btn-primary btn-sm w-100"><i class="bi bi-funnel"></i> Применить</button>
            </div>
        </form>

        <!-- Список заявок -->
        <?php if (empty($applications)): ?>
            <div class="text-center text-muted py-5">
                <i class="bi bi-inbox" style="font-size: 50px;"></i>
                <p class="mt-2">Заявок по заданным фильтрам не найдено.</p>
            </div>
        <?php else: ?>
            <?php foreach ($applications as $app): ?>
                <div class="card app-card">
                    <div class="card-body p-3">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <h6 class="card-title mb-0 fw-bold"><?= htmlspecialchars($app['title']) ?></h6>
                            <?php if ($app['status'] == 'Новая'): ?>
                                <span class="badge bg-warning text-dark">Новая</span>
                            <?php elseif ($app['status'] == 'Идет обучение'): ?>
                                <span class="badge bg-primary">Обучение</span>
                            <?php else: ?>
                                <span class="badge bg-success">Завершено</span>
                            <?php endif; ?>
                        </div>
                        <p class="card-text small text-muted mb-1"><i class="bi bi-person"></i> <?= htmlspecialchars($app['fio']) ?></p>
                        <p class="card-text small text-muted mb-1"><i class="bi bi-telephone"></i> <?= htmlspecialchars($app['phone']) ?></p>
                        <p class="card-text small text-muted mb-2"><i class="bi bi-calendar"></i> <?= date('d.m.Y', strtotime($app['start_date'])) ?> • <?= htmlspecialchars($app['payment_method']) ?></p>
                        
                        <!-- Кнопка открытия Модального окна -->
                        <button class="btn btn-admin w-100" data-bs-toggle="modal" data-bs-target="#modal<?= $app['id'] ?>">
                            <i class="bi bi-pencil-square"></i> Изменить статус
                        </button>
                    </div>
                </div>

                <!-- Модальное окно подтверждения -->
                <div class="modal fade" id="modal<?= $app['id'] ?>" tabindex="-1">
                    <div class="modal-dialog modal-dialog-centered modal-sm">
                        <div class="modal-content" style="border-radius: 15px;">
                            <div class="modal-header border-0 pb-0">
                                <h5 class="modal-title w-100 text-center">Смена статуса</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body text-center">
                                <p class="small text-muted">Заявка №<?= $app['id'] ?> от <?= htmlspecialchars($app['fio']) ?></p>
                                <form method="POST">
                                    <input type="hidden" name="app_id" value="<?= $app['id'] ?>">
                                    <select name="new_status" class="form-select mb-3">
                                        <option value="Новая" <?= $app['status']=='Новая'?'selected':'' ?>>Новая</option>
                                        <option value="Идет обучение" <?= $app['status']=='Идет обучение'?'selected':'' ?>>Идет обучение</option>
                                        <option value="Обучение завершено" <?= $app['status']=='Обучение завершено'?'selected':'' ?>>Обучение завершено</option>
                                    </select>
                                    <button type="submit" name="update_status" class="btn btn-success w-100">
                                        <i class="bi bi-check-lg"></i> Подтвердить
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>

        <!-- Пагинация -->
        <?php if ($total_pages > 1): ?>
            <nav class="mt-3">
                <ul class="pagination pagination-sm justify-content-center">
                    <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                        <?php 
                            $query_params = $_GET;
                            $query_params['page'] = $i;
                            $query_string = http_build_query($query_params);
                        ?>
                        <li class="page-item <?= $i == $page ? 'active' : '' ?>">
                            <a class="page-link" href="?<?= $query_string ?>"><?= $i ?></a>
                        </li>
                    <?php endfor; ?>
                </ul>
            </nav>
        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Автоматическое скрытие Toast через 3 секунды
        setTimeout(() => {
            let toastEl = document.querySelector('.toast-notification .alert');
            if (toastEl) {
                toastEl.classList.remove('show');
                setTimeout(() => toastEl.remove(), 500);
            }
        }, 3000);
    </script>
</body>
</html>