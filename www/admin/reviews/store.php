<?php
$pdo = require $_SERVER['DOCUMENT_ROOT'] . '/db.php';
$room_id = $_POST['room_id'];
$name = $_POST['name'];
$rating = $_POST['rating'];
$comment = $_POST['comment'];
$pdo->query("INSERT INTO reviews (room_id, name, rating, comment) VALUES ('$room_id', '$name', '$rating', '$comment')");
header('Location: /admin/reviews/index.php');

