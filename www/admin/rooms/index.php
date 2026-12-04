<?php
$pdo = require $_SERVER['DOCUMENT_ROOT'] . '/db.php';

$rooms = $pdo
    ->query("SELECT rooms.*, beds.title AS bed_name, GROUP_CONCAT(services.title ORDER BY services.title SEPARATOR ', ') AS services_name
FROM rooms
JOIN beds ON rooms.bed_id = beds.id
LEFT JOIN room_services ON rooms.id = room_services.room_id
LEFT JOIN services ON room_services.service_id = services.id
GROUP BY rooms.id, beds.title")
    ->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Все номера</title>
</head>
<body>
<a href="/admin/rooms/create.php"><h3>Создать номер</h3></a>
<a href="/admin/index.php"><h3>Назад</h3></a>
<table>
    <tr>
        <th>#</th>
        <th>Название</th>
        <th>Цена</th>
        <th>Фото</th>
        <th>Размер номера</th>
        <th>Вместимость</th>
        <th>Тип кровати</th>
        <th>Услуги</th>
    </tr>
    <?php foreach ($rooms as $room) : ?>
    <tr>
        <td><?=$room["id"]?></td>
        <td><?=$room["title"]?></td>
        <td><?=$room["price"]?></td>
        <td><img src="/uploads/<?=$room['image']?>" height="400" width="400"></td>
        <td><?=$room["size"]?></td>
        <td><?=$room["capacity"]?></td>
        <td><?=$room["bed_name"]?></td>
        <td><?=$room["services_name"]?></td>
        <td><a href="/admin/rooms/delete.php?id=<?=$room["id"]?>">Удалить</a></td>
        <td><a href="/admin/rooms/edit.php?id=<?=$room["id"]?>">Редактировать</a></td>
    </tr>
    <?php endforeach; ?>
</table>
</body>
</html>
