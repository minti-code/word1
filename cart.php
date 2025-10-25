<?php
session_start();
require_once('project/connect.php');

$id = $_GET['id'];
$sql = "SELECT * FROM tovar WHERE id_tovar = '$id'";
$result = mysqli_query($link, $sql) or die("Ошибка запроса: " . mysqli_error($link));

if (isset($_SESSION['id_user'])) {
    $id_user = $_SESSION['id_user'];

    $sql = "SELECT * FROM korzina
            INNER JOIN users ON korzina.id_user = users.id_user
            INNER JOIN tovar ON tovar.id_tovar= korzina.id_tovar
            WHERE korzina.id_user = '$id_user' AND korzina.id_tovar = '$id'";

    $result = mysqli_query($link, $sql) or die("Ошибка запроса: " . mysqli_error($link));

    if ($result->num_rows == 0) {
        $query = "INSERT INTO korzina (id_user, id_tovar) VALUES ('$id_user', '$id')";
        mysqli_query($link, $query) or die("Ошибка вставки: " . mysqli_error($link));

        echo "<script>alert('Товар добавлен в корзину');</script>";
        echo "<script>window.location.href='../salon/tovar.php?id=".$id."';</script>"; 
    } else {
        echo "<script>alert('Товар уже есть в корзине');</script>";
        echo "<script>window.location.href='../salon/tovar.php?id=".$id."';</script>";
    }
}
?>
</body>
</html>