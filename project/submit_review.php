<?php
require_once('connect.php');


// Получение данных из формы
$name = $_POST['name'];
$review = $_POST['review'];

// Подготовка и выполнение SQL-запроса

$sql = "INSERT INTO `reviews`( `name`, `review`) VALUES ('$name','$review')";
if($link-> query($sql)===true) {
    echo "<script>alert(\"Отзыв успешно отправлен"."\");</script>";
    echo "<script>window.location.href='../reviews.php'</script>";
}
else{
    echo "<script>alert(\"Что-то пошло не так!"."\");</script>";
    echo "<script>window.location.href='../reviews.php'</script>";
}
?>
