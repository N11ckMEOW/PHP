<?php
$pdo = require $_SERVER['DOCUMENT_ROOT'] . '/db.php';
$title = $_POST['title'];
$price = $_POST['price'];
$size = $_POST['size'];
$capacity = $_POST['capacity'];
$bed_id = $_POST['bed_id'];
$services = $_POST['services'] ?? [];
$image = time() . '_' . $_FILES['image']['name'];

move_uploaded_file($_FILES['image']['tmp_name'], $_SERVER['DOCUMENT_ROOT'] . '/uploads/' . $image);

$pdo->query("INSERT INTO rooms (title, price, image, size, capacity, bed_id) VALUES ('$title', '$price', '$image', '$size', '$capacity', '$bed_id')");
$id = $pdo->lastInsertId();
foreach ($services as $service_id) {
    $pdo->query("INSERT INTO room_services (room_id, service_id) VALUES ('$id', '$service_id')");
}
header('Location: /admin/rooms/index.php');

