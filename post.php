<?php
session_start();

// Проверяем, отправлено ли имя пользователя
if (isset($_POST['username']) && !empty($_POST['username'])) {
    // Сохраняем имя пользователя в сессию
    $_SESSION['username'] = trim($_POST['username']);
}

// Перенаправляем обратно на index.php
header('Location: index.php');
exit();