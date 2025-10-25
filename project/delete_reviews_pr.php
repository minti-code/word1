<?php 
// старт сессии 
    session_start(); 
    // подключение к бд 
    require_once('connect.php'); 
 
 
 
    // Проверка, был ли передан ID новости 
if (isset($_GET['review_id'])) { 
    $newsId = intval($_GET['review_id']); // Получаем ID новости из параметров URL 
 
    // Запрос на удаление новости по ID 
    $deleteQuery = "DELETE FROM reviews WHERE id = $newsId"; 
    $deleteResult = mysqli_query($link, $deleteQuery); // Выполнение запроса 
 
    // Проверка на успешное выполнение запроса 
    if ($deleteResult) { 
        // Успешно удалено 
        echo "Отзыв с ID $newsId была успешно удалена."; 
        echo "<script>window.location.href='../reviews.php'</script>"; 
    } else { 
        // Ошибка при удалении 
        echo "Ошибка при удалении отзыва: " . mysqli_error($link); 
    } 
} else { 
    // Если ID новости не передан 
    echo "ID отзыва не указан."; 
}