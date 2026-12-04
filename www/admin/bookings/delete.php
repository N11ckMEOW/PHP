<?php
$pdo = require $_SERVER['DOCUMENT_ROOT'] . '/db.php';
$id = $_GET['id'];

$pdo->query("DELETE FROM bookings WHERE id = $id");
header('Location: /admin/bookings/index.php');
