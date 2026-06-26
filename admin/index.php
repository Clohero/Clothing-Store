<?php
session_start();
require "../connect-db.php";
$page = $_GET['page'] ?? 'home';

$sql_item = "SELECT id_item, name_item, img_item, price_item, status_item FROM Item ";
$product = mysqli_query($conn, $sql_item);
$item_list = mysqli_fetch_all($product);

$sql_users = "SELECT * FROM Users ";
$users = mysqli_query($conn, $sql_users);
$user_list = mysqli_fetch_all($users, MYSQLI_ASSOC);
// print_r($user_list);

$sql_orders = "SELECT * FROM orders ";
$orders = mysqli_query($conn, $sql_orders);
$order_list = mysqli_fetch_all($orders, MYSQLI_ASSOC);

$sql_category = "SELECT * FROM Categories ";
$category = mysqli_query($conn, $sql_category);
$category_list = mysqli_fetch_all($category, MYSQLI_ASSOC);
// print_r($category_list);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../style/admin_panel.css">
    <title>Админ панель</title>
</head>

<body>
    <main>
        <div class="container_admin-panel">
            <div class="menu-cont">
                <div class="title-menu">
                    <h1>Админ Панель</h1>
                </div>
                <div class="panel-elems">
                    <div class="elems-box">
                        <a href="?page=products" class="<?= $page == 'products' ? 'p-elem-active' : 'p-elem' ?> ">
                            <p class="hs">Товары</p>
                        </a>
                        <a href="?page=users" class="<?= $page == 'users' ? 'p-elem-active' : 'p-elem' ?> ">
                            <p class="hs">Пользователи</p>
                        </a>
                        <a href="?page=orders" class="<?= $page == 'orders' ? 'p-elem-active' : 'p-elem' ?> ">
                            <p class="hs">Заказы</p>
                        </a>
                        <a href="?page=categories" class="<?= $page == 'categories' ? 'p-elem-active' : 'p-elem' ?> ">
                            <p class="hs">Категории</p>
                        </a>
                        <a href="?page=logout" class="<?= $page == 'logout' ? 'p-elem-active' : 'p-elem' ?> ">
                            <p class="hs">Выйти</p>
                        </a>
                    </div>
                </div>
            </div>
            <div class="interface-cont">
                <?php

                switch ($page) {
                    case 'products':
                        ?>
                        <div class="box-item">
                            <div class="title-admin-panel">
                                <h1>Товары</h1>
                                <a href="add-item.php" type="submit" class="btn">
                                    <p style="font-family: RF Dewi Expended;">Добавить товар</p>
                                    <img src="../image/Vector (Stroke2).png" alt="" class="stroke">
                                </a>
                            </div>
                            <div class="contents_catalog">
                                <?php foreach ($item_list as $item): ?>
                                    <a href="product_card.php?id_item=<?= $item[0] ?>" class="catalog_card">
                                        <div class="content_image">
                                            <img src="../<?= $item[2] ?>" alt="">
                                        </div>
                                        <p class="name_shoes"><?= $item[1] ?></p>
                                        <p class="cost_shoes">от <?= $item[3] ?> ₽</p>
                                        <?php if($item[4] == 'Активен'): ?>
                                            <p class="cost_shoes green"><?= $item[4] ?></p>
                                        <?php elseif($item[4] == 'Удален'): ?>
                                            <p class="cost_shoes red"><?= $item[4] ?></p>
                                        <?php endif; ?>
                                    </a>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <?php
                        break;
                    case 'users':
                        ?>
                        <div class="title-interface">
                            <div class="title-admin-panel us">
                                <h1>Пользователи</h1>
                            </div>
                            <table class="table">
                                <div class="thead">
                                    <tr>
                                        <th scope="col">id</th>
                                        <th scope="col">Почта</th>
                                        <!-- <th scope="col">Пароль</th> -->
                                        <th scope="col">Имя</th>
                                        <!-- <th scope="col">Фамилия</th> -->
                                        <th scope="col">Статус</th>
                                        <th scope="col">Роль</th>
                                        <th scope="col"></th>

                                    </tr>
                                </div>
                                <div class="tbody">
                                    <?php foreach ($user_list as $elem): ?>
                                        <tr>
                                            <th scope="col"><?= $elem['id_user'] ?></th>
                                            <th scope="col"><?= $elem['email'] ?></th>
                                            <th scope="col"><?= $elem['name'] ?></th>
                                            <?php if($elem['status_user'] == 'Удален'): ?>
                                                <th class="red" scope="col"><?= $elem['status_user'] ?></th>
                                            <?php elseif($elem['status_user'] == 'Активен'): ?>
                                                <th class="green" scope="col"><?= $elem['status_user'] ?></th>
                                            <?php endif; ?>
                                            <th scope="col"><?= $elem['role'] ?></th>
                                            <?php if ($elem['status_user'] != 'Удален' && $elem['role'] != 'admin'): ?>
                                                <th scope="col"><a class="btn-admin"
                                                        onclick="return confirm('Вы уверены, что хотите заблокировать этот аккаунт?');"
                                                        href="delete-user-db.php?id_user=<?= $elem['id_user'] ?>">Заблокировать</a></th>
                                            <?php elseif($elem['status_user'] == 'Удален'): ?>
                                                <th scope="col"><a class="btn-admin"
                                                        href="vostan-user-db.php?id_user=<?= $elem['id_user'] ?>">Восстановить</a></th>
                                            <?php endif; ?>
                                        </tr>
                                    <?php endforeach; ?>
                                </div>
                            </table>
                        </div>
                        <?php
                        break;

                    case 'orders':
                        ?>
                        <div class="title-interface">
                            <div class="title-admin-panel us">
                                <h1>Заказы</h1>
                            </div>

                            <table class="table">
                                <div class="thead">
                                    <tr>
                                        <th scope="col gen-tab">id</th>
                                        <th scope="col gen-tab">id пользователя</th>
                                        <th scope="col gen-tab">Цена</th>
                                        <th scope="col gen-tab">Статус</th>
                                        <th scope="col gen-tab"></th>
                                        <th>товары</th>
                                    </tr>
                                </div>
                                <div class="tbody">
                                    <?php foreach ($order_list as $elem): 
                                    $id_order = $elem['id_order'];
                                    
                                        $sql_item_orderr = mysqli_query($conn, "SELECT item.id_item, item.name_item FROM item_order 
                                                                                JOIN item on item_order.id_item = item.id_item
                                                                                WHERE id_order = $id_order");
                                        $order_items = mysqli_fetch_all($sql_item_orderr, MYSQLI_ASSOC);

                                        


                                        
                                        
                                    
                                        ?>
                                        <tr>
                                            <th scope="col"><?= $elem['id_order'] ?></th>
                                            <th scope="col"><?= $elem['id_user'] ?></th>
                                            <th scope="col"><?= $elem['total_price'] ?></th>
                                            <?php if ($elem['status'] == 'processing'): ?>
                                                <th scope="col">обработка</th>
                                            <?php elseif ($elem['status'] == 'approved'): ?>
                                                <th class="green" scope="col">одобренно</th>
                                            <?php elseif ($elem['status'] == 'rejected'): ?>
                                                <th class="red" scope="col">отклонено</th>
                                            <?php endif; ?>
                                            <th scope="col">
                                                <?php if ($elem['status'] == 'processing'): ?>
                                                    <form action="edit-order-status-db.php" method="POST">
                                                        <input type="hidden" name="id_order" value="<?= $elem['id_order'] ?>">
                                                        <select name="status" id="">
                                                            <option value="approved">Одобрить</option>
                                                            <option value="rejected">Отменить</option>
                                                        </select>
                                                        <button type="submit" class="btn-admin" style="border: none; cursor: pointer;">
                                                            Ок
                                                        </button>
                                                    </form>
                                                    <!-- <a class="btn-admin" href="">Изменить</a> -->
                                                <?php endif; ?>
                                            </th>
                                            <th>
                                                <?php 
                                                foreach($order_items as $itemm){
                                                    $ii = $itemm['name_item'];
                                                    echo("$ii /");
                                                }
                                                ?>
                                            </th>
                                        </tr>
                                        
                                    <?php endforeach; ?>
                                </div>
                            </table>
                            
                        </div>
                        <?php
                        break;

                    case 'categories':
                        ?>
                        <div class="title-interface">
                            <div class="title-admin-panel us">
                                <h1>Категории</h1>
                            </div>
                            <table class="table">
                                <div class="thead">
                                    <tr>
                                        <th scope="col">id</th>
                                        <th scope="col">Категория</th>
                                        <th scope="col">Статус</th>
                                        <th scope="col"></th>
                                    </tr>
                                </div>
                                <div class="tbody">
                                    <?php foreach ($category_list as $elem): ?>
                                        <tr>
                                            <th scope="col"><?= $elem['id_category'] ?></th>
                                            <th scope="col"><?= $elem['name_category'] ?></th>

                                            <?php if($elem['status_category'] == 'Удален'): ?>
                                                <th class="red" scope="col"><?= $elem['status_category'] ?></th>
                                            <?php elseif($elem['status_category'] == 'Активен'): ?>
                                                <th class="green" scope="col"><?= $elem['status_category'] ?></th>
                                            <?php endif; ?>
                                            <?php if ($elem['status_category'] != 'Удален'): ?>
                                                <th scope="col"><a class="btn-admin"
                                                        onclick="return confirm('Вы уверены, что хотите заблокировать эту категорию?');"
                                                        href="delete-category.php?id_category=<?= $elem['id_category'] ?>">Заблокировать</a></th>
                                            <?php elseif($elem['status_category'] == 'Удален'): ?>
                                                <th scope="col"><a class="btn-admin"
                                                        href="vostan-category.php?id_category=<?= $elem['id_category'] ?>">Восстановить</a></th>
                                            <?php endif; ?>
                                        </tr>
                                    <?php endforeach; ?>
                                </div>
                            </table>
                        </div>
                        <?php
                        break;

                    case 'logout':
                        $_SESSION = array();
                        session_destroy();
                        echo '<script>
                        let tigr = confirm("Действительно хотите выйти из фдмин панели?");
                        if(tigr == true){
                            window.location.href = "../index.php";
                        }   
                        </script>';
                        exit;

                    default:
                        ?>
                        <div class="">
                            <h1>Главная</h1>
                            <p class="cost_shoes">Выберите нужный пункт в меню</p>
                        </div>
                        <?php
                        break;
                }
                ?>
            </div>
        </div>
    </main>

</body>

</html>