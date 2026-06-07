<?php

require "../connect-db.php";

if(!$conn) echo 'lol';

$id_category = $_GET['id_category'] ?? "";

// $query_order = mysqli_query($conn, "DELETE FROM item_order WHERE id_item IN (SELECT id_item FROM Item WHERE id_category = $id_category)");
// $query_basket = mysqli_query($conn, "DELETE FROM Basket WHERE id_item IN (SELECT id_item FROM Item WHERE id_category = $id_category)");
// $query_item = mysqli_query($conn, "DELETE FROM `Item` WHERE `id_category` = $id_category");
// $query_category = mysqli_query($conn, "DELETE FROM `Categories` WHERE `id_category` = $id_category");

$query_category = mysqli_query($conn, "UPDATE `Categories` SET `status_category`='Удален' WHERE id_category = $id_category");

if($query_category){
    echo "<script>
            alert('Категория успешно удален');
            window.location.href = 'index.php?page=categories';
        </script>";
}
?>