<?php

require "../connect-db.php";

if (!$conn)
    echo 'lol';

$id_item = $_GET['id_item'] ?? "";

// $query_basket = mysqli_query($conn, "DELETE FROM `Basket` WHERE `id_item` = $id_item");
// $query_order = mysqli_query($conn, "DELETE FROM `item_order` WHERE `id_item` = $id_item");
// $query = mysqli_query($conn, "DELETE FROM `Item` WHERE `id_item` = $id_item");

$aa = mysqli_query($conn, "SELECT * FROM item_order where id_item = $id_item");
$nums = mysqli_num_rows($aa);

if ($nums > 0) {
    echo "<script>
            alert('Товар присутствует в заказах, его нельзя удалить!');
            window.location.href = 'index.php?page=products';
        </script>";
} else {
    $query = mysqli_query($conn, "UPDATE `Item` SET `status_item`='Удален' WHERE id_item = $id_item");

    if ($query) {
        echo "<script>
            alert('Товар успешно удален');
            window.location.href = 'index.php?page=products';
        </script>";
    }
}

?>