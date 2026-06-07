<?php
require "../connect-db.php";

if (!$conn) echo 'lol';

$id_item = $_GET['id_item'] ?? "";

$item = mysqli_fetch_assoc(mysqli_query($conn, "SELECT Item.*, Categories.name_category as category FROM Item JOIN Categories ON Item.id_category = Categories.id_category WHERE id_item = $id_item"));

$id_category = $item['id_category'];

$category_list = mysqli_fetch_all(mysqli_query($conn, "SELECT * FROM Categories"), MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style-edit.css">
    <title>Редактирование товара</title>
</head>

<body>
    <main>
        <div class="title">редактирование товара</div>
        <form action="edit-db.php" method="post">
            <input type="hidden" name="id" value="<?= $item['id_item'] ?>">
            <div class="form_input_box">
                <div class="bro">
                    <label for="name">Наименование</label>
                    <input type="text" name="name" value="<?= $item['name_item'] ?>">
                </div>
            </div>
            <div class="form_input_box">
                <div class="bro">
                    <label for="price">Цена</label>
                    <input type="text" name="price" value="<?= $item['price_item'] ?>">
                </div>
            </div>
            <div class="form_input_box">
                <div class="bro">
                    <label for="description">Описание</label>
                    <input type="text" name="description" value="<?= $item['description_item'] ?>">
                </div>
            </div>
            <div class="form_input_box">
                <div class="bro">
                    <label for="category">Категория</label>
                    <select name="category" id="">
                        <option value="<?= $item['id_category'] ?>" selected><?= $item['category'] ?></option>
                        <?php foreach ($category_list as $cat): ?>
                            <option value="<?= $cat['id_category'] ?>"><?= $cat['name_category'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="btn_box">
                <button type="submit">сохранить</button>
            </div>
        </form>
    </main>
</body>

</html>