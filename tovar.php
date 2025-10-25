
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/bootstrap.css">
    <link rel="stylesheet" href="css/style.css">
    <title>Love & Lace</title>
</head>
<body>
<?php
    include('header.php');
$id = $_GET['id'];
$sql = "SELECT * FROM tovar WHERE `id_tovar`= '$id'";
$result = mysqli_query($link, $sql) or die();


    while ($row = mysqli_fetch_assoc($result)){
        ?>
            <div class="row justify-content-center">
            <div class="col-md-6 d-flex mt-5">
                    <img class="img-fluid img" src="<?php echo $row['img'] ?>" alt="">
                    <div>
                        <p class="t1_1 fw-bold"><?php echo $row['name'] . "<br>"; ?></p>
                        <p class="t1_1"><?php echo $row['price'] . "<br>"; ?></p>
                        <p class="t1_2"><?php echo $row['discription'] . "<br>"; ?></p>
                    <div>
                        <?php
                            if (isset($_SESSION['id_user'])) {

                                $id_user = $_SESSION['id_user'];
                                $sql = "SELECT * FROM korzina
                                        INNER JOIN users ON korzina.id_user = users.id_user 
                                        INNER JOIN tovar ON tovar.id_tovar = korzina.id_tovar
                                        WHERE korzina.id_user = '$id_user' AND korzina.id_tovar = '$id'";
                                $result1 = mysqli_query($link, $sql) or die("Ошибка запроса: " . mysqli_error($link));
                                if ($result1->num_rows == 0) {
                                    ?>
                                    <form action="cart.php?id=<?php echo $row['id_tovar']; ?>" method="post" >
                                        <button type="submit" class="btn btn-outline-dark frm ert" name="add_to_cart" value="<?php echo $id; ?>">Добавить в корзину</button>
                                    </form>
                                    <?php
                                } else {
                                    ?>
                                    <form action="">
                                        <a href="basket.php">
                                            <button type="button" class="btn btn-outline-dark " name="add_to_cart" value="<?php echo $id; ?>">Перейти в корзину</button>
                                        </a>
                                    </form>
                                    <?php
                                }
                            }
                            ?>
                        </div>
                    </div>

                    <?php 
                    if (isset($_SESSION['prava'])){
                    if ($_SESSION['prava'] == "admin") { ?>
                        <div>
                            <form action="edit_tovar.php" method="POST">
                                <input type="hidden" name="id" value="<?php echo $row['id_tovar']; ?>">
                                <button type="submit" class="btn btn-dark mt-2">Редактировать</button>
                            </form>
                        </div>
                    <?php } }?>
                </div>
                
                        </div>
        <?php
    }

?>
<?php
include('footer.php')
?>
      <!-- скрипты -->
      <script src="js/bootstrap.js"></script>
    <script src="js/bootstrap.bundle.min.js"></script>

</body>
</html>
