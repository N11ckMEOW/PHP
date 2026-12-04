<?php
$pdo = require $_SERVER['DOCUMENT_ROOT'] . '/db.php';

$services = $pdo
    ->query("SELECT * FROM services ")
    ->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Все услуги</title>
</head>
<body>
<a href="/admin/services/create.php"><h3>Создать услугу</h3></a>
<a href="/admin/index.php"><h3>Назад</h3></a>
<table>
    <tr>
        <th>#</th>
        <th>Название</th>
        <th>Описание</th>
    </tr>
    <?php foreach ($services as $service) : ?>
    <tr>
        <td><?=$service["id"] ?></td>
        <td><?=$service["title"] ?></td>
        <td><?=$service["description"] ?></td>
        <td><a href="/admin/services/delete.php?id=<?=$service["id"]?>">Удалить</a></td>
        <td><a href="/admin/services/edit.php?id=<?=$service["id"]?>">Редактировать</a></td>
    </tr>
    <?php endforeach; ?>
</table>
</body>
</html>
