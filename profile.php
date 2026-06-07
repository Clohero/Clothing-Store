<?php
session_start();
require "connect-db.php";

if (!isset($_SESSION['user']) || $_SESSION['user'] === '') {
    header("Location: authReg.php");
    exit;
}

$email = $_SESSION['user'];

$query = mysqli_query($conn, "SELECT * FROM Users WHERE email = '$email'");

if (!$query || mysqli_num_rows($query) == 0) {
    echo "Пользователь не найден";
}
$users = mysqli_fetch_assoc($query);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style/style_account.css">
    <link rel="icon" type="image/x-icon" href="image/logoo.png">
    <title>Account</title>
</head>

<body>
<?php include "header.php"; ?>    
<main>
    <div class="container_main">

        <div class="text_start">
            <p class="text_main">Главная</p>
            <p class="text_mid">/</p>
            <p class="text_account">Личный кабинет</p>
        </div>
        <div class="account_title">ЛИЧНЫЙ КАБИНЕТ</div>
        <div class="box_registr">
            <div class="box_registr-for-form">
                <form action="profile-db.php" method="post">
                    <input type="hidden" name="id" value="<?= $users['id_user'] ?>">
                    <div class="form_input_box">
                        <div class="bro">
                            <label>Фамилия</label>
                            <input type="text" name="surname" value="<?= $users['surname'] ?>">
                        </div>
                    </div>
                    <div class="form_input_box">
                        <div class="bro">
                            <label>Имя</label>
                            <input type="text" name="name" value="<?= $users['name'] ?>">
                        </div>
                    </div>
                    <div class="form_input_box">
                        <div class="bro">
                            <label>Email</label>
                            <input type="email" name="email" value="<?= $users['email'] ?>">
                        </div>
                    </div>
                    <div class="btn_box">
                        <button type="submit" name="btnSave">сохранить</button>
                        <button type="submit" name="btnDelete">удалить профиль</button>
                        <button type="submit" name="btnExit">выйти</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</main>

<?php include "footer.php"; ?>

</body>
</html>