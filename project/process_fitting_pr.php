<?php
session_start();
require_once('connect.php');
// Проверка, авторизован ли пользователь
if (!isset($_SESSION['id_user'])) {
    echo "<script>alert('Вы не авторизованы!'); window.location.href='../login.php';</script>";
    exit();
}

// Получение данных о пользователе
$user_id = $_SESSION['id_user'];
$address = $_POST['address1']; // Адрес доставки


// Получение текущей даты и времени
$order_date = date('Y-m-d H:i:s');

// Запись данных заказа в таблицу orders
$sql = "INSERT INTO `orders_fitting`(`id_user`, `address`, `date`) VALUES ('$user_id','$address','$order_date')";

if ($link->query($sql) === TRUE) {
    // Получаем ID последнего заказа
    $order_id = $link->insert_id;
    
    // Переносим данные из корзины в таблицу с заказами
    $cart_query = "
        INSERT INTO order_fitting (id_order,  id_tovar, quantity)
        SELECT '$order_id', k.id_tovar, k.quantity 
        FROM korzina AS k
        WHERE k.id_user = '$user_id'
    ";

    // Проверяем, есть ли товары в корзине
    $check_cart_query = "SELECT COUNT(*) AS count FROM korzina WHERE id_user = '$user_id'";
    $check_result = $link->query($check_cart_query);
    $cart_data = $check_result->fetch_assoc();

    if ($cart_data['count'] > 0) {
        if ($link->query($cart_query) === TRUE) {
            // Удаление товаров из корзины
            $delete_cart_query = "DELETE FROM korzina WHERE id_user = '$user_id'";
            $link->query($delete_cart_query);
            echo "<script>alert(\"Заказ успешно оформлен! Номер Вашего заказа: $order_id\");</script>";
            echo "<script>window.location.href='../basket.php';</script>";
        } else {
            echo "<script>alert(\"Ошибка при переноса данных: " . htmlspecialchars($link->error) . "\");</script>";
        }
    } else {
        echo "<script>alert(\"Корзина пуста. Добавьте товары перед оформлением заказа.\");</script>";
    }
} else {
    echo "<script>alert(\"Ошибка при добавлении заказа: " . htmlspecialchars($link->error) . "\");</script>";
}
?>
