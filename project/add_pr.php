<?php
// стартуем сессию
session_start();
// подключаемся к базе
require_once('connect.php');
if (isset($_POST['productName']) && isset($_POST['productopis']) && isset($_POST['productPrice'])){
    $name = $_POST['productName'];
    $descrip = $_POST['productopis'];
    $price = $_POST['productPrice'];
    // $img = $_POST['productImage'];
    $id_cat = $_POST['id_cat'];
    $target_dir = "img/";
    $img = $target_dir . basename($_FILES["img"]["name"]);
    
    // Проверка на ошибки при загрузке файлов
    $errors = [];
    if (!move_uploaded_file($_FILES["img"]["tmp_name"], $img)) {
        echo $img;
        // $errors[] = "Ошибка при загрузке файла " . $_FILES["img"]["name"];
    }
    
    if (empty($errors)) {
    $query = "INSERT INTO `tovar`( `name`, `discription`, `price`, `img`, `id_categorie`) VALUES ('$name','$descrip','$price','$img','$id_cat')";
    if($link->query($query)===true) {
        echo "<script>alert(\"Товар добавлен"."\");</script>";
        echo "<script>window.location.href='../index.php'</script>";
    }
 } else{
        echo "<script>alert(\"Что-то пошло не так!"."\");</script>";
        echo "<script>window.location.href='../index.php'</script>";
    }
}
?>