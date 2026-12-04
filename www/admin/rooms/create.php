<?php
$pdo = require $_SERVER['DOCUMENT_ROOT'] . '/db.php';
$beds = $pdo
        ->query("SELECT * FROM beds")
        ->fetchAll(PDO::FETCH_ASSOC);
$services = $pdo
        ->query("SELECT * FROM services")
        ->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Создание номера</title>
</head>
<body>
<h2>Создание номера</h2>
<form action="/admin/rooms/store.php" method="post" enctype="multipart/form-data">
    <input type="text" name="title" placeholder="Введите название номера">
    <input type="number" name="price" placeholder="Введите цену">
    <input type="number" name="size" placeholder="Размер номера">
    <input type="number" name="capacity" placeholder="Вместимость">
    <select name="bed_id" required>
        <option value="">Выберите тип кровати</option>
        <?php foreach ($beds as $bed) : ?>
            <option value="<?=$bed['id']?>"><?=$bed['title']?></option>
        <?php endforeach; ?>
    </select>
    <p>Услуги:</p>
    <?php foreach ($services as $service) : ?>
        <label><input type="checkbox" name="services[]" value="<?=$service['id']?>"><?=$service['title']?></label><br>
    <?php endforeach; ?>
    <input type="file" name="image">
    <input type="submit">
</form>
</body>
</html>
