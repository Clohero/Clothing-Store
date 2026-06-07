<?php
session_start();
require "connect-db.php";

$user_h = $_SESSION['user'] ?? '';
$basket_count = 0;

if (isset($_SESSION['user'])) {

    $query = mysqli_query($conn, "SELECT * FROM Users WHERE email = '$user_h'");

    if ($query && mysqli_num_rows($query) > 0) {

        $row = mysqli_fetch_assoc($query);

        $user_id = $row['id_user'];

        $good = mysqli_query($conn, "SELECT COUNT(*) as count FROM basket WHERE id_user = $user_id");

        if ($good) {
            $row2 = mysqli_fetch_assoc($good);
            $basket_count = $row2['count'] ?? 0;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style/header.css">
    <title>Document</title>
</head>

<body>

</body>

</html>
<header class="header_menu">
    <div class="container_header">
        <a href="index.php"><img src="image/Group 1 (1).png" alt=""></a>

        <div class="menu_info">
            <div class="info_elem">
                <a class="count-basket menu" href="index.php">Главная</a>
                <!-- <p>Главная</p> -->
                <!-- <img src="image/Arrow 1.png" alt="" class="check"> -->
            </div>
            <a href="catalog.php?category=1" class="info_elem">
                <p>Обувь</p>
                <!-- <img src="image/Arrow 1.png" alt="" class="check"> -->
            </a>
            <div class="info_elem">
                <a class="count-basket menu" href="catalog.php">Каталог</a>
                <!-- <p>Каталог</p> -->
                <!-- <img src="image/Arrow 1.png" alt="" class="check"> -->
            </div>
            <div class="info_elem">
                <a class="count-basket menu" href="basket.php">Корзина</a>

                <!-- <a>Корзина</p> -->
                <!-- <img src="image/Arrow 1.png" alt="" class="check"> -->
            </div>
            <div class="info_elem">
                <a class="count-basket menu" href="basket.php">Расчет стоимости</a>
                <!-- <img src="image/Arrow 1.png" alt="" class="check"> -->
            </div>
            <div class="info_elem">
                <p>Информация</p>
                <!-- <img src="image/Arrow 1.png" alt="" class="check"> -->
            </div>
        </div>

        <div class="menu_icon">
            <div class="icons">
                <img src="image/Vector (Stroke).png" alt="">
                <img src="image/Vector (Stroke) (1).png" alt="">
                <?php if (!isset($_SESSION['user'])): ?>
                    <a href="authReg.php"><img src="image/Vector (Stroke) (2).png" alt=""></a>
                <?php else: ?>
                    <a href="profile.php"><img src="image/Vector (Stroke) (2).png" alt=""></a>
                <?php endif; ?>

                <a class="count-basket" href="basket.php"><img src="image/Group 7.png" alt=""></a>
            </div>
            <?php if (isset($_SESSION['user'])): ?>
                <div class="count-num"><?= $basket_count ?></div>
            <?php endif; ?>
        </div>
    </div>
</header>