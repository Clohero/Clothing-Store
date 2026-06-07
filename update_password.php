<?php
require "connect-db.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $token = mysqli_real_escape_string($conn, $_POST['token']);
    $new_password = $_POST['new_password']; 

    $sql = "UPDATE users SET 
            password_user = '$new_password', 
            reset_token = NULL, 
            reset_token_expires = NULL 
            WHERE reset_token = '$token'";

    if (mysqli_query($conn, $sql)) {

        if (mysqli_affected_rows($conn) > 0) {
            echo "<script>alert('Пароль успешно изменен! Теперь можно войти.'); location.href='authReg.php';</script>";
        } else {
            echo "<script>alert('Ошибка: ссылка больше не работает.'); location.href='authReg.php';</script>";
        }
    } else {
        echo "Ошибка базы данных: " . mysqli_error($conn);
    }
}
?>