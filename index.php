<?php
session_start();

require "connect-db.php";

if(!$conn){
    echo 'lol';
}

$shoes_list = mysqli_fetch_all(mysqli_query($conn, "SELECT * FROM `Item` WHERE Item.id_category = 1 LIMIT 4 offset 3"), MYSQLI_ASSOC);

$clothing_list = mysqli_fetch_all(mysqli_query($conn, "SELECT * FROM `Item` WHERE Item.id_category = 2 LIMIT 4 offset 2"), MYSQLI_ASSOC);

$acs_list = mysqli_fetch_all(mysqli_query($conn, "SELECT * FROM `Item` WHERE Item.id_category = 3 LIMIT 4"), MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style/style.css">
    <link rel="icon" type="image/x-icon" href="image/logoo.png">
    <title>Clothing Store</title>
</head>

<body>
    <?php include "header.php"; ?>

    <main class="main">
        <div class="pagination_container">
            <div class="pagination_catalog">
                <div class="info_text">
                    <p class="title">Широкий <br>ассортимент <br>Одежды</p>
                    <div class="subtitle">Одежда от известные брендов у нас в каталоге. <br>Только качественные вещи.
                    </div>
                    <a href="catalog.php">
                        <button class="btn_catalog">
                            <p class="text_btn">Перейти в каталог</p>
                            <img src="image/Vector (Stroke2).png" alt="">
                        </button>
                    </a>
                    <div class="pagination_arrow">
                        <img src="image/arrows (1).png" alt="" class="prev">
                        <img src="image/arrows (2).png" alt="" class="next">
                    </div>
                </div>
                <div class="catalog_points">
                    <div class="point"></div>
                    <div class="point"></div>
                    <div class="point_active"></div>
                    <div class="point"></div>
                </div>
            </div>
        </div>
        <div class="total_container_catalog">
            <div class="shoes_container">
                <div class="name_catalog">
                    <p class="name_catalog_title">обувь</p>
                    <div class="more_goods">
                        <a href="catalog.php">
                            <div class="more_goods_text_arrow">
                                <p class="more_goods_text">больше товаров</p>
                                <img src="image/Vector (Stroke).jpg" alt="">
                            </div>
                        </a>
                        <div class="more_goods_separator"></div>
                    </div>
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

            <div class="shoes_container">
                <div class="name_catalog">
                    <p class="name_catalog_title">одежда</p>
                    <div class="more_goods">
                        <a href="catalog.php">
                            <div class="more_goods_text_arrow">
                                <p class="more_goods_text">больше товаров</p>
                                <img src="image/Vector (Stroke).jpg" alt="">
                            </div>
                        </a>
                        <div class="more_goods_separator"></div>
                    </div>
                </div>
                <div class="contents_catalog">
                    <div class="content_box">
                        <?php foreach($clothing_list as $clo): ?>
                        <div class="catalog_card">
                            <a href="product_card.php?id_item=<?= $clo['id_item'] ?>">
                                <div class="content_image">
                                        <img src="image/Vector (5).png" alt="" class="star_image">
                                        <img src="<?= $clo['img_item'] ?>" alt="" class="shoes">
                                </div>
                            </a>
                            <div class="box-descropt">
                                <p class="name_shoes"><?= $clo['name_item'] ?></p>
                                <p class="cost_shoes">от <?= $clo['price_item'] ?> ₽</p>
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

            <div class="shoes_container">
                <div class="name_catalog">
                    <p class="name_catalog_title">аксуссуары</p>
                    <div class="more_goods">
                        <a href="catalog.php">
                            <div class="more_goods_text_arrow">
                                <p class="more_goods_text">больше товаров</p>
                                <img src="image/Vector (Stroke).jpg" alt="">
                            </div>
                        </a>
                        <div class="more_goods_separator"></div>
                    </div>
                </div>
                <div class="contents_catalog">
                    <div class="content_box">
                        <?php foreach($acs_list as $acs): ?>
                        <div class="catalog_card">
                            <a href="product_card.php?id_item=<?= $acs['id_item'] ?>">
                                <div class="content_image">
                                        <img src="image/Vector (5).png" alt="" class="star_image">
                                        <img src="<?= $acs['img_item'] ?>" alt="" class="shoes">
                                </div>
                            </a>
                            <div class="box-descropt">
                                <p class="name_shoes"><?= $acs['name_item'] ?></p>
                                <p class="cost_shoes">от <?= $acs['price_item'] ?> ₽</p>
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

            <div class="container_content_phone">
                <div class="box_for_column">
                    <div class="container_content_text">
                        <div class="content_text_title">Рассчитать <br>стоимость</div>
                        <div class="content_text_info">Если вам не удалось найти то, что искали, вы всегда можете <br>
                            воспользоваться автоматическим расчетом стоимость заказа на <br>
                            маркетплейсе Poizon, включая комиссию сервиса и доставку.
                        </div>
                        <div class="content_text_counts">
                            <div class="content_text_count">
                                <div class="content_text_num">1</div>
                                <p class="content_text_count_info">
                                    Подробная, пошаговая <br>
                                    статья о том, как установить <br>
                                    приложение Poizon
                                </p>
                            </div>
                            <div class="content_text_count">
                                <div class="content_text_num">2</div>
                                <p class="content_text_count_info">
                                    Напишите нам в Telegram <br>
                                    или WhatsApp какую вещь <br>
                                    хотите купить
                                </p>
                            </div>
                        </div>
                        <a href="basket.php" class="btn_check_cost">
                            <p style="font-family: RF Dewi Expended;">расчитать стоимость</p>
                            <img src="image/Vector (Stroke2).png" alt="" class="stroke">
                        </a>
                    </div>
                    <img src="image/Group 329.png" alt="" class="phone_image">
                </div>
            </div>
        </div>

        <div id="temp">
            <div class="background_text">
                <div class="mask_group">
                    <div class="mask_group_box">
                        <div class="mask_group_box_position">
                            <div class="board_info_store">
                                <div class="info_store_column_1">
                                    <h1 class="store_title">О интернет-<br>магазине xwear</h1>
                                    <div class="store_subtitle">Команда XWEAR предоставляет услугу доставки только
                                        оригинальных
                                        товаров c <br>
                                        крупнейшего китайского маркетплейса Poizon, чтобы наши клиенты экономили более
                                        40%
                                        <br>
                                        на каждой покупке.
                                    </div>
                                    <div class="store_subtitle">Работаем без посредников, благодаря чему можем
                                        предоставлять
                                        лучшую цену. Быстрая, <br>
                                        бесплатная доставка. </div>
                                    <div class="store_subtitle">Сайт, на котором можно будет удобно оформить покупку, не
                                        скачивая китайское мобильное <br>
                                        приложение Poizon, с удобной фильтрацией огромного количества товаров, а так же
                                        с
                                        <br>
                                        возможностью сразу увидеть окончательную цену товара.
                                    </div>
                                </div>
                                <div class="info_store_column_2">
                                    <div class="info_store_column_2_box">
                                        <div class="column_2_string">
                                            <img src="image/Vector (Stroke).svg" alt="" class="icon_store">
                                            <div class="store_image_and_text">
                                                <div class="store_text_title">Бесплатная доставка <br>до России</div>
                                                <div class="store_text_subtitle">Доставим вам заказ абсолютно бесплатно
                                                    <br>до
                                                    России
                                                </div>
                                            </div>
                                        </div>
                                        <div class="column_2_string">
                                            <img src="image/Vector (Stroke) (1).svg" alt="" class="icon_store">
                                            <div class="store_image_and_text">
                                                <div class="store_text_title">мы Работаем без <br>посредников</div>
                                                <div class="store_text_subtitle">Между нами и клиентом нет <br>третьего
                                                    лишнего
                                                </div>
                                            </div>
                                        </div>
                                        <div class="column_2_string">
                                            <img src="image/Vector (Stroke) (2).svg" alt="" class="icon_store">
                                            <div class="store_image_and_text">
                                                <div class="store_text_title">простота в заказе и <br>использовании
                                                </div>
                                                <div class="store_text_subtitle">Для заказа с Poizon не нужно <br>
                                                    никаких приложений</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>


        <div class="container_for_blog">
            <div class="name_catalog">
                <p class="name_catalog_title">НАШ БЛОГ</p>
                <div class="more_goods">
                    <a href="catalog.php">
                            <div class="more_goods_text_arrow">
                                <p class="more_goods_text">больше товаров</p>
                                <img src="image/Vector (Stroke).jpg" alt="">
                            </div>
                        </a>
                    <div class="more_goods_separator"></div>
                </div>
            </div>
        </div>

        <div class="blog_content">
            <div class="blog_content_elem">
                <img src="image/Rectangle 49.png" alt="" class="blog_image">
                <div class="blog_content_title">Делаем скидки на всю женскую <br>
                    одежду осеннего сезона</div>
                <div class="blog_content_subtitle">Мы запускаем акцию. Готовься к осени с лета. На <br>
                    протяжении всего лета покупайте женские осенние <br>
                    вещи со скидками.</div>
                <div class="blog_content_info_and_date">
                    <a href="catalog.php" class="blog_content_ref">
                        <div class="blog_content_info">Узнать подробнее</div>
                    </a>
                    <div class="blog_content_date">19 мая 2021</div>
                </div>
            </div>
            <div class="blog_content_elem">
                <img src="image/Rectangle 49 (1).png" alt="" class="blog_image">
                <div class="blog_content_title">Джинсы для всех друзей. Скидки <br>
                    на большие покупки</div>
                <div class="blog_content_subtitle">Мы запускаем акцию. Готовься к осени с лета. На <br>
                    протяжении всего лета покупайте женские осенние <br>
                    вещи со скидками.</div>
                <div class="blog_content_info_and_date">
                    <a href="catalog.php" class="blog_content_ref">
                        <div class="blog_content_info">Узнать подробнее</div>
                    </a>
                    <div class="blog_content_date">7 августа 2024</div>
                </div>
            </div>
            <div class="blog_content_elem">
                <img src="image/Group 38.png" alt="" class="blog_image">
                <div class="blog_content_title">Делаем скидки на всю женскую <br>
                    одежду осеннего сезона</div>
                <div class="blog_content_subtitle">Мы запускаем акцию. Готовься к осени с лета. На <br>
                    протяжении всего лета покупайте женские осенние <br>
                    вещи со скидками.</div>
                <div class="blog_content_info_and_date">
                    <a href="catalog.php" class="blog_content_ref">
                        <div class="blog_content_info">Узнать подробнее</div>
                    </a>
                    <div class="blog_content_date">26 августа 2026</div>
                </div>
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
    </main>

    <?php include "footer.php"; ?>
</body>
</html>