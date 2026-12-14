<?php session_start(); ?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Авторизация</title>
    <link rel="stylesheet" href="css/regStyle.css">
</head>
<body>

   <?php if (isset($_SESSION['message'])): ?>
    <p class="message-error"><?= $_SESSION['message'] ?></p>
    <?php 
    unset($_SESSION['message']);
    endif; ?>

    <form class="regForm" action="php/auth.php" method="POST">
        <label for="login">Логин: или Email:</label>
        <input type="text" required name="login" id="login" placeholder="Введите логин или Email">
        <label for="password">Пароль:</label>
        <input type="password" class="password" required name="password" id="password" placeholder="Введите пароль">
        <input class="reg-btn" type="submit" id="submit" value="Войти">
        <p class="form-text">Еще не зарегистрированы? <a class="link-form" href="index.php">Регистрация</a></p>
    </form>
</body>
</html>