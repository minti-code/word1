<?php

// подключаемся к базе
require_once('project/connect.php');
// Получение всех заказов
$result = $link->query("SELECT * FROM orders INNER JOIN order_produkt ON order_produkt.id_order=orders.id_orders 
                                             INNER JOIN tovar ON tovar.id_tovar = order_produkt.id_tovar
                                             INNER JOIN users ON users.id_user=orders.id_user");
$orders = $result->fetch_all(MYSQLI_ASSOC);

// Обработка изменения статуса
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['order_id'], $_POST['status'])) {
    $orderId = intval($_POST['order_id']);
    $newStatus = $_POST['status'];

    // Проверка на допустимый статус
    $validStatuses = ['Обрабатывается', 'Доставляется', 'Отменен', 'Заказ выполнен'];
    if (in_array($newStatus, $validStatuses)) {
        $link->query("UPDATE orders SET status = '$newStatus' WHERE id_orders = $orderId");
        header("Location: manager.php"); // Перенаправление после изменения
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="css/bootstrap.css">
    <link rel="stylesheet" href="css/style.css">
    <title>Панель менеджера</title>
</head>
<body>
    <?php
include('header.php')
?>
    <h1 class="ms-2">Панель менеджера</h1>
    <a href="add.php"><button type="submit" class="btn btn-dark ms-2">Добавить товары</button></a>
    <h2>Заказы</h2>
    <table class = "table">
        <tr>
            <th>ID Заказа</th>
            <th>ФИО</th>
            <th>Товары</th>
            <th>Статус</th>
            <th>Изменить статус</th>
        </tr>
        <?php foreach ($orders as $row): ?>
            <tr>
                <td><?= $row['id_orders'] ?></td>
                <td><?= $row['fio'] ?></td>
                <td><?= $row['name'] ?></td>
                <td><?= $row['status'] ?></td>
                <td>
                    <form method="POST">
                        <input type="hidden" name="order_id" value="<?= $row['id_orders'] ?>">
                        <div class="d-flex me-2">
                        <select name="status" class = "form-select">
                            <option value="">Выберите статус</option>
                            <option value="Обрабатывается">Обрабатывается</option>
                            <option value="Доставляется">Доставляется</option>
                            <option value="Отменен">Отменен</option>
                            <option value="Заказ выполнен">Заказ выполнен</option>
                        </select>
                        <button type="submit" class="btn btn-dark">Изменить</button>
                        </div>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
    <?php
    $resultd = $link->query("SELECT * FROM orders_fitting INNER JOIN order_fitting ON order_fitting.id_order=orders_fitting.id_fitting
                                             INNER JOIN tovar ON tovar.id_tovar = order_fitting.id_tovar
                                             INNER JOIN users ON users.id_user=orders_fitting.id_user");
$ordersd = $resultd->fetch_all(MYSQLI_ASSOC); 
?>
<h2 class="ms-2">Доставки</h2>
<table class = "table">
    <tr>
        <th>ID Доставки</th>
        <th>ФИО</th>
        <th>Товары</th>
        <th>Статус</th>
        <th>Изменить статус</th>
    </tr>
    <?php foreach ($ordersd as $row1): ?>
        <tr>
            <td><?= $row1['id_fitting'] ?></td>
            <td><?= $row1['fio'] ?></td>
            <td><?= $row1['name'] ?></td>
            <td><?= $row1['status'] ?></td>
            <td>
                <form action="project/status_pr.php" method="POST">
                    <input type="hidden" name="order_fitting_id" value="<?= $row1['id_fitting'] ?>">
                    <div class="d-flex me-2">
                    <select name="status" class = "form-select">
                        <option value="">Выберите статус</option>
                        <option value="Обрабатывается">Обрабатывается</option>
                        <option value="Доставляется">Доставляется</option>
                        <option value="Отменен">Отменен</option>
                        <option value="Заказ выполнен">Заказ выполнен</option>
                    </select>
                    <button type="submit" class="btn btn-dark">Изменить</button>
                    </div>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
</table>
<?php
include('footer.php')
?>
</body>
</html>




