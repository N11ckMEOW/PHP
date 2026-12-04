<?php
$pdo = require $_SERVER['DOCUMENT_ROOT'] . '/db.php';
$id = $_GET['id'];
$review = $pdo
        ->query("SELECT * FROM reviews WHERE id = $id")
        ->fetch(PDO::FETCH_ASSOC);
$rooms = $pdo
        ->query("SELECT * FROM rooms")
        ->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Редактирование отзыва</title>
</head>
<body>
<h2>Редактирование отзыва</h2>
<form action="/admin/reviews/update.php?id=<?=$review['id']?>" method="post">
    <select name="room_id">
        <?php foreach ($rooms as $room) : ?>
            <option value="<?=$room['id']?>" <?=$room['id'] == $review['room_id'] ? "selected" : ""?>><?=$room['title']?></option>
        <?php endforeach; ?>
    </select>
    <input type="text" name="name" placeholder="Введите имя" value="<?=$review['name']?>">
    <input type="number" name="rating" placeholder="Оценка" value="<?=$review['rating']?>" min="1" max="5">
    <input type="text" name="comment" placeholder="Введите отзыв" value="<?=$review['comment']?>">
    <input type="submit">
</form>
</body>
</html>
