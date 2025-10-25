<?php
require_once('connect.php'); // Подключение к базе данных

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $review_id = $_POST['review_id'];
    $manager_reply = $_POST['manager_reply'];

    // Обновление ответа менеджера в базе данных
    $query = "UPDATE reviews SET manager_reply = ? WHERE id = ?";
    $stmt = $link->prepare($query);
    $stmt->bind_param("si", $manager_reply, $review_id);
    
    if ($stmt->execute()) {
        // Успешное обновление
        header("Location: ../reviews.php"); // Перенаправление на страницу отзывов
        exit();
    } else {
        // Обработка ошибки
        echo "Ошибка: " . $stmt->error;
    }
}
?>
