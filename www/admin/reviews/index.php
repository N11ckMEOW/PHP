<?php
$pdo = require $_SERVER['DOCUMENT_ROOT'] . '/db.php';

$reviews = $pdo
    ->query("SELECT reviews.*, rooms.title AS room_title
FROM reviews
JOIN rooms ON reviews.room_id = rooms.id")
    ->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Все отзывы</title>
</head>
<body>
<a href="/admin/reviews/create.php"><h3>Создать отзыв</h3></a>
<a href="/admin/index.php"><h3>Назад</h3></a>
<table>
    <tr>
        <th>#</th>
        <th>Номер</th>
        <th>Имя</th>
        <th>Оценка</th>
        <th>Отзыв</th>
        <th>Дата</th>
    </tr>
    <?php foreach ($reviews as $review) : ?>
    <tr>
        <td><?=$review["id"]?></td>
        <td><?=$review["room_title"]?></td>
        <td><?=$review["name"]?></td>
        <td><?=$review["rating"]?></td>
        <td><?=$review["comment"]?></td>
        <td><?=$review["created_at"]?></td>
        <td><a href="/admin/reviews/delete.php?id=<?=$review["id"]?>">Удалить</a></td>
        <td><a href="/admin/reviews/edit.php?id=<?=$review["id"]?>">Редактировать</a></td>
    </tr>
    <?php endforeach; ?>
</table>
</body>
</html>
