<?php session_start(); ?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Регистрация</title>
    <link rel="stylesheet" href="css/regStyle.css">
    <script src="js/checkPass.js" defer></script>
</head>
<body>

    <?php if (isset($_SESSION['message'])): ?>
    <p class="message-error"><?= $_SESSION['message'] ?></p>
    <?php 
    unset($_SESSION['message']);
    endif; ?>

    <form class="regForm" action="php/reg.php" method="POST">
        <label for="login">Логин:</label>
        <input type="text" required name="login" id="login" placeholder="Введите логин">
        <label for="password">Пароль:</label>
        <input type="password" class="password" required name="password" id="password" placeholder="Введите пароль">
        <label for="repPassword">Повторите пароль:</label>
        <input type="password" class="password" required name="repPassword" id="repPassword" placeholder="Введите пароль">
        <p id="message"></p>
        <label for="email">Email:</label>
        <input type="email" required name="email" id="email" placeholder="Введите email">
        <label for="tel">Телефон:</label>
        <input type="tel" required name="tel" id="tel" placeholder="Введите телефон">
        <label for="fio">Фамилия Имя Отчество:</label>
        <input type="text" required name="fio" id="fio" placeholder="Введите ФИО">
        <div class="accept">
        <label for="accept">Согласен с правилами сайта</label>
        <input class="checkbox" type="checkbox" required name="accept" id="accept">
        </div>
        <input class="reg-btn" type="submit" id="submit" value="Зарегистрироваться">
        <p class="form-text">Есть аккаунт? <a class="link-form" href="authPage.php">Войти</a></p>
    </form>
</body>
</html>