<?php session_start(); ?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Хранилище файлов</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/remixicon@4.9.0/fonts/remixicon.css">
    <link rel="stylesheet" href="css/userPageStyle.css">
    <script src="js/showForm.js" defer></script>
    <script src="js/search.js" defer></script>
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

    <input class="search" type="text" id="search" placeholder="Введите название файла">

    <div class="general-container">
        <div class="add-file-container">
            <button id="add-btn">Добавить файл</button>
            <form class="add-file" action="php/sendFile.php" method="POST" enctype="multipart/form-data">
                <i id="close-btn" class="ri-close-line"></i>
                <label for="document">Выберите файл:</label>
                <input class="file" type="file" id="document" name="document" required>
                <input class="download-btn" type="submit" id="submit" value="Загрузить">
            </form>
        </div>
        
        <div class="files-container">
            <?php include 'include/getFiles.php'; 
            foreach ($files as $file):?>
                <div class="files">
                    <p class="file-name">Название: <?= $file['original_name'] ?></p>
                    <p>Дата: <?= $file['upload_date'] ?></p>
                    <p>Загрузил: <?= $file['uploader_name'] ?></p>
                    <p><a href="php/download.php?id=<?= $file['id'] ?>">Скачать файл</a></p>
                </div>
            <?php endforeach ?>
        </div>
    </div>
    <a class="logOut-link" href="php/logOut.php">Выйти из аккаунта</a>

</body>
</html>