<?php
session_start();

// Очищаем переменную сессии с именем пользователя
if (isset($_SESSION['username'])) {
    unset($_SESSION['username']);
}

// Дополнительно можно уничтожить всю сессию, если нужно
// session_destroy();

// Перенаправляем обратно на index.php
header('Location: index.php');
exit();