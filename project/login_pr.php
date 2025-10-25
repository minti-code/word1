<?php
// стартуем сессию
session_start();
// подключаемся к базе
require_once('connect.php');
// получаем данные из формы
if (isset($_POST['email_a']) && isset($_POST['password_a'])){
  // получение переменной из формы и запись данных в переменные локальные
  $email = $_POST['email_a'];
  $password = $_POST['password_a'];

  // бeрем данные из бд
  $query = "SELECT * FROM `users` WHERE `email`= '{$email}' AND `password`= '{$password}'";
  // запускаем выполнение запроса и результат помещаем в переменную $sql
  $sql = mysqli_query($link,$query) or die(mysqli_error());
  if(mysqli_num_rows($sql)==1){
    // формируем массив $row  из строки содержащей значение полей таблицы users
    $row = mysqli_fetch_assoc($sql);
    $_SESSION['userfio']=$row ['fio'];
    $_SESSION['id_user']=$row ['id_user'];
    $_SESSION['userlogin']=$row ['login'];
    $_SESSION['useremail']=$row ['email'];
    $_SESSION['prava']=$row['prava'];

    echo "<script>alert(`Вы авторизованы, {$_SESSION['userfio']}`);</script>";
    echo "<script>window.location.href='../index.php'</script>";
    
  }else{
    echo "<script>alert(`Неверное имя пользователя или пароль`);</script>";
    echo "<script>window.location.href='../index.php'</script>";
   }
}
?>