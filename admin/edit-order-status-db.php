<?php
require "../connect-db.php";

if(!$conn) echo 'lol';

print_r($_POST);

$id_order = $_POST['id_order'] ?? "";
$status = $_POST['status'] ?? "";

$query = mysqli_query($conn, "UPDATE `orders` SET `status`='$status' WHERE id_order = $id_order");

if($query){
    echo "<script>
            alert('Статус успешно изменен');
            window.location.href = 'index.php?page=orders';
        </script>";
}
?>