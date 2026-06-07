<?php
require "../connect-db.php";

if (!$conn) echo 'lol';

$id_item = $_GET['id_item'] ?? "";

$category_list = mysqli_fetch_all(mysqli_query($conn, "SELECT * FROM Categories"), MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style-edit.css">
    <title>Добавление товара</title>
</head>

<body>
    <main>
        <div class="title">добавление товара</div>
        <form action="add-item-db.php" method="post" enctype="multipart/form-data">
            <div class="form_input_box">
                <div class="bro">
                    <label for="image">Картинка</label>
                    <input type="file" name="image" value="">
                </div>
            </div>
            <div class="form_input_box">
                <div class="bro">
                    <label for="name">Наименование</label>
                    <input type="text" name="name" value="">
                </div>
            </div>
            <div class="form_input_box">
                <div class="bro">
                    <label for="price">Цена</label>
                    <input type="text" name="price" value="">
                </div>
            </div>
            <div class="form_input_box">
                <div class="bro">
                    <label for="description">Описание</label>
                    <input type="text" name="description" value="">
                </div>
            </div>
            <div class="form_input_box">
                <div class="bro">
                    <label for="category">Категория</label>
                    <select name="category" id="">
                        <?php foreach ($category_list as $cat): ?>
                            <option value="<?= $cat['id_category'] ?>"><?= $cat['name_category'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="btn_box">
                <button type="submit">добавить</button>
            </div>
        </form>
    </main>
</body>

</html>