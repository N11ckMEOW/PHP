<?php
$pdo = require $_SERVER['DOCUMENT_ROOT'].'/db.php';
$id = $_GET["id"];
$title = $_POST["title"];
$description = $_POST["description"];

$pdo->query("UPDATE services SET title = '$title', description = '$description' WHERE id = '$id'");
header('Location: /admin/services/index.php');