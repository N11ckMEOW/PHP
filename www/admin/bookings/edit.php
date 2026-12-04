<?php
$pdo = require $_SERVER['DOCUMENT_ROOT'] . '/db.php';
$id = $_GET['id'];
$booking = $pdo
        ->query("SELECT * FROM bookings WHERE id = $id")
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
    <title>Редактирование бронирования</title>
</head>
<body>
<h2>Редактирование бронирования</h2>
<form action="/admin/bookings/update.php?id=<?=$booking['id']?>" method="post">
    <select name="room_id">
        <?php foreach ($rooms as $room) : ?>
            <option value="<?=$room['id']?>" <?= $room['id'] == $booking['room_id'] ? 'selected' : ""?>><?=$room['title']?></option>
        <?php endforeach; ?>
    </select>
    <input type="date" name="check_in" value="<?=$booking['check_in']?>" placeholder="Дата заезда">
    <input type="date" name="check_out" value="<?=$booking['check_out']?>" placeholder="Дата выезда">
    <input type="number" name="rooms_count" value="<?=$booking['rooms_count']?>" placeholder="Количество номеров">
    <input type="number" name="guests_count" value="<?=$booking['guests_count']?>" placeholder="Количество гостей">
    <input type="submit">
</form>
</body>
</html>
