<?php
session_start();
require "connect-db.php";

$count = 0;

if (isset($_SESSION['user'])) {
    $user2 = isset($_SESSION['user']) ? $_SESSION['user'] : "";

    $user_id = null;
    $item_list = [];

    if ($user2) {
        $query = mysqli_query($conn, "SELECT * FROM Users WHERE email = '$user2'");
        $row = mysqli_fetch_assoc($query);

        if ($row) {
            $user_id = $row['id_user'];
        }
    }

    if ($user_id !== null) {
        $product = mysqli_query($conn, "SELECT 
                    basket.id_user,
                    item.id_item, 
                    item.name_item, 
                    item.price_item, 
                    item.img_item, 
                    COUNT(*) AS count_item 
                FROM Item
                INNER JOIN basket ON item.id_item = basket.id_item 
                WHERE basket.id_user = $user_id
                GROUP BY item.id_item ");

        $item_list = mysqli_fetch_all($product);

        foreach ($item_list as $item) {
            $count += $item[5];
        }
    }

}
else{
    echo"<script>
            alert('требуется вход в аккаунт!');
            window.location.href = 'index.php';
        </script>";
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style/basket.css">
    <link rel="icon" type="image/x-icon" href="image/logoo.png">
    <title>Clothing Store</title>
</head>

<body>
    <?php include "header.php"; ?>

    <main>
        <div class="container_main">
            <div class="text_start">
                <p class="text_main">Главная</p>
                <p class="text_mid">/</p>
                <p class="text_account">Корзина</p>
            </div>
            <div class="goods">
                <div class="basket_title">КОРЗИНА ТОВАРОВ</div>
                <p class="count">Товаров: <?= $count ?></p>
            </div>
        </div>

        <div class="container_main-2">
            <?php if ($count == 0): ?>
                <div class="none-hood">
                    <div class="image-for-basket">
                        <img src="image/basket2.png" alt="" class="img-basket">
                    </div>
                    <p class="info-title">
                        Ваша корзина на <br> данный момент пуста.
                    </p>
                    <p class="info-text">
                        Прежде чем приступить к оформлению заказа, вы должны добавить <br>
                        некоторые товары в корзину. На странице "Каталог" вы найдете много <br>
                        интересных товаров.
                    </p>
                    <a href="catalog.php" class="btn catalog">ПЕРЕЙТИ В КАТАЛОГ</a>
                </div>
            <?php elseif(!isset($_SESSION['user'])): ?>
                <div>ну и лох</div>
            <?php else: ?>
                <form action="order.php" method="POST" class="form-order">
                    <div class="contents_catalog">

                        <?php foreach ($item_list as $item): ?>
                            <div class="catalog_card">
                                <div class="image-and-info">
                                    <div class="checkbox">
                                        <input class="checkbox-input" type="checkbox" name="items[]" value="<?= $item[1] ?>"
                                            data-price="<?= $item[3] ?>">
                                    </div>

                                    <a href="product_card.php?id_item=<?= $item[0] ?>">
                                        <img src="<?= $item[4] ?>" alt="" class="shoes">
                                    </a>

                                    <div class="name-and-price">
                                        <p class="name_shoes"><?= $item[2] ?></p>
                                        <p class="cost_shoes">от <?= $item[3] ?> ₽</p>
                                    </div>
                                </div>
                                <div class="trash-and-checkbox">
                                    <a href="remove-basket-db.php?product_id=<?= $item[1] ?>" class="btn-form">
                                        <img src="image/trash.svg" alt="" class="star_image">
                                    </a>
                                </div>
                            </div>
                        <?php endforeach; ?>

                    </div>

                    <div class="total-panel">
                        <a class="adres-delivery">Выбрать адрес доставки</a>
                        <div class="select-all">
                            <input type="checkbox" id="select-all">
                            <label for="select-all">Выбрать все товары</label>
                        </div>
                        <p>Выбрано товаров: <span id="selected-count">0</span></p>
                        <div class="line"></div>
                        <div class="total-price">
                            <h1>Итого</h1>
                            <h1 id="selected-total">0 ₽</h1>
                        </div>
                        <button type="submit" class="btn order">Заказать</button>
                    </div>
                </form>
            <?php endif; ?>
        </div>
    </main>

    <?php include "footer.php"; ?>
</body>

<script>
    const selectAll = document.getElementById('select-all');
    const checkboxes = document.querySelectorAll('.checkbox-input');
    const selectedCountElem = document.getElementById('selected-count');
    const selectedTotalElem = document.getElementById('selected-total');

    function updateTotals() {
        let selectedCount = 0;
        let selectedTotal = 0;

        checkboxes.forEach(cb => {
            if (cb.checked) {
                selectedCount++;
                selectedTotal += parseFloat(cb.dataset.price);
            }
        });

        selectedCountElem.textContent = selectedCount;
        selectedTotalElem.textContent = selectedTotal + ' ₽';
    }

    selectAll.addEventListener('change', () => {
        checkboxes.forEach(cb => cb.checked = selectAll.checked);
        updateTotals();
    });

    checkboxes.forEach(cb => {
        cb.addEventListener('change', () => {
            const allChecked = [...checkboxes].every(c => c.checked);
            selectAll.checked = allChecked;
            updateTotals();
        });
    });

    updateTotals();
</script>

</html>