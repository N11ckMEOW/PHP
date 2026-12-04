<?php

$pdo = require $_SERVER['DOCUMENT_ROOT'] . '/db.php';
$room_id = $_POST['room_id'];
$check_in = $_POST['check_in'];
$check_out = $_POST['check_out'];
$rooms_count = $_POST['rooms_count'];
$guests_count = $_POST['guests_count'];

$pdo->query("INSERT INTO bookings (room_id, check_in, check_out, rooms_count, guests_count) VALUES ('$room_id', '$check_in', '$check_out', '$rooms_count', '$guests_count')");
header('Location: /admin/bookings/index.php');
