<?php
require "../connect-db.php";

if (!$conn) die('Ошибка подключения');

$name = $_POST['name'] ?? "";
$price = $_POST['price'] ?? "";
$description = $_POST['description'] ?? "";
$category = $_POST['category'] ?? "";
$image = $_FILES['image']['name'] ?? "";

if (!empty($image)) {
    move_uploaded_file($_FILES["image"]["tmp_name"], "../image/" . $image);
}

$sql = "INSERT INTO `Item`(`name_item`, `price_item`, `description_item`, `id_category`, `img_item`) 
        VALUES ('$name','$price','$description', '$category','image/$image')";

$query = mysqli_query($conn, $sql);

if($query){
    echo "<script>
            alert('Товар успешно добавлен');
            window.location.href = 'index.php?page=products';
        </script>";
}else{
    echo "Ошибка";
}
?>