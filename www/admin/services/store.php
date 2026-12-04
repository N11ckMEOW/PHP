<?php
$pdo = require $_SERVER['DOCUMENT_ROOT'] . '/db.php';
$title = $_POST['title'];
$description = $_POST['description'];

$pdo->query("INSERT INTO services (title, description) VALUES ('$title', '$description')");
header('Location: /admin/services/index.php');