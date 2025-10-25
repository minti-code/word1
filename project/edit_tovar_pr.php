<?php
session_start();
require_once('connect.php');

// Получение ID пользователя из сессии
$tovarId = intval($_POST['id_tovar']);

$name = $_POST['productName'];
$diskrip = $_POST['productopis'];
$price = $_POST['productPrice'];
$cat = $_POST['id_cat'];
// путь в папку
$target_dir = "../img/";
// путь в бд
$target_dir1 = "img/";
// если картинка есть
if($_FILES['img']['error'] == UPLOAD_ERR_OK){
$img = $target_dir . basename($_FILES["img"]["name"]);
$img1 = $target_dir1 . basename($_FILES["img"]["name"]);
$errors = [];
if (!move_uploaded_file($_FILES["img"]["tmp_name"], $img)) {
    echo $img;
}

if (empty($errors)) {
    // Запрос для вставки данных в базу данных
    $query = "UPDATE `tovar` SET `name`='$name',`discription`='$diskrip',`price`='$price',`img`='$img1',`id_categorie`='$cat' WHERE id_tovar = $tovarId";
    $result = $link->query($query);
    if ($result) {
        echo "<script>alert('Товар успешно обновлен');</script>";
        echo "<script>window.location.href='../index.php'</script>";
    } else {
        echo "<script>alert('Ошибка: " . $link->error . "');</script>";
        echo "<script>window.location.href='../edit_tovar.php'</script>";
    }
} else {
    foreach ($errors as $error) {
        echo "<script>alert('$error');</script>";
    }
    echo "<script>window.location.href='../edit_tovar.php'</script>";
}}else{// если картинка нет
    if (empty($errors)) {
        // Запрос для вставки данных в базу данных
        $query = "UPDATE `tovar` SET `name`='$name',`discription`='$diskrip',`price`='$price',`id_categorie`='$cat' WHERE id_tovar = $tovarId";
        $result = $link->query($query);
        if ($result) {
            echo "<script>alert('Товар успешно обновлен');</script>";
            echo "<script>window.location.href='../index.php'</script>";
        } else {
            echo "<script>alert('Ошибка: " . $link->error . "');</script>";
            echo "<script>window.location.href='../edit_tovar.php'</script>";
        }
    } else {
        foreach ($errors as $error) {
            echo "<script>alert('$error');</script>";
        }
        echo "<script>window.location.href='../edit_tovar.php'</script>";
    }
}
?>
