<?php
require "connect-db.php";
require __DIR__ . '/vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$email = trim($_POST['email'] ?? "");

if (empty($email)) {
    echo "<script>alert('Заполните поле email!'); 
            location.href='authReg.php';</script>";
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo "<script>alert('Не правильно введена почта!'); 
            location.href='authReg.php';</script>";
    exit;
}

$sql = "SELECT * FROM users WHERE email = '$email'";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) > 0) {
    $token = bin2hex(random_bytes(16)); 
    $expires = date("Y-m-d H:i:s", strtotime('+1 hour'));

    mysqli_query($conn, "UPDATE users SET reset_token = '$token', reset_token_expires = '$expires' WHERE email = '$email'");

    $mail = new PHPMailer(true); 

    try {
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'samathakimullin77@gmail.com'; 
        $mail->Password   = 'mzel avyc meda fqas';
        $mail->SMTPSecure = 'tls';
        $mail->Port       = 587;
        $mail->CharSet    = 'UTF-8';

        $mail->setFrom('samathakimullin77@gmail.com', 'ClothingStore');
        $mail->addAddress($email);

        $link = "http://StoreClothing/new_password.php?token=$token";

        $mail->isHTML(true);
        $mail->Subject = 'Сброс пароля';
        $mail->Body    = "Чтобы сменить пароль, жми сюда: <a href='$link'>$link</a>";

        $mail->send();
        echo "<script>alert('Письмо отправлено, проверьте почту'); location.href='authReg.php';</script>";

    } catch (Exception $e) {
        echo "Ошибка: {$mail->ErrorInfo}";
    }

} else {
    echo "<script>alert('Такой почты у нас нет!'); location.href='authReg.php';</script>";
}

?>