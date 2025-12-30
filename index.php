<?php
session_start();
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Мое приложение</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 600px;
            margin: 50px auto;
            padding: 20px;
            background-color: #f4f4f4;
        }
        .container {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        form {
            margin: 20px 0;
        }
        input[type="text"] {
            padding: 10px;
            width: 70%;
            margin-right: 10px;
        }
        button {
            padding: 10px 20px;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        button:hover {
            background-color: #45a049;
        }
        .welcome {
            color: #2c3e50;
            margin: 20px 0;
        }
        .info {
            background-color: #e8f4fc;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="info">
            <h2>Информация об авторе</h2>
            <p><strong>ФИО:</strong> Иванов Иван Иванович</p>
            <p><strong>Студент/Специализация:</strong> Веб-разработчик</p>
            <p><strong>Контактная информация:</strong> example@email.com</p>
            <p><strong>GitHub:</strong> <a href="https://github.com/yourusername" target="_blank">github.com/yourusername</a></p>
        </div>

        <?php if (isset($_SESSION['username']) && !empty($_SESSION['username'])): ?>
            <div class="welcome">
                <h2>Добро пожаловать, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h2>
                <p>Рады видеть вас снова на нашем сайте.</p>
                <a href="exit.php">Выйти из системы</a>
            </div>
        <?php else: ?>
            <h3>Введите ваше имя</h3>
            <form action="post.php" method="POST">
                <input type="text" name="username" placeholder="Введите ваше имя" required>
                <button type="submit">Отправить</button>
            </form>
            <p>После отправки формы вы будете перенаправлены обратно на эту страницу.</p>
        <?php endif; ?>
    </div>
</body>
</html>