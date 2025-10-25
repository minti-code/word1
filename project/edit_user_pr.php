<?php
session_start();
require_once('connect.php');

// Получение ID пользователя из сессии
$id = $_SESSION['id_user']; // Убедитесь, что ID пользователя хранится в сессии

$fio = $_POST['fio'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$target_dir = "img/";
$img = $target_dir . basename($_FILES["img"]["name"]);

// Проверка на ошибки при загрузке файлов
$errors = [];
if (!move_uploaded_file($_FILES["img"]["tmp_name"], $img)) {
    echo $img;
    // $errors[] = "Ошибка при загрузке файла " . $_FILES["img"]["name"];
}

if (empty($errors)) {
    // Запрос для вставки данных в базу данных
    $query = "UPDATE `users` SET `fio`='$fio', `phone`='$phone', `email`='$email', `img`='$img' WHERE id_user = $id";
    $result = $link->query($query);
    if ($result) {
        $_SESSION['useremail']=$email;
        echo "<script>alert('Профиль успешно обновлен');</script>";
        echo "<script>window.location.href='../user.php'</script>";
    } else {
        echo "<script>alert('Ошибка: " . $link->error . "');</script>";
        echo "<script>window.location.href='../user.php'</script>";
    }
} else {
    foreach ($errors as $error) {
        echo "<script>alert('$error');</script>";
    }
    echo "<script>window.location.href='../user.php'</script>";
}
?>
