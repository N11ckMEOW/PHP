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
    <title>Создание бронирования</title>
</head>
<body>
<h2>Создание бронирования</h2>
<form action="/admin/bookings/store.php" method="post">
    <select name="room_id">
        <option value="">Выберите номер</option>
        <?php foreach ($rooms as $room) : ?>
            <option value="<?=$room['id']?>"><?=$room['title']?></option>
        <?php endforeach; ?>
    </select>
    <input type="date" name="check_in" placeholder="Дата заезда">
    <input type="date" name="check_out" placeholder="Дата выезда">
    <input type="number" name="rooms_count" placeholder="Количество комнат">
    <input type="number" name="guests_count" placeholder="Количество гостей">
    <input type="submit">
</form>
</body>
</html>
