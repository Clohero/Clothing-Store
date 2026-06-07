<?php
session_start();
require "connect-db.php";

$id = $_POST['id'] ?? '';
$surname = $_POST['surname'] ?? '';
$name = $_POST['name'] ?? '';
$email = $_POST['email'] ?? '';
$oldEmail = $_SESSION['user'];

if (isset($_POST['btnSave'])) {
    $checkQuery = mysqli_query($conn, "SELECT * FROM `users` WHERE email = '$email' AND email != '$oldEmail'");
    
    if (mysqli_num_rows($checkQuery) > 0) {
        echo "<script>alert('Пользователь с такой почтой уже существует!'); 
            location.href='profile.php';</script>";
        exit;
    }

    $update = mysqli_query($conn, "UPDATE `users` SET surname='$surname', name='$name', email='$email' WHERE id_user = '$id'");
    
    if ($update) {
        $_SESSION['user'] = $email;
        header('Location: profile.php');
    } else {
        echo "Ошибка БД: " . mysqli_error($conn);
    }
}

elseif (isset($_POST['btnDelete'])) {
    // mysqli_query($conn, "DELETE FROM Basket WHERE id_user = $id");
    // mysqli_query($conn, "DELETE FROM `users` WHERE id_user = '$id'");

    mysqli_query($conn, "UPDATE `Users` SET `status_user` = 'Удален'  WHERE id_user = '$id'");

    $_SESSION = array();
    session_destroy();
    header("Location: authReg.php");
}

elseif (isset($_POST['btnExit'])) {
    $_SESSION = array();
    session_destroy();
    header("Location: index.php");
}
?>
