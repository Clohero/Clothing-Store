<?php 
session_start();
require "connect-db.php";

$email = $_SESSION['user'] ?? "";

$id_item = isset($_GET['product_id']) ? intval($_GET['product_id']) : 0;

if ($email && $id_item > 0) {
    $user_res = mysqli_query($conn, "SELECT id_user FROM Users WHERE email = '$email'");
    $user_row = mysqli_fetch_assoc($user_res);

    if ($user_row) {
        $user_id = $user_row['id_user'];

        $sql = "DELETE FROM basket WHERE id_item = $id_item AND id_user = $user_id";
        
        if (mysqli_query($conn, $sql)) {
            header('Location: basket.php?success=1');
            exit();
        } else {
            echo "Ошибка БД: " . mysqli_error($conn);
        }
    }
}

header('Location: basket.php');
exit();