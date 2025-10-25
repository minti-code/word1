<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/bootstrap.css">
    <link rel="stylesheet" href="css/style.css">
    <title>Личный кабинет</title>
</head>
<body>
<?php
    require_once('project/connect.php');
    include('header.php')
    ?>
<section >
      <h1 class="m-4">Личный кабинет</h1>
      <?php
      
      
            if (isset($_SESSION['useremail'])){
              
              $email = $_SESSION['useremail'];
              $query = "SELECT * FROM `users` WHERE `email`= '{$email}'";
              $result = mysqli_query($link, $query) or die(mysqli_error());
              
              if (mysqli_num_rows($result)){

                $row = mysqli_fetch_assoc($result);
      ?>
   

</section>

<div class="container mt-5">


            <div class="card-body">
              <div class="d-flex">
                <div>
                <img class="img-fluid img" src="<?php echo $row['img'] ?>" alt="">
                <form action="edit_user.php" method="post" >
                <input type="hidden" name="id" value="<?php echo $row['id_user']; ?>">
                    <button type="submit" class="btn btn-outline-dark kn m-4" name="add_to_cart" >Редактировать</button>
                </form>
                </div>
                <div>
               
                <p class="card-text us_t fw-bold">ФИО: <?php echo htmlspecialchars($row['fio']); ?></p>                
                <p class="card-text us_t fw-bold">Ваш email: <?php echo htmlspecialchars($row['email']); ?></p>
                <p class="card-text us_t fw-bold">Ваш телефон: <?php echo htmlspecialchars($row['phone']); ?></p>
                <?php
        }
    }
  ?>
                </div>
                
              </div>

            </div>

    </div>
   
<?php
// ЗАКАЗЫ
// Получение заказов пользователя (например, по user_id)
$userId = $_SESSION ['id_user']; // Замените на ID текущего пользователя
$result = $link->query("SELECT * FROM orders WHERE id_user = $userId");
$orders = $result->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Мои заказы</title>
</head>
<body>
    <h1 class="m-4">Мои заказы</h1>
    <table class="table">
        <tr>
            <th>ID Заказа</th>

            <th>Адрес</th>
            <th>Статус</th>
            <th>Дата создания</th>
        </tr>
        <?php foreach ($orders as $order): ?>
            <tr>
                <td><?= $order['id_orders'] ?></td>
                <td><?= $order['address'] ?></td>
                <td><?= $order['status'] ?></td>
                <td><?= $order['date'] ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
<?php
include('footer.php')
?>
</body>
</html>
