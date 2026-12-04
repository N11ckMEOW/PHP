<?php
$pdo = require $_SERVER['DOCUMENT_ROOT'] . '/db.php';
$id = $_GET['id'];
$pdo->query("DELETE FROM beds WHERE id = '$id'");
header('Location: /admin/beds/index.php');
