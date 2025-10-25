<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/bootstrap.css">
    <link rel="stylesheet" href="css/style.css">
    <title>Корзина</title>
</head>
<body>
    

<?php
include('header.php');
?>
<?php
if (isset($_SESSION['id_user'])) {
    $id_user = $_SESSION['id_user'];
    $sql = "SELECT * FROM korzina 
            INNER JOIN users ON korzina.id_user = users.id_user 
            INNER JOIN tovar ON tovar.id_tovar = korzina.id_tovar
            WHERE korzina.id_user = '$id_user'";
    $result = mysqli_query($link, $sql) or die();
    $totalPrice = 0; // Инициализация переменной для общей стоимости

    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $productId = $row['id_tovar'];
            $quantity = (int)$row['quantity']; // Приведение к целому числу
            $price = (float)$row['price']; // Приведение к числу с плавающей запятой

            if (is_numeric($quantity) && is_numeric($price)) {
                $subtotal = $quantity * $price; // Расчет стоимости для текущего товара
                $totalPrice += $subtotal; // Добавляем к общей стоимости
            } else {
                echo "Ошибка в данных о количестве или цене товара.";
                continue;
            }
?>
            <div class="d-flex  m-5">
                <img class="img-fluid img" src="<?php echo $row['img'] ?>" alt="">
                    <div>
                        <p class="t1_1 fw-bold"><?php echo $row['name'] . "<br>"; ?></p>
                        <p class="t1_1"><?php echo $row['price'] . "<br>"; ?></p>
                        <p class="t1_2"><?php echo $row['discription'] . "<br>"; ?></p>
                    <div class="d-flex">
                    <form action="project/update_cart_pr.php" method="POST" style="display:inline;">
                        <input type="hidden" name="id_tovar" value="<?php echo $productId; ?>">
                        <button type="submit" name="action" value="decrease" class="btn btn-dark">-</button>
                        <span min= "1"><?php echo $quantity;?> </span>
                        <button type="submit" name="action" value="increase" class="btn btn-dark kn">+</button>
                    </form>

                    <form action="project/delete_pr.php" method="POST" style="display:inline;">
                        <div >
                            <input type="hidden" name="id_tovar" value="<?php echo $productId; ?>">
                            <button type="submit" class="btn btn-dark kn" name="remove">Удалить</button>
                        </div>
                    </form>
                    <form action="checkout.php" method="POST" style="display:inline;">
                        <button type="submit" class="btn btn-dark kn">Купить</button>
                    </form>
                    <form action="fitting.php" method="POST" style="display:inline;">
                        <button type="submit" class="btn btn-dark kn">Заказать примерку</button>
                    </form>
                    
                </div>
                <h5 class="t1_1 m-5">Итого: <?php echo $subtotal . "₽"; ?></h5>
                
            </div>
            </div>
<?php
$_SESSION['itog']=$subtotal ;
        }
    } else {
        echo " Корзина пуста";
        echo "<a href=\"filtr_ctg.php?id=4\" class=\"btn btn-dark kn m-4 name=\"submit\">Перейти к просмотру товаров </a>";
}
} else {
    echo "Пожалуйста, войдите в систему.";
}
?>
<?php
include('footer.php')
?>
</body>
</html>
