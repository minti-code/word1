<?php

require_once('project/connect.php')
?>
<!DOCTYPE html>
<html lang="ru">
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
?>  
<section class="sec1">
    <div class="bl1 text-center"> 
        <h3 class="text">СВАДЕБНОЕ ПЛАТЬЕ ВАШЕЙ МЕЧТЫ</h3>
        <a href="filtr_ctg.php?id=4"><button type="button" class="btn btn-dark kn k">Посмотреть все категории</button></a>
    </div>
</section>
<!-- Вывод новинок из бд -->
<section>
    <hr>
    <h3 class="text1 ">НАШИ НОВИНКИ</h3>
    <div class="container">
    <div class="row justify-content-center">
        <?php
        // Запрос на получение новинок
        $sql = "SELECT * FROM tovar WHERE DATE(added_date) >= DATE_SUB(CURDATE(), INTERVAL 30 DAY) ORDER BY added_date DESC";
        $result = $link->query($sql);

        // Проверка наличия результатов
        if ($result->num_rows > 0) {
            // Вывод данных для каждого товара
            while ($row = $result->fetch_assoc()) { ?>
                <div class="col-md-4 text-center blok mb-4 b1">
                    <img class="img-fluid img" src="<?php echo $row['img'] ?>" alt="">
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
                            <form action="edit_tovar.php" method="GET">
                                <input type="hidden" name="id" value="<?php echo $row['id_tovar']; ?>">
                                <button type="submit" class="btn btn-dark mt-2">Редактировать</button>
                            </form>
                        </div>
                        <?php }} ?>
                </div>
            <?php }
        } else {
            echo "Нет новинок товаров.";
        }
        ?>
    </div>
</div>

</section>
<!-- описание -->
<section id="onas" class=" sec2 text-center  mb-4">
    <div class="container">
    <div class="row justify-content-center">
    <div class="d-flex">
        <div class="bl2 ">
            <h3 class="text2 ">Коротко о нас</h3>
            <p class="text3">Любовь во всём!</p>
        </div>
        <div class="bl3 text-center">
            <p class="bl-t">Свадебный салон "Love & Lace" находится в г.Ростове-на-Дону, но за годы работы успел завоевать популярность среди невест далеко за пределами южного региона. Тщательно подобранный ассортимент, индивидуальный подход, демократичный ценовой диапазон позволяют удовлетворить запросы практически любой Невесты и подобрать для каждой девочки самое-самое лучшее платье, платье мечты. К нам регулярно прилетают невесты со всей России! Специально для тех, кто не может приехать к нам, мы осуществляем дистанционную примерку и доставку по всему миру!</p>
        </div>
    </div>
    </div>
    </div>
    <div>
        <img src="img/i1.jpeg" alt="" class="i">
        <img src="img/i2.jpeg" alt="" class="i">
        <img src="img/i3.jpeg" alt="" class="i">
        <img src="img/i4.jpeg" alt="" class="i">
        <img src="img/i5.jpeg" alt="" class="i">
        <img src="img/i6.jpeg" alt="" class="i">
        <img src="img/i7.jpeg" alt="" class="i">
        <img src="img/i8.jpeg" alt="" class="i">
    </div>

</section>
<hr>
<div class="container">
<div class="row justify-content-center">
    <h3 class="text4 text-center ">Мы очень любим Telegram! Вся актуальная информация о новинках, акциях, примерках в первую очередь публикуется в нем. Заходите @loveis_wedding.</h3>
</div>
</div>
<section class=" sec2 text-center ">
    <div class="d-flex justify-content-center mt-4">
        <img src="img/vk.png" alt="" class="i">
        <img src="img/pint.png" alt=""  class="i ">
        <img src="img/tg.png" alt=""  class="i ">
        <img src="img/watsap.png" alt=""  class="i ">
        <img src="img/ok.png" alt=""  class="i ">
    </div>
        <p class="text3">Следите за нами в соцсетях и приходите к нам на примерку</p>
        <p class="text5">пр.Буденновский, д 93, оф.302. Ростов-на-Дону </p>
        <p class="text5">Телефон: +7 863 309 0 333</p> 
        <p class="text5 fw-bold">Мы работаем ежедневно: с 10.00 до 19.00</p>
</section>

<?php
    include('footer.php');
?>  

<!-- скрипты -->
<script src="js/bootstrap.js"></script> 
<script src="js/bootstrap.bundle.min.js"></script> 
</body>
</html>
