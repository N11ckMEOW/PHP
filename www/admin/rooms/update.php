<?php
$pdo = require $_SERVER['DOCUMENT_ROOT'] . '/db.php';
$id = $_GET['id'];
$title = $_POST['title'];
$price = $_POST['price'];
$size = $_POST['size'];
$capacity = $_POST['capacity'];
$bed_id = $_POST['bed_id'];
$services = $_POST['services'] ?? [];
if (!empty($_FILES["image"]["name"])) {
    $path = time() . "_" . $_FILES["image"]["name"];
    move_uploaded_file($_FILES["image"]["tmp_name"], $_SERVER['DOCUMENT_ROOT'] . '/uploads/' . $path);
    $pdo->query("UPDATE rooms SET title = '$title', price = '$price', size = '$size', capacity = '$capacity', bed_id = '$bed_id', image = '$path' WHERE id = '$id'");
} else {
    $pdo->query("UPDATE rooms SET title = '$title', price = '$price', size = '$size', capacity = '$capacity', bed_id = '$bed_id' WHERE id = '$id'");
}
// Удаление старых вязей номеров(чтоб не блыо ошибок т.к связь многие ко многим)
$pdo->query("DELETE FROM room_services WHERE room_id = $id");
// Заново добавляем услуги выбранные при редактировании
foreach ($services as $service_id) {
    $pdo->query("INSERT INTO room_services (room_id, service_id) VALUES ('$id', '$service_id')");
}
header('Location: /admin/rooms/index.php');