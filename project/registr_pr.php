<?php
// стартуем сессию
session_start();
// подключаемся к базе
require_once('connect.php');
if (isset($_POST['email_r']) && isset($_POST['password_r']) && isset($_POST['login_r'])){
    $fio = $_POST['fio_r'];
    $tel = $_POST['tel_r'];
    $email = $_POST['email_r'];
    $login = $_POST['login_r'];
    $password = $_POST['password_r'];
    $query = "INSERT INTO `users`( `fio`, `phone`, `email`, `login`, `password`) VALUES ('$fio','$tel','$email','$login','$password')";
    if($link-> query($query)===true) {
        echo "<script>alert(\"Вы зарегистрированы"."\");</script>";
        echo "<script>window.location.href='../index.php'</script>";
    }
    else{
        echo "<script>alert(\"Что-то пошло не так!"."\");</script>";
        echo "<script>window.location.href='../index.php'</script>";
    }
}
?>