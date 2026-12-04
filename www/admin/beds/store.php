<?php
$pdo = require $_SERVER['DOCUMENT_ROOT'] . '/db.php';
$title = $_POST['title'];

$pdo->query("INSERT INTO beds (title) VALUES ('$title')");
header('Location: /admin/beds/index.php');