<?php
session_start();
require "../connect-db.php";

$id_item = isset($_GET['id_item']) ? $_GET['id_item'] : 0;
$user = isset($_SESSION['user']) ? $_SESSION['user'] : "";

$product = mysqli_query($conn, "SELECT id_item, name_item, img_item, price_item, status_item FROM Item WHERE id_item = $id_item");

$user_id = null;

if ($user != "") {
    $query = mysqli_query($conn, "SELECT * FROM Users WHERE email = '$user'");
    $user_id = mysqli_fetch_assoc($query);
}

$item = mysqli_fetch_assoc($product);

$basket = mysqli_query($conn, "SELECT * FROM Basket WHERE id_item = $id_item AND id_user = " . ($user_id['id_user'] ?? 0));
$item_busket = mysqli_num_rows($basket);
// print_r($item['status_item']);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="product-card.css">

    <title>Product card</title>
</head>

<body>
    <header class="header_menu">
        <div class="container_header">
            <a href="index.php"><img src="../image/Group 1 (1).png" alt=""></a>

            <div class="title-admin hed">
                <a href="index.php">
                    <h1 class="hed-text">Админ Панель</h1>
                </a>
            </div>
        </div>
    </header>

    <main>
        <div class="container_main">
            <div class="shoes_card_and_size">
                <div class="shoes_card_left">
                    <img src="../<?= $item['img_item'] ?>" alt="" class="title-photo">

                </div>
                <div class="shoes_size_right">
                    <div class="product_title"><?= $item['name_item'] ?></div>

                    <div class="shoes_price_container">
                        <div class="preci_and_size">
                            <div class="price_btn"><?= $item['price_item'] ?> ₽</div>
                        </div>
                        <input type="hidden" name="id_user" value="<?= $user_id['id_user'] ?? '' ?>">
                        <input type="hidden" name="product_id" value="<?= $item['id_item'] ?>">

                    </div>
                    <a href="edit.php?id_item=<?= $item['id_item'] ?>" type="submit" class="btn_trash">
                        <p style="font-family: RF Dewi Expended;">Реадктировать</p>
                        <img src="../image/Vector (Stroke2).png" alt="" class="stroke">
                    </a>
                    <?php if ($item['status_item'] == 'Активен') { ?>
                        <a href="delete-item.php?id_item=<?= $item['id_item'] ?>"
                            onclick="return confirm('Вы уверены, что хотите удалить этот товар?');" type="submit"
                            class="btn_trash">
                            <p style="font-family: RF Dewi Expended;">Удалить</p>
                            <img src="../image/Vector (Stroke2).png" alt="" class="stroke">
                        </a>
                    <?php } else { ?>
                        <a href="vostan_item.php?id_item=<?= $item['id_item'] ?>" type="submit" class="btn_trash">
                            <p style="font-family: RF Dewi Expended;">Восстановить</p>
                            <img src="../image/Vector (Stroke2).png" alt="" class="stroke">
                        </a>
                    <?php } ?>
                </div>
            </div>
        </div>
    </main>

    <?php include "footer.php"; ?>

</body>

</html>