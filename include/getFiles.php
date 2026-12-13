<?php
if (!isset($_SESSION['user']) || $_SESSION['user']['userRole'] !== 'user'){
    echo '<p>Ты кто такой? Иди лесом!</p>';
    exit();
}
require_once 'db/connection.php';
$files = $conn -> prepare("select files.*, users.login as uploader_name from files left join users on files.user_id = users.id order by files.upload_date desc");
$files -> execute();
$files = $files -> fetchAll(PDO::FETCH_ASSOC);
?>