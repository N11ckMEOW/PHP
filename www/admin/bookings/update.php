<?php
$pdo = require $_SERVER['DOCUMENT_ROOT'] . '/db.php';
$id = $_GET['id'];
$room_id = $_POST['room_id'];
$check_in = $_POST['check_in'];
$check_out = $_POST['check_out'];
$rooms_count = $_POST['rooms_count'];
$guests_count = $_POST['guests_count'];

$pdo->query("UPDATE bookings SET room_id = '$room_id', check_in = '$check_in', check_out = '$check_out', rooms_count = '$rooms_count', guests_count = '$guests_count' WHERE id = $id");
header('Location: /admin/bookings/index.php');
