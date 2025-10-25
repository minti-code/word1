<?php
// подключаемся к базе
require_once('connect.php');

// Обработка изменения статуса
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['order_fitting_id'], $_POST['status'])) {
    $orderIdd = intval($_POST['order_fitting_id']);
    $newStatusd = $_POST['status'];

    // Проверка на допустимый статус
    $validStatusesd = ['Обрабатывается', 'Доставляется', 'Отменен', 'Заказ выполнен'];
    if (in_array($newStatusd, $validStatusesd)) {
        $link->query("UPDATE orders_fitting SET status = '$newStatusd' WHERE id_fitting = $orderIdd");
        header("Location: ../manager.php"); // Перенаправление после изменения
        exit;
    }
    
}?>