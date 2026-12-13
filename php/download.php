<?php
session_start();

require_once '../db/connection.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id > 0){
    $files = $conn -> prepare("select * from files where id = ?");
    $files -> execute([$id]);
    $file = $files -> fetch();

    if ($file) {
        $filePath = __DIR__ . '/../files/' . $file['stored_name'];

        if (file_exists($filePath)){
            header('Content-Type: application/octet-stream');
            header('Content-Disposition: attachment; filename="' . basename($file['original_name']) . '"');
            header('Content-Length: ' . filesize($filePath));

            readfile($filePath);
            exit;
        } else {
            echo "Файл не найден на сервере!";
        }
    } else {
        echo "Файл не найден в базе!";
    }
}
?>