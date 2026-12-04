<?php
$pdo = require $_SERVER['DOCUMENT_ROOT'] . '/db.php';
$id = $_GET['id'];
$room_id = $_POST['room_id'];
$name = $_POST['name'];
$rating = $_POST['rating'];
$comment = $_POST['comment'];
$pdo->query("UPDATE reviews SET room_id = '$room_id', name = '$name', rating = '$rating', comment = '$comment' WHERE id = '$id'");
header('Location: /admin/reviews/index.php');