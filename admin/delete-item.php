<?php 

require "../connect-db.php";

if(!$conn) echo 'lol';

$id_item = $_GET['id_item'] ?? "";

// $query_basket = mysqli_query($conn, "DELETE FROM `Basket` WHERE `id_item` = $id_item");
// $query_order = mysqli_query($conn, "DELETE FROM `item_order` WHERE `id_item` = $id_item");
// $query = mysqli_query($conn, "DELETE FROM `Item` WHERE `id_item` = $id_item");

$query = mysqli_query($conn, "UPDATE `Item` SET `status_item`='Удален' WHERE id_item = $id_item");

if($query){
    echo "<script>
            alert('Товар успешно удален');
            window.location.href = 'index.php?page=products';
        </script>";
}
?>