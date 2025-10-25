<?php
session_start();
require_once('connect.php');

if (isset($_POST['id_tovar']) && isset($_POST['action'])) {
    $productId = $_POST['id_tovar'];
    $action = $_POST['action'];
    $id_user = $_SESSION['id_user'];

    // Получаем текущее количество продукта
    $result = mysqli_query($link, "SELECT quantity FROM korzina WHERE id_tovar = '$productId' AND id_user = '$id_user'");
    $row = mysqli_fetch_assoc($result);
    $quantity = $row['quantity'];

    if ($action === 'increase') {
        $quantity++;
    } elseif ($action === 'decrease' && $quantity > 1) {
        $quantity--;
    }

    // Обновляем количество в корзине
    $updateQuery = "UPDATE korzina SET quantity = '$quantity' WHERE id_tovar = '$productId' AND id_user = '$id_user'";
    mysqli_query($link, $updateQuery);

    header("Location: ../basket.php"); // Перенаправляем обратно на страницу корзины
    exit();
} else {
    die('Некорректные данные.');
}
?>