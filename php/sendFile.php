<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST'){
    http_response_code(405);
    exit();
}
session_start();

if (!isset($_SESSION['user']) || $_SESSION['user']['userRole'] !== 'user'){
    exit('Ты кто такой? Иди лесом!');
}

if (!isset($_FILES['document']) || $_FILES['document']['error'] !== UPLOAD_ERR_OK){
    $_SESSION['message'] = "Добавьте файл!";
    header("Location:../userPage.php?stat=error");
    exit();
}

$userId = $_SESSION['user']['userId'];

if (isset($_FILES['document']) && $_FILES['document']['error'] === UPLOAD_ERR_OK){
    $file = $_FILES['document'];
    $maxSize = 10 * 1024 * 1024;

    if ($file['size'] > $maxSize){
        $_SESSION['message'] = "Файл не должен превышать 10 МБ!";
        header("Location:../userPage.php?stat=error");
        exit();
    }

    $allowedExtensions = ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'jpg', 'png', 'txt'];
    $fileInfo = pathinfo($file['name']);
    $extension = strtolower($fileInfo['extension']);

    if (!in_array($extension, $allowedExtensions)){
        $_SESSION['message'] = "Неподходящий формат файла! Разрешены: " . implode(', ', $allowedExtensions);
        header("Location:../userPage.php?stat=error");
        exit();
    }

    $newFileName = uniqid('doc_', true) . '.' . $extension;

    $uploadDir = __DIR__ . '/../files/';
    $uploadFile = $uploadDir . $newFileName;

    if (move_uploaded_file($file['tmp_name'], $uploadFile)){

        require_once '../db/connection.php';
        
        $newFile = $conn -> prepare(
            "insert into files (user_id, original_name, stored_name, file_size)
            values (:userId, :original_name, :stored_name, :file_size)"
        );
        
        $newFile -> execute([
            ':userId' => $userId,
            ':original_name' => $file['name'],
            ':stored_name' => $newFileName,
            ':file_size' => $file['size']
        ]);

        $_SESSION['message'] = "Файл " . htmlspecialchars($file['name']) . " успешно загружен!";
        header("Location:../userPage.php?stat=ok");
        exit();
    }
}
?>