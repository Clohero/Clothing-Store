<?php

require "../connect-db.php";

if(!$conn) echo 'lol';

$id_category = $_GET['id_category'] ?? "";

$query_category = mysqli_query($conn, "UPDATE `Categories` SET `status_category`='Активен' WHERE id_category = $id_category");

if($query_category){
    echo "<script>
            alert('Категория успешно востановлен');
            window.location.href = 'index.php?page=categories';
        </script>";
}
?>