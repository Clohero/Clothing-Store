<?php
/*
email:clohero@gmail.com | password:123 | role:user
email:admin@gmail.com | password:admin | role:admin
email:samathakimullin77@gmail.com | password:12345 | role:user

письмо на почту пока что не работает
*/
session_start();
require "connect-db.php";

if (isset($_POST['btnAuth'])) {

    $emailUser = trim($_POST['email'] ?? '');
    $passwordUser = trim($_POST['passwordUser'] ?? '');

    $values = [$emailUser, $passwordUser];
    foreach ($values as $value) {
        if (empty($value)) {
            echo "<script>alert('Заполните все поля!'); 
            location.href='authReg.php';</script>";
            exit;
        }
    }

    $queryUser = mysqli_query($conn, "SELECT * FROM users WHERE email='$emailUser' AND status_user='Активен'");


    if (mysqli_num_rows($queryUser) > 0) {
        $user = mysqli_fetch_assoc($queryUser);
        // if($user['status_user'] == 'Удален'){
            // echo "<script>alert('Этот аккаунт удален!'); 
            // location.href='authReg.php';</script>";
            // exit;
        // }
        if(!password_verify($passwordUser, $user['password_user'])){
            echo "<script>alert('Неверный пароль!'); 
            location.href='authReg.php';</script>";
            exit;
        }
        $_SESSION['user'] = $emailUser;
        $role = $user['role'] == 'admin' ? "admin" : "";
        header("Location: /$role");
        exit;
    } else {
        echo "<script>alert('Пользователь не найден!'); location.href='authReg.php';</script>";
        exit;
    }
} elseif (isset($_POST['btnReg'])) {

    $emailUser = trim($_POST['emailForm'] ?? '');
    $passwordUser = trim($_POST['passwordForm'] ?? '');
    $passwordCheck = trim($_POST['passwordCheckForm'] ?? '');

    if(mb_strlen($passwordUser) < 6){
        echo "<script>alert('Пароль должен быть больше или 6 символов включительно!'); 
            location.href='authReg.php';</script>";
            exit;
    }

    $values = [$emailUser, $passwordUser];
    foreach ($values as $value) {
        if (empty($value)) {
            echo "<script>alert('Заполните все поля!'); 
            location.href='authReg.php';</script>";
            exit;
        }
    }

    if (!filter_var($emailUser, FILTER_VALIDATE_EMAIL)) {
        echo "<script>alert('Не правильно введена почта!'); 
            location.href='authReg.php';</script>";
        exit;
    }

    if ($passwordUser !== $passwordCheck) {
        echo "<script>alert('Пароли не совпадают!'); location.href='authReg.php';</script>";
        exit;
    }

    $queryCheckEmail = mysqli_query($conn, "SELECT * FROM users WHERE email='$emailUser' AND status_user='Активен'");
    if (mysqli_num_rows($queryCheckEmail) > 0) {
        echo "<script>alert('Пользователь уже существует!'); 
            location.href='authReg.php';</script>";
        exit;
    }

    $password_hash = password_hash($passwordUser, PASSWORD_DEFAULT);
    

    $queryUser = mysqli_query($conn, "INSERT INTO users (surname, name, patronymic, email, password_user, status_user) VALUES ('', '', '', '$emailUser', '$password_hash', 'Активен')");
    if ($queryUser) {
        echo "<script>alert('Регистрация выполнена успешно, теперь войдите в аккаунт!'); 
        location.href='authReg.php';</script>";
        exit;
    }
} else {
    header('Location: authReg.php');
    exit;
}

?>