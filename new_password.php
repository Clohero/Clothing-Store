<?php
session_start();
require "connect-db.php";

$token = $_GET['token'] ?? "";
$isValid = false;

if ($token) {
    $now = date("Y-m-d H:i:s");

    $sql = "SELECT id_user FROM users WHERE reset_token = '$token' AND reset_token_expires > '$now'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        $isValid = true;
    }
}

?>
<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <title>Password</title>
    <link rel="stylesheet" href="style/new_pass.css">
    <link rel="icon" type="image/x-icon" href="image/logoo.png">
</head>

<body>
    <main class="container_main">
        <div class="container">
            <!-- <div class="text_start">
                <p class="text_main">Главная</p>
                <p class="text_mid">/</p>
                <p class="text_main">Каталог товаров</p>
                <p class="text_mid">/</p>

            </div> -->
            <?php if ($isValid): ?>
                <div class="account_title">ВОССТАНОВЛЕНИЕ ПАРОЛЯ</div>
                <div class="container_form">
                    <form action="update_password.php" method="POST"">
                        <p class=" account_text">Вы забыли свой пароль, укажите новый и вы сможете войти на аккаунт по нему
                        </p>
                        <input type="hidden" name="token" value="<?= htmlspecialchars($token) ?>">

                        <div class="form_input_box">
                            <label class="from-label">Новый пароль:</label>
                            <input type="password" class="form-control" name="new_password" required>
                        </div>

                        <div class="btn_box" style="margin-top: 20px;">
                            <button type="submit" class="btn1">СОХРАНИТЬ</button>
                        </div>
                    </form>
                </div>
            <?php else: ?>
                <div class="account_title">ОШИБКА</div>
                <p>Ссылка устарела или неверна. Попробуйте еще раз.</p>
                <a href="authReg.php">Вернуться назад</a>
            <?php endif; ?>
        </div>
    </main>
</body>

</html>