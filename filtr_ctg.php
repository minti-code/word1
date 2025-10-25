<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/bootstrap.css">
    <link rel="stylesheet" href="css/style.css">
    <title>Категории</title>
</head>
<body>
<?php
    include('header.php');
    $ctg = $_GET['id'];
    if( $ctg != 4){
    $sql = "SELECT * FROM tovar WHERE `id_categorie`= '$ctg'";
    
    }else{
        $sql = "SELECT * FROM tovar ";
    }
    $result = mysqli_query($link, $sql) or die();
    ?>
    <a href="tovar.php"><img src="img/strelka1.png" alt=""  class="strelka"></a>
<div class="container"> 
<div class="row justify-content-center">
    <?php
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()){
            ?>

<div class="col-md-4 text-center blok mb-4">
                    <img class="img-fluid img1" src="<?php echo $row['img'] ?>" alt="">
                    <p class="t1 fw-bold"><?php echo $row['name'] . "<br>"; ?></p>
                    <p class="t1"><?php echo $row['price'] . "<br>"; ?></p>
                    <div>
                        <a href="tovar.php?id=<?php echo $row['id_tovar'] ?>" class="text_nazv">
                            <button type="button" class="btn btn-dark">Подробнее</button>
                        </a>
                    </div>
                    <?php 
                    if (isset($_SESSION['prava'])){
                    if ($_SESSION['prava'] == "admin") { ?>
                        <div>
                            <form action="edit_tovar.php" method="POST">
                                <input type="hidden" name="id" value="<?php echo $row['id_tovar']; ?>">
                                <button type="submit" class="btn btn-dark mt-4">Редактировать</button>
                            </form>
                        </div>
                        <?php }} ?>
                </div>
                 
            <?php
        }
    }
    
    ?>
</div>
</div>
<?php
    include('footer.php');
?>
</body>
</html>