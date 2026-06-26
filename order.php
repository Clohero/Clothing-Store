<?php

session_start();
require "connect-db.php";

$email = $_SESSION['user'];
$selected_items = $_POST['items'] ?? null;

var_dump($selected_items);

if (empty($selected_items)) {
    echo "<script>
        alert('Вы не выбрали товар');
        window.location.href = 'basket.php';
    </script>";
    exit;
}

$user_res = mysqli_query($conn, "SELECT id_user FROM Users WHERE email = '$email'");
$user = mysqli_fetch_assoc($user_res);
$user_id = $user['id_user'];

$date = date('Y-m-d H:i:s');
$total_price = 0;

$insert_order_query = "INSERT INTO Orders (id_user, total_price, create_date) VALUES ($user_id, 0, '$date')";

if (mysqli_query($conn, $insert_order_query)) {

    $order_id = mysqli_insert_id($conn);

    foreach ($selected_items as $item_id) {

        $item_id = (int) $item_id;

        $item_res = mysqli_query($conn, "SELECT price_item FROM Item WHERE id_item = $item_id");
        $item_data = mysqli_fetch_assoc($item_res);

        if ($item_data) {
            $price = $item_data['price_item'];
            $total_price += $price;

            mysqli_query($conn, "INSERT INTO item_order (id_order, id_item) VALUES ($order_id, $item_id)");

            mysqli_query($conn, "DELETE FROM basket WHERE id_user = $user_id AND id_item = $item_id");
        }
    }

    if ($total_price == '0') {
            echo "<script>
                alert('Заказ нельзя оформить, выберите товар');
                window.location.href = 'basket.php';
            </script>";
            exit;
        }

    mysqli_query($conn, "UPDATE Orders SET total_price = $total_price WHERE id_order = $order_id");

    echo "<script>
        alert('Заказ номер $order_id оформлен! Сумма: $total_price');
        window.location.href = 'basket.php';
    </script>";

} else {
    echo "Ошибка при создании заказа: ";
}


?>