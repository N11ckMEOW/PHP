<?php
$pdo = require $_SERVER['DOCUMENT_ROOT'] . '/db.php';
$id = $_GET['id'];
$room = $pdo
        ->query("SELECT * FROM rooms WHERE id = $id")
        ->fetch(PDO::FETCH_ASSOC);
$beds = $pdo
        ->query("SELECT * FROM beds")
        ->fetchAll(PDO::FETCH_ASSOC);
$services = $pdo
        ->query("SELECT * FROM services")
        ->fetchAll(PDO::FETCH_ASSOC);
$room_services = $pdo
        ->query("SELECT service_id FROM room_services WHERE room_id = $id")
        ->fetchAll(PDO::FETCH_COLUMN);
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Редактирование номера</title>
</head>
<body>
<h2>Редактирование номера</h2>
<form action="/admin/rooms/update.php?id=<?=$room['id']?>" method="post" enctype="multipart/form-data">
    <img src="/uploads/<?=$room['image']?>" height="200" width="200">
    <br>
    <input type="text" name="title" placeholder="Введите новое название" value="<?=$room['title']?>">
    <input type="number" name="price" placeholder="Введите цену" value="<?=$room['price']?>">
    <input type="number" name="size" placeholder="Размер номера" value="<?=$room['size']?>">
    <input type="number" name="capacity" placeholder="Вместимость" value="<?=$room['capacity']?>">
    <select name="bed_id" required>
        <?php foreach ($beds as $bed) : ?>
            <option value="<?=$bed['id']?>" <?=$bed['id'] == $room['bed_id'] ? "selected" : ""?>><?=$bed['title']?></option>
        <?php endforeach; ?>
    </select>
    <p>Услуги:</p>
    <?php foreach ($services as $service) : ?>
        <label><input type="checkbox" name="services[]" value="<?=$service['id']?>" <?=in_array($service["id"], $room_services) ? "checked" : ""?>><?=$service['title']?></label><br>
    <?php endforeach; ?>
    <input type="file" name="image">
    <input type="submit">
</form>
</body>
</html>
