<?php
session_start();
require "connect-db.php";

if (!$conn) {
    echo "нет подключения";
} else {
    $good = mysqli_query($conn, "SELECT * FROM basket;");

    $basket_count = mysqli_num_rows($good);
}

?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style/reg_o.css">
    <link rel="icon" type="image/x-icon" href="image/logoo.png">
    <style>
        .menu_icon {
            display: flex;
            align-items: center;
        }

        .count-basket {
            display: flex;
            text-decoration: none;
        }

        .count-num {
            background-color: #49D0FF;
            height: 20px;
            width: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 100%;
            color: white;
            font-size: 14px;
            font-weight: 600;
        }

        .menu {
            color: white;
        }
    </style>
    <title>Registration</title>
</head>

<body>
    <header class="header_menu">
        <div class="container_header">
            <a href="index.php"><img src="image/Group 1 (1).png" alt=""></a>

            <div class="menu_info">
                <div class="info_elem">
                    <a class="count-basket menu" href="index.php">Главная</a>
                </div>
                <div class="info_elem">
                    <p>Обувь</p>
                </div>
                <div class="info_elem">
                    <a class="count-basket menu" href="catalog.php">Каталог</a>
                </div>
                <div class="info_elem">
                    <a class="count-basket menu" href="basket.php">Корзина</a>

                </div>
                <div class="info_elem">
                    <p>Расчет стоимости</p>
                </div>
                <div class="info_elem">
                    <p>Информация</p>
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

    <main>
        <div class="container_main">
            <div class="text_start">
                <p class="text_main">Главная</p>
                <p class="text_mid">/</p>
                <p class="text_account">Личный кабинет</p>
            </div>
            <div class="account_title">АККАУНТ</div>
            <div class="box_registr">
                <div class="box_registr_left">
                    <div class="text_sign_in">Войти</div>
                    <form action="authReg-db.php" method="POST">
                        <div class="from_for_gap">
                            <div class="form_input_box">
                                <label for="email" class="from-label">Email адрес:</label>
                                <input type="email" class="form-control" id="login-email" name="email" placeholder=""
                                    required>
                            </div>
                            <div class="form_input_box">
                                <label for="passwordUser" class="from-label">Пароль:</label>
                                <input type="password" class="form-control" id="password" name="passwordUser" required>
                            </div>
                            <div class="str_remember">
                                <div class="checkbox_str">
                                    <input type="checkbox" name="member-me" id="">
                                    <p class="remember_me">Запомнить меня</p>
                                </div>
                                <!-- ijfnisdndsnod -->
                                <a href="" id="open-modal" class="remember_password">Забыли пароль?</a>
                            </div>
                        </div>
                        <div class="btn_box">
                            <button type="submit" class="btn1" name="btnAuth">войти</button>
                        </div>
                    </form>
                </div>
                <div class="box_registr_right">
                    <div class="text_sign_in">Регистрация</div>
                    <form action="authReg-db.php" method="post">
                        <div class="from_for_gap">
                            <div class="form_input_box">
                                <label for="emailForm" class="from-label">Email адрес:</label>
                                <input type="email" class="form-control" id="reg-email" name="emailForm" required>
                            </div>
                            <div class="form_input_box">
                                <label for="password" class="from-label">Пароль:</label>
                                <input type="password" class="form-control" id="passwordForm" name="passwordForm" minlength="6" required>
                            </div>
                            <div class="form_input_box">
                                <label for="repeat-password" class="from-label">Повторите пароль:</label>
                                <input type="password" class="form-control" id="passwordCheckForm" name="passwordCheckForm" minlength="6" required>
                            </div>

                        </div>
                        <div class="btn_box">
                            <button type="submit" class="btn2" name="btnReg">зарегестрироваться</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="modal" id="modal">
            <div class="modal-content">
                <div class="modal-title">
                    <div class="text_sign_in">Восстановление</div>
                    <p>Введите почту, чтобы изменить пароль</p>
                </div>

                <form action="email.php" method="POST" class="modal-form">
                    <div class="form_input_box">
                        <label for="email" class="from-label">Email адрес:</label>
                        <input type="email" class="form-control" id="lol-email" name="email" required>
                    </div>
                    <button type="submit" class="btn3">отправить</button>
                </form>

                <a href="#" id="close-modal" class="modal-close-link">Закрыть окно</a>
            </div>
        </div>
    </main>

    <?php include "footer.php"; ?>

</body>
<script>
    const open = document.getElementById('open-modal');
    const modal = document.querySelector('.modal');
    const close = document.getElementById('close-modal');

    const openModal = (e) => {
        e.preventDefault();
        modal.classList.add('active');
    }

    const closeModal = (e) => {
        e.preventDefault();
        modal.classList.remove('active');
    }

    open.addEventListener('click', openModal);
    close.addEventListener('click', closeModal);
</script>

</html>