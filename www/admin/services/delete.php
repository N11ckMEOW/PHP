<?php
$pdo = require $_SERVER['DOCUMENT_ROOT'] . '/db.php';
$id = $_GET['id'];
$pdo ->query("DELETE FROM services WHERE id = '$id'");
header('Location: /admin/services/index.php');