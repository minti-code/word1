
<?php
session_start();
require_once('connect.php');
echo $_POST['id_tovar'];
if (isset($_POST['id_tovar'])) {
                $id_tovar = $_POST['id_tovar'];
                $sql = "DELETE FROM korzina WHERE id_tovar = '$id_tovar'";
                mysqli_query($link, $sql) or die("Ошибка удаления: " . mysqli_error($link));
                echo "<script>window.location.href='../basket.php'</script>";  // Перезагрузка страницы после удаления
            }else {
            echo 'Корзина пуста.';
        }
            ?>