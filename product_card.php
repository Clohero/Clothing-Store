<?php
session_start();
require "connect-db.php";

$id_item = isset($_GET['id_item']) ? $_GET['id_item'] : 0;
$user = isset($_SESSION['user']) ? $_SESSION['user'] : "";

// echo $id_item;

$product = mysqli_query($conn, "SELECT id_item, name_item, img_item, price_item, id_category FROM Item WHERE id_item = $id_item");

$user_id = null;

if ($user != "") {
    $query = mysqli_query($conn, "SELECT * FROM Users WHERE email = '$user'");
    $user_id = mysqli_fetch_assoc($query);
}

$item = mysqli_fetch_assoc($product);

// print_r($item);

$basket = mysqli_query($conn, "SELECT * FROM Basket WHERE id_item = $id_item AND id_user = " . ($user_id['id_user'] ?? 0));
$item_busket = mysqli_num_rows($basket);

$shoes_list = mysqli_fetch_all(mysqli_query($conn, "SELECT * FROM `Item` WHERE Item.id_category = 1 LIMIT 4"), MYSQLI_ASSOC);

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style/style_product-card.css">
    <link rel="icon" type="image/x-icon" href="image/logoo.png">
    <title><?= $item['name_item'] ?></title>
</head>

<body>
    <?php include "header.php"; ?>

    <main>
        <div class="container_main">
            <div class="text_start">
                <p class="text_main">Главная</p>
                <p class="text_mid">/</p>
                <p class="text_main">Каталог товаров</p>
                <p class="text_mid">/</p>
                <p class="text_main">Обувь</p>
                <p class="text_mid">/</p>
                <p class="text_main">Кросовки</p>
                <p class="text_mid">/</p>
                <p class="text_account"><?= $item['name_item'] ?></p>
            </div>
            <div class="shoes_card_and_size">
                <div class="shoes_card_left">
                    <div class="star_box">
                        <img src="image/Vector (5).png" alt="" class="star">
                    </div>
                    <img src="<?= $item['img_item'] ?>" alt="" class="title-photo">

                </div>
                <div class="shoes_size_right">
                    <div class="product_title"><?= $item['name_item'] ?></div>
                    <?php if($item['id_category'] == 1): ?>
                    <p class="eu_sizes">EU размеры:</p>
                    <div class="grid_container">
                        <div class="size-grid">
                            <div class="size-card">
                                <div class="size-value">36</div>
                                <div class="price-value">3 699₽</div>
                            </div>
                            <div class="size-card">
                                <div class="size-value">36,5</div>
                                <div class="price-value">3 799₽</div>
                            </div>
                            <div class="size-card">
                                <div class="size-value">37</div>
                                <div class="price-value">3 899₽</div>
                            </div>
                            <div class="size-card">
                                <div class="size-value">37,5</div>
                                <div class="price-value">3 999₽</div>
                            </div>
                            <div class="size-card">
                                <div class="size-value">38</div>
                                <div class="price-value">4 099₽</div>
                            </div>

                            <div class="size-card">
                                <div class="size-value">38,5</div>
                                <div class="price-value">4 129₽</div>
                            </div>
                            <div class="size-card">
                                <div class="size-value">39</div>
                                <div class="price-value">4 199₽</div>
                            </div>
                            <div class="size-card">
                                <div class="size-value">39,5</div>
                                <div class="price-value">4 299₽</div>
                            </div>
                            <div class="size-card active">
                                <div class="size-value">40</div>
                                <div class="price-value">4 329₽</div>
                            </div>
                            <div class="size-card">
                                <div class="size-value">40,5</div>
                                <div class="price-value">4 499₽</div>
                            </div>

                            <div class="size-card">
                                <div class="size-value">41</div>
                                <div class="price-value">4 599₽</div>
                            </div>
                            <div class="size-card">
                                <div class="size-value">41,5</div>
                                <div class="price-value">4 699₽</div>
                            </div>
                            <div class="size-card">
                                <div class="size-value">42</div>
                                <div class="price-value">4 799₽</div>
                            </div>
                            <div class="size-card">
                                <div class="size-value">42,5</div>
                                <div class="price-value">4 899₽</div>
                            </div>
                            <div class="size-card">
                                <div class="size-value">43</div>
                                <div class="price-value">4 999₽</div>
                            </div>

                            <div class="size-card">
                                <div class="size-value">43,5</div>
                                <div class="price-value">5 099₽</div>
                            </div>
                            <div class="size-card">
                                <div class="size-value">44,5</div>
                                <div class="price-value">5 199₽</div>
                            </div>
                        </div>
                    </div>
                    <?php elseif($item['id_category'] == 2): ?>
                        <p class="eu_sizes">RU размеры:</p>
                    <div class="grid_container">
                        <div class="size-grid">
                            <div class="size-card">
                                <div class="size-value">XXS</div>
                                <div class="price-value">40 рзм.</div>
                            </div>
                            <div class="size-card">
                                <div class="size-value">XS</div>
                                <div class="price-value">42 рзм.</div>
                            </div>
                            <div class="size-card">
                                <div class="size-value">S</div>
                                <div class="price-value">44 рзм.</div>
                            </div>
                            <div class="size-card">
                                <div class="size-value">M</div>
                                <div class="price-value">46 рзм.</div>
                            </div>
                            <div class="size-card">
                                <div class="size-value">L</div>
                                <div class="price-value">48 рзм.</div>
                            </div>

                            <div class="size-card">
                                <div class="size-value">XL</div>
                                <div class="price-value">52 рзм.</div>
                            </div>
                            <div class="size-card">
                                <div class="size-value">XXL</div>
                                <div class="price-value">54 рзм.</div>
                            </div>
                            <div class="size-card">
                                <div class="size-value">3XL</div>
                                <div class="price-value">56-60+</div>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>

                    <div class="shoes_price_container">
                        <div class="preci_and_size">
                            <div class="price_btn"><?= $item['price_item'] ?> ₽</div>
                            <?php if($item['id_category'] == 1): ?>
                            <div class="size_btn">размер - 40</div>
                            <?php endif; ?>
                        </div>
                        <form action="basket-db.php" method="POST">
                            <input type="hidden" name="id_user" value="<?= $user_id['id_user'] ?? '' ?>">
                            <input type="hidden" name="product_id" value="<?= $item['id_item'] ?>">
                            <button type="submit" class="btn_trash">
                                <?php if ($item_busket == 0): ?>
                                    <p style="font-family: RF Dewi Expended;">добавить в корзину</p>
                                <?php else: ?>
                                    <p style="font-family: RF Dewi Expended;">Перейти в корзину</p>
                                <?php endif; ?>
                                <img src="image/Vector (Stroke2).png" alt="" class="stroke">
                            </button>
                        </form>
                    </div>
                </div>

            </div>


            <div class="details">
                <div class="line_fullwidth"></div>
                <div class="detail_menu">
                    <p class="detail_menu_elem active">Детали</p>
                    <p class="detail_menu_elem">Доставка</p>
                    <p class="detail_menu_elem">Оплата</p>
                    <p class="detail_menu_elem">FAQ</p>
                </div>
                <div class="line_fullwidth"></div>

                <div class="info_product">
                    <div class="str_info_product">
                        <p class="text_info_product_left">Артикул</p>
                        <div class="broken_line"></div>
                        <p class="text_info_product">46765753</p>
                    </div>
                    <div class="str_info_product">
                        <p class="text_info_product_left">Категория</p>
                        <div class="broken_line"></div>
                        <p class="text_info_product">Обувь ></p>
                    </div>
                    <div class="str_info_product">
                        <p class="text_info_product_left">Бренд</p>
                        <div class="broken_line"></div>
                        <p class="text_info_product">Nike ></p>
                    </div>
                    <div class="str_info_product">
                        <p class="text_info_product_left">Модель</p>
                        <div class="broken_line"></div>
                        <p class="text_info_product">Nike Air Force ></p>
                    </div>
                    <div class="str_info_product">
                        <p class="text_info_product_left">Цвет</p>
                        <div class="broken_line"></div>
                        <p class="text_info_product">Голубой ></p>
                    </div>
                    <div class="str_info_product">
                        <p class="text_info_product_left">Коллаборация</p>
                        <div class="broken_line"></div>
                        <p class="text_info_product">Nike X OFF-WHITE</p>
                    </div>
                </div>
            </div>

            <div class="interesting_offer">
                <div class="box_title">
                    <div class="product_title">Интересные предложения</div>
                </div>

                <div class="contents_catalog">
                    <div class="content_box">
                        <?php foreach($shoes_list as $shoes): ?>
                        <div class="catalog_card">
                            <a href="product_card.php?id_item=<?= $shoes['id_item'] ?>">
                                <div class="content_image">
                                        <img src="image/Vector (5).png" alt="" class="star_image">
                                        <img src="<?= $shoes['img_item'] ?>" alt="" class="shoes">
                                </div>
                            </a>
                            <div class="box-descropt">
                                <p class="name_shoes"><?= $shoes['name_item'] ?></p>
                                <p class="cost_shoes">от <?= $shoes['price_item'] ?> ₽</p>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="catalog_points_pagination">
                    <img src="image/Vector (7).png" alt="" class="catalog_arrow">
                    <div class="catalog_point activ"></div>
                    <div class="catalog_point"></div>
                    <div class="catalog_point"></div>
                    <div class="catalog_point"></div>
                    <img src="image/Vector (6).png" alt="" class="catalog_arrow">
                </div>
            </div>

        </div>
    </main>

    <?php include "footer.php"; ?>

</body>

</html>