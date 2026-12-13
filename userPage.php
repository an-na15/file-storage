<?php session_start(); ?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Хранилище файлов</title>
</head>
<body>
    <?php if (!isset($_SESSION['user']) || $_SESSION['user']['userRole'] !== 'user'): ?>
        <p class="message-error">Доступ только для авторизованных пользователей!</p>
        <a class="button" href="authPage.php">ВОЙТИ</a>
        </body>
        </html>
    <?php 
        exit();
        endif;
        if (isset($_SESSION['message'])): ?>
    <p class="message-error-in-page"><?= $_SESSION['message'] ?></p>
    <?php 
    unset($_SESSION['message']);
    endif; ?>

    <div class="block">
    <form action="php/sendFile.php" method="POST" enctype="multipart/form-data">
        <label for="document">Выберите файл:</label>
        <input class="mes" type="file" id="document" name="document" required>
        <input class="mes" type="submit" id="submit" value="Загрузить">
    </form>
    
    <?php include 'include/getFiles.php'; 
    foreach ($files as $file):?>
        <div class="message">
            <p>Название: <?= $file['original_name'] ?></p>
            <p>Дата: <?= $file['upload_date'] ?></p>
            <p>Загрузил: <?= $file['uploader_name'] ?></p>
            <p><a href="php/download.php?id=<?= $file['id'] ?>">Скачать файл</a></p>
    </div>
    <?php endforeach ?>
    
    <a href="php/logOut.php">Выйти из аккаунта</a>
    </div>
</body>
</html>