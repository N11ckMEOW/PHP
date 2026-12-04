<?php
$pdo = require $_SERVER['DOCUMENT_ROOT'] . '/db.php';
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
    <title>Создание отзыва</title>
</head>
<body>
<h2>Создание отзыва</h2>
<form action="/admin/reviews/store.php" method="post">
    <select name="room_id">
        <?php foreach ($rooms as $room) : ?>
            <option value="<?=$room['id']?>"><?=$room['title']?></option>
        <?php endforeach; ?>
    </select>
    <input type="text" name="name" placeholder="Введите имя">
    <input type="number" name="rating" placeholder="Оценка" min="1" max="5">
    <input type="text" name="comment" placeholder="Введите отзыв">
    <input type="submit">
</form>
</body>
</html>
