<?php 

require "../connect-db.php";

if(!$conn) echo 'lol';

$id_user = $_GET['id_user'] ?? "";

// $query_basket = mysqli_query($conn, "DELETE FROM `Basket` WHERE `id_user` = $id_user");
// $query_user = mysqli_query($conn, "DELETE FROM `Users` WHERE `id_user` = $id_user");

$query_user = mysqli_query($conn, "UPDATE `users` SET `status_user`='Активен' WHERE id_user = $id_user");

if($query_user){
    echo "<script>
            alert('Аккаунт успешно востановлен');
            window.location.href = 'index.php?page=users';
        </script>";
}
?>