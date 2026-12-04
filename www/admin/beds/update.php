<?php
$pdo = require $_SERVER['DOCUMENT_ROOT'].'/db.php';
$id = $_GET["id"];
$title = $_POST["title"];

$pdo->query("UPDATE beds SET title = '$title' WHERE id = '$id'");
header('Location: /admin/beds/index.php');