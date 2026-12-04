<?php
$pdo = require $_SERVER['DOCUMENT_ROOT'] . '/db.php';

$beds = $pdo
    ->query("SELECT * FROM beds ")
    ->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Все типы кроватей</title>
</head>
<body>
<a href="/admin/beds/create.php"><h3>Создать тип кровати</h3></a>
<a href="/admin/index.php"><h3>Назад</h3></a>
<table>
    <tr>
        <th>#</th>
        <th>Название</th>
    </tr>
    <?php foreach ($beds as $bed) : ?>
    <tr>
        <td><?=$bed["id"] ?></td>
        <td><?=$bed["title"] ?></td>
        <td><a href="/admin/beds/delete.php?id=<?=$bed["id"]?>">Удалить</a></td>
        <td><a href="/admin/beds/edit.php?id=<?=$bed["id"]?>">Редактировать</a></td>
    </tr>
    <?php endforeach; ?>
</table>
</body>
</html>
