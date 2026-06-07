<?php
require "../connect-db.php";

if (!$conn) echo 'lol';

// print_r($_POST);

$id_item = $_POST['id'] ?? "";
$name = $_POST['name'] ?? "";
$price= $_POST['price'] ?? "";
$description = $_POST['description'] ?? "";
$category = $_POST['category'] ?? "";

$update = mysqli_query($conn, "UPDATE `Item` SET `name_item`='$name',`price_item`='$price',`description_item`='$description',`id_category`= $category WHERE id_item = $id_item");

if($update){
    echo "<script>
            alert('Товар успешно обновлен');
            window.location.href = 'product_card.php?id_item=$id_item';
        </script>";
}

?>