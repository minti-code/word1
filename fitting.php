<?php
    include('header.php');
// Проверка, авторизован ли пользователь
if (!isset($_SESSION['id_user'])) {
    header("Location: login.php"); // редирект на страницу авторизации
    exit();
}

// Получение данных пользователя из БД
$user_id = $_SESSION['id_user'];
$query = "SELECT fio, phone, email FROM users where id_user = '$user_id'";
$result = $link->query($query);

// Проверка, была ли ошибка выполнения запроса
if ($result === false) {
    echo "Ошибка выполнения запроса: " . htmlspecialchars($link->error);
    exit();
}

// Проверка, есть ли данные пользователя
if ($result->num_rows > 0) {
    $userData = $result->fetch_assoc();
} else {
    echo "Ошибка получения данных пользователя.";
    exit();
}

?>
        <?php
        $subtotal= $_SESSION['itog'];

        ?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/bootstrap.css">
    <link rel="stylesheet" href="css/style.css">
    <title>Оформление доставки</title>

</head>
<body>
    <div class="row justify-content-center">
        <h1>Оформление доставки</h1>
        <form action="project/process_fitting_pr.php" method="post">
            <label class="form-label fw-bold " for="name">Имя:</label>
            <p><?php echo ($userData['fio']); ?></p>

            <label class="form-label fw-bold" for="phone">Телефон:</label>
            <p><?php echo ($userData['phone']); ?></p>

            <label for="email" class="fw-bold">E-mail:</label>
            <p><?php echo ($userData['email']); ?></p>

            <label for="email" class="fw-bold">Итог:</label>
            <p><?php echo  $subtotal . "₽"?></p>
            <div class=" col-4 mb-3">
                    <label class="form-label fw-bold" for="address">Адрес доставки:</label>
                    <input  class="form-control " type="text" id="address" name="address1" required>
            </div>

            <button type="submit" class="btn btn-outline-dark m-3 kn">Заказать примерку</button>
        </form>
    </div>    
    <?php
    include('footer.php');
    ?>
</body>
</html>




















