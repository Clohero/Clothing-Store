<?php
session_start();
require "connect-db.php";

$id_item = $_POST['product_id'] ?? null;

if (!isset($_SESSION['user'])) {
    echo "<script>
        alert('Для начала войдите в аккаунт');
        window.location.href = 'catalog.php';
    </script>";
    exit;
}

$user_email = $_SESSION['user'];

$q = mysqli_query($conn, "SELECT id_user FROM Users WHERE email = '$user_email'");
$row = mysqli_fetch_assoc($q);
$user_id = $row['id_user'] ?? null;

$sql_check = mysqli_query(
    $conn,
    "SELECT id_item FROM Basket WHERE id_item = $id_item AND id_user = $user_id"
);

if (mysqli_num_rows($sql_check) > 0) {
    header('Location: basket.php');
    exit();
} else {
    mysqli_query(
        $conn,
        "INSERT INTO Basket (id_item, id_user) VALUES ($id_item, $user_id)"
    );

    header('Location: catalog.php');
    exit();
}