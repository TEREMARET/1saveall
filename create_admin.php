<?php
require 'config.php';

$hash = password_hash('Demo20', PASSWORD_DEFAULT);

try {
    $stmt = $pdo->prepare("INSERT INTO users (login, password, fio, phone, email, role) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute(['Admin26', $hash, 'Администратор Системы', '---', 'admin@uchus.rf', 'admin']);
    echo "<h2>✅ Администратор успешно создан!</h2>";
    echo "<p>Логин: <strong>Admin26</strong></p>";
    echo "<p>Пароль: <strong>Demo20</strong></p>";
    echo "<p style='color:red;'><strong>⚠️ УДАЛИТЕ ЭТОТ ФАЙЛ (create_admin.php) СЕЙЧАС ЖЕ!</strong></p>";
} catch (PDOException $e) {
    echo "Администратор уже существует или произошла ошибка: " . $e->getMessage();
}
?>