<?php
$pdo = require $_SERVER['DOCUMENT_ROOT'].'/db.php';
$id = $_GET["id"];
$bed = $pdo
    ->query("SELECT * FROM beds WHERE id=$id")
    ->fetch(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Редактирование типа кровати</title>
</head>
<body>
<h2>Редактирование типа кровати</h2>
<form action="/admin/beds/update.php?id=<?=$bed["id"]?>" method="post">
    <input type="text" name="title" placeholder="Введите новое название" value="<?=$bed["title"]?>">
    <input type="submit">
</form>
</body>
</html>
