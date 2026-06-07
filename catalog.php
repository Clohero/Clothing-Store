<?php
session_start();
require "connect-db.php";

$sort = $_GET['sort'] ?? "";
$category_id = $_GET['category'] ?? "";
$search = $_GET['query'] ?? "";

$user = $_SESSION['user'] ?? null;
$user_id = null;

if ($user) {
    $query = mysqli_query($conn, "SELECT id_user FROM Users WHERE email = '$user'");
    $row = mysqli_fetch_assoc($query);

    if ($row) {
        $user_id = $row['id_user'];
    }
}
$basket_count = 0;

if ($user_id !== null) {
    $good = mysqli_query($conn, "SELECT * FROM basket where id_user = $user_id;");
    $basket_count = mysqli_num_rows($good);
}

$sql = "SELECT id_item, name_item, img_item, price_item, COUNT(*) AS count_item 
        FROM Item 
        WHERE 1 and status_item = 'Активен'";

if (!empty($search)) {
    $sql .= " AND name_item LIKE '%$search%'";
}

if (!empty($category_id)) {
    $sql .= " AND id_category = '$category_id'";
}

$sql .= " GROUP BY id_item";

if ($sort == "asc") {
    $sql .= " ORDER BY price_item ASC";
} elseif ($sort == "desc") {
    $sql .= " ORDER BY price_item DESC";
}

$product = mysqli_query($conn, $sql);
$item_list = mysqli_fetch_all($product);

$count = 0;
foreach ($item_list as $item) {
    $count += $item[4];
}

$category_query = mysqli_query($conn, "SELECT * FROM Categories");
$category_list = mysqli_fetch_all($category_query);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style/catalog_style.css">
    <link rel="icon" type="image/x-icon" href="image/logoo.png">
    <title>Catalog</title>
</head>


<body>

    <header class="header_menu">
        <div class="container_header">
            <a href="index.php"><img src="image/Group 1 (1).png" alt=""></a>

            <div class="menu_icon">
                <div class="icons">
                    <div class="search-box">
                        <form class="search" action="" method="get">
                            <input type="text" name="query" placeholder="Название товара?" class="search-input">
                            <button type="submit" class="search-button"><img src="image/Vector (Stroke).png"
                                    alt=""></button>
                        </form>
                    </div>

                    <img src="image/Vector (Stroke) (1).png" alt="">
                    <a href="authReg.php"><img src="image/Vector (Stroke) (2).png" alt=""></a>
                    <a class="count-basket" href="basket.php"><img src="image/Group 7.png" alt=""></a>
                </div>
                <?php if (isset($_SESSION['user'])): ?>
                    <div class="count-num"><?= $basket_count ?></div>
                <?php endif; ?>
            </div>
        </div>
    </header>

    <main>
        <div class="container_main">
            <div class="text_start">
                <p class="text_main">Главная</p>
                <p class="text_mid">/</p>
                <p class="text_main">Каталог товаров</p>
                <p class="text_mid">/</p>
                <?php if($category_id == 1): ?>
                                    <div class="text_account">Обувь</div>
                                <?php elseif($category_id == 2): ?>
                                    <div class="text_account">Одежда</div>
                                <?php elseif($category_id == 3): ?>
                                    <div class="text_account">Аксессуары</div>
                                <?php elseif($category_id == "" or $category_id == 0 or empty($category_id)): ?>
                                    <div class="text_account">Все категории</div>
                                <?php endif; ?>
            </div>

            <div class="container_parametr_and_content">
                <div class="left_parametrs">

                    <form action="" method="GET" class="category">
                        <select class="box category-select" name="category" onchange="this.form.submit()">
                            <option class="all-cat" value="0" <?php if (isset($_GET['category']) && $_GET['category'] == 0) {
                                echo "selected";
                            } ?>>Все категории</option>
                            <?php foreach ($category_list as $category) { ?>
                                <option class="box-container" value="<?= $category[0] ?>" <?php if (isset($_GET['category']) && $_GET['category'] == $category[0]) {
                                    echo "selected";
                                } ?>>
                                    <?= $category[1] ?>
                                </option>
                            <?php } ?>
                        </select>
                    </form>

                    <div class="box filter-price">
                        <div class="elem-general-and-arrow">
                            <div class="elem-title general">Фильтр по цене</div>
                            <div class="class-container" id="toggleArrowBtnPrice">
                                <img src="image/Arrow 1(2).png" alt="" id="arrowSymbolPrice">
                            </div>

                        </div>

                        <div class="price" id="PriceFilter">
                            <div class="inputs">
                                <input type="number" id="min" value="10" placeholder="₽">
                                <span>-</span>
                                <input type="number" id="max" value="1000">
                            </div>

                            <div class="slider">
                                <div class="track"></div>
                                <div class="range" id="range"></div>

                                <input type="range" id="minRange" min="0" max="2000" value="10">
                                <input type="range" id="maxRange" min="0" max="2000" value="1000">
                            </div>
                        </div>
                    </div>

                    <?php if ($category_id == 1): ?>
                        <div class="box sizes">
                            <div class="elem-general-and-arrow">
                                <div class="elem-title general">размеры (EU)</div>
                                <div class="class-container" id="toggleArrowBtn">
                                    <img src="image/Arrow 1(2).png" alt="" class="arrow" id="arrowSymbol">
                                </div>
                            </div>

                            <div class="sixe-grid-wrapper" id="sizeGridWrapper">
                                <div class="grid_container">
                                    <div class="size-grid">
                                        <div class="size-card">36</div>
                                        <div class="size-card">36,5</div>
                                        <div class="size-card">37</div>
                                        <div class="size-card">37,5</div>
                                        <div class="size-card">38</div>
                                        <div class="size-card">38,5</div>
                                        <div class="size-card">39</div>
                                        <div class="size-card">39,5</div>
                                        <div class="size-card">40</div>
                                        <div class="size-card">41</div>
                                        <div class="size-card">41,5</div>
                                        <div class="size-card">42</div>
                                        <div class="size-card">42,5</div>
                                        <div class="size-card">43</div>
                                        <div class="size-card">43,5</div>
                                        <div class="size-card">44</div>
                                        <div class="size-card">44,5</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>


                    <div class="box brand">
                        <div class="elem-general-and-arrow">
                            <div class="elem-title general">Бренды</div>
                            <div class="class-container" id="toggleArrowBtn-brand">
                                <img src="image/Arrow 1(2).png" alt="" id="arrowSymbolBtn">
                            </div>
                        </div>
                        <div class="box-container" id="brandList">
                            <div class="box-container-left">
                                <input type="checkbox" class="checkbox">
                                <p class="text-checbox">Adidas</p>
                            </div>
                            <div class="box-container-left">
                                <input type="checkbox" class="checkbox">
                                <p class="text-checbox">Ammity</p>
                            </div>
                            <div class="box-container-left">
                                <input type="checkbox" class="checkbox">
                                <p class="text-checbox">AppleGate</p>
                            </div>
                            <div class="box-container-left">
                                <input type="checkbox" class="checkbox">
                                <p class="text-checbox">Basic Fitness</p>
                            </div>
                            <div class="box-container-left">
                                <input type="checkbox" class="checkbox">
                                <p class="text-checbox">BH Fitness</p>
                            </div>
                            <div class="box-container-left">
                                <input type="checkbox" class="checkbox">
                                <p class="text-checbox">Body Craft</p>
                            </div>
                            <div class="box-container-left">
                                <input type="checkbox" class="checkbox">
                                <p class="text-checbox">Bronze Gym</p>
                            </div>
                        </div>
                    </div>

                    <div class="box model">
                        <div class="elem-general-and-arrow">
                            <div class="elem-title general">Модель</div>
                            <div class="class-container" id="toggleArrowBtn-model">
                                <img src="image/Arrow 1(2).png" alt="" id="arrowSymbolModel">
                            </div>

                        </div>
                        <div class="box-container" id="modelList">
                            <div class="box-container-left">
                                <input type="checkbox" class="checkbox">
                                <p class="text-checbox">Air Force 1 High</p>
                            </div>
                            <div class="box-container-left">
                                <input type="checkbox" class="checkbox">
                                <p class="text-checbox">Air Force 1 Low</p>
                            </div>
                            <div class="box-container-left">
                                <input type="checkbox" class="checkbox">
                                <p class="text-checbox">Air Force 1 Mid</p>
                            </div>
                            <div class="box-container-left">
                                <input type="checkbox" class="checkbox">
                                <p class="text-checbox">Air Humara</p>
                            </div>
                            <div class="box-container-left">
                                <input type="checkbox" class="checkbox">
                                <p class="text-checbox">Air Jordan 1 Acclimate</p>
                            </div>
                            <div class="box-container-left">
                                <input type="checkbox" class="checkbox">
                                <p class="text-checbox">Air Jordan 1 AJKO</p>
                            </div>
                            <div class="box-container-left">
                                <input type="checkbox" class="checkbox">
                                <p class="text-checbox">Air Jordan 1 High</p>
                            </div>
                        </div>
                    </div>

                    <div class="box color">
                        <div class="elem-general-and-arrow">
                            <div class="elem-title general">цвет</div>
                            <div class="class-container" id="toggleArrowBtnColor">
                                <img src="image/Arrow 1(2).png" alt="" class="arrow" id="arrowSymbol-Color">
                            </div>
                        </div>
                        <div class="grid_container-color" id="sizeGridWrapperColor">
                            <div class="color-grid">

                                <div class="color-card">
                                    <img src="image/Group 346.png" alt="">
                                    <p>Multicolor</p>
                                </div>
                                <div class="color-card">
                                    <div class="color-el" id="gray"></div>
                                    <p>Серый</p>
                                </div>
                                <div class="color-card">
                                    <div class="color-el" id="white"></div>
                                    <p>Белый</p>
                                </div>

                                <div class="color-card">
                                    <div class="color-el" id="blue1"></div>
                                    <p>Синий</p>
                                </div>
                                <div class="color-card">
                                    <div class="color-el" id="blue2"></div>
                                    <p>Голубой</p>
                                </div>
                                <div class="color-card">
                                    <div class="color-el" id="yellow"></div>
                                    <p>Желтый</p>
                                </div>

                                <div class="color-card">
                                    <div class="color-el" id="green"></div>
                                    <p>Зеленый</p>
                                </div>
                                <div class="color-card">
                                    <div class="color-el" id="brown"></div>
                                    <p>Коричневый</p>
                                </div>
                                <div class="color-card">
                                    <div class="color-el" id="red"></div>
                                    <p>Красный</p>
                                </div>

                                <div class="color-card">
                                    <div class="color-el" id="orange"></div>
                                    <p>Оранжевый</p>
                                </div>
                                <div class="color-card">
                                    <div class="color-el" id="beige"></div>
                                    <p>Бежевый</p>
                                </div>
                                <div class="color-card">
                                    <div class="color-el" id="burgundy"></div>
                                    <p>Бордовый</p>
                                </div>

                                <div class="color-card">
                                    <div class="color-el" id="cream"></div>
                                    <p>Кремовый</p>
                                </div>
                                <div class="color-card">
                                    <div class="color-el" id="milked"></div>
                                    <p>Молочный</p>
                                </div>
                                <div class="color-card">
                                    <div class="color-el" id="violet"></div>
                                    <p>Фиолетовый</p>
                                </div>

                                <div class="color-card">
                                    <div class="color-el" id="black"></div>
                                    <p>Черный</p>
                                </div>
                                <div class="color-card">
                                    <div class="color-el" id="pink"></div>
                                    <p>Розовый</p>
                                </div>

                            </div>
                        </div>
                    </div>

                    <div class="box button">
                        <button class="btn drop">
                            <a class="cross-and-drop" href="?sort=0">
                                <img src="image/Vector.svg" alt="">
                                <p class="elem-title general drop-text">сбросить все фильтры</p>
                            </a>
                        </button>
                    </div>

                    <div class="box sport-clothing">
                        <p class="text-sport">СПОРТИВНАЯ ОДЕЖДА</p>
                        <a href="" class="sport-ref">
                            <p class="sport-ref-text">ПЕРЕЙТИ</p>
                            <div class="line-ref"></div>
                        </a>
                    </div>
                </div>
                <div class="right_contents">
                    <div class="title-and-sort">
                        <div class="title-and-count">
                                <?php if($category_id == 1): ?>
                                    <div class="title-product">ОБУВЬ</div>
                                <?php elseif($category_id == 2): ?>
                                    <div class="title-product">ОДЕЖДА</div>
                                <?php elseif($category_id == 3): ?>
                                    <div class="title-product">АКСЕССУАРЫ</div>
                                <?php elseif($category_id == "" or $category_id == 0 or empty($category_id)): ?>
                                    <div class="title-product">ВСЕ КАТЕГОРИИ</div>
                                <?php endif; ?>
                            <div class="count"><?= $count ?> товаров</div>
                        </div>

                        <form method="GET" class="sort">
                            <label>Сортировать</label>
                            <select class="sort-select" name="sort" onchange="this.form.submit()">
                                <option value="0">Без сортировки</option>
                                <option value="asc" <?= $sort == "asc" ? "selected" : "" ?>>От дешевых к дорогим</option>
                                <option value="desc" <?= $sort == "desc" ? "selected" : "" ?>>От дорогих к дешевым</option>
                            </select>
                        </form>

                    </div>
                    <!-- <div class="general-contents"> -->
                    <div class="contents_catalog">
                        <?php foreach ($item_list as $item): ?>
                            <a href="product_card.php?id_item=<?= $item[0] ?>" class="catalog_card">
                                <div class="content_image">
                                    <img src="image/Vector (5).png" alt="" class="star_image">
                                    <img src="<?= $item[2] ?>" alt="" class="shoes">
                                </div>
                                <p class="name_shoes"><?= $item[1] ?></p>
                                <p class="cost_shoes">от <?= $item[3] ?> ₽</p>
                            </a>
                        <?php endforeach; ?>
                    </div>

                    <div class="pagination-number">
                        <div class="pagination-number-box">
                            <img src="image/strelka1.png" alt="">
                            <div class="numbers">
                                <div class="active">1</div>
                                <div class="">2</div>
                                <div class="">3</div>
                                <div class="">4</div>
                                <div class="">5</div>
                                <div class="">...</div>
                                <div class="">124</div>
                            </div>
                            <img src="image/strelka2.png" alt="">
                        </div>
                    </div>

                </div>

            </div>
        </div>

    </main>
    <?php include "footer.php"; ?>


    <script>
        const minRange = document.getElementById('minRange');
        const maxRange = document.getElementById('maxRange');
        const minInput = document.getElementById('min');
        const maxInput = document.getElementById('max');
        const range = document.getElementById('range');

        function update() {
            let min = +minRange.value;
            let max = +maxRange.value;

            range.style.left = (min / minRange.max) * 100 + '%';
            range.style.width = ((max - min) / minRange.max) * 100 + '%';

            minInput.value = min;
            maxInput.value = max;
        }

        minRange.oninput = update;
        maxRange.oninput = update;

        update();

        //пеца
        const togglePriceBtn = document.getElementById("toggleArrowBtnPrice");
        const priceFilter = document.getElementById("PriceFilter");
        const priceArrow = document.getElementById("arrowSymbolPrice");

        togglePriceBtn.addEventListener("click", () => {
            priceFilter.classList.toggle("open");
            priceArrow.classList.toggle("openArrow");
        });

        //размеры
        const toggleBtn = document.getElementById("toggleArrowBtn");
        const sizeWrapper = document.getElementById("sizeGridWrapper");
        const arrow = document.getElementById("arrowSymbol");

        toggleBtn.addEventListener("click", () => {
            sizeWrapper.classList.toggle("open");
            arrow.classList.toggle("openArrow");
        });

        //брэнды
        const toggleBrandBtn = document.getElementById("toggleArrowBtn-brand");
        const brandList = document.getElementById("brandList");
        const brandArrow = document.getElementById("arrowSymbolBtn");

        toggleBrandBtn.addEventListener("click", () => {
            brandList.classList.toggle("open");
            brandArrow.classList.toggle("openArrow");
        });

        //модел
        const toggleModelBtn = document.getElementById("toggleArrowBtn-model");
        const modelList = document.getElementById("modelList");
        const modelArrow = document.getElementById("arrowSymbolModel");

        toggleModelBtn.addEventListener("click", () => {
            modelList.classList.toggle("open");
            modelArrow.classList.toggle("openArrow");
        });

        //цвет
        const toggleBtnColor = document.getElementById("toggleArrowBtnColor");
        const sizeWrapperColor = document.getElementById("sizeGridWrapperColor");
        const arrowColor = document.getElementById("arrowSymbol-Color");

        toggleBtnColor.addEventListener("click", () => {
            sizeWrapperColor.classList.toggle("open");
            arrowColor.classList.toggle("openArrow");
        });
    </script>

</body>

</html>