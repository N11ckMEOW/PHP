<?php
$pdo = require $_SERVER['DOCUMENT_ROOT'] . '/db.php';

$bookings = $pdo
    ->query("SELECT bookings.*, rooms.title AS room_title
FROM bookings
JOIN rooms ON bookings.room_id = rooms.id ORDER BY bookings.id ASC")
    ->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Все бронирования</title>
</head>
<body>
<a href="/admin/bookings/create.php"><h3>Создать бронирование</h3></a>
<a href="/admin/index.php"><h3>Назад</h3></a>
<table>
    <tr>
        <th>#</th>
        <th>Номер</th>
        <th>Дата заезда</th>
        <th>Дата выезда</th>
        <th>Количество номеров</th>
        <th>Количество гостей</th>
    </tr>
    <?php foreach ($bookings as $booking) : ?>
    <tr>
        <td><?=$booking["id"]?></td>
        <td><?=$booking["room_title"]?></td>
        <td><?=$booking["check_in"]?></td>
        <td><?=$booking["check_out"]?></td>
        <td><?=$booking["rooms_count"]?></td>
        <td><?=$booking["guests_count"]?></td>
        <td><a href="/admin/bookings/delete.php?id=<?=$booking["id"]?>">Удалить</a></td>
        <td><a href="/admin/bookings/edit.php?id=<?=$booking["id"]?>">Редактировать</a></td>
    </tr>
    <?php endforeach; ?>
</table>
</body>
</html>
