<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Отзывы</title>
</head>
<body>
<?php
require_once('header.php');
?>

<!-- Вывод отзывов -->

<?php
// Запрос на получение отзывов
$query = "SELECT * FROM reviews";
$result = mysqli_query($link, $query);?>

<div class="m-4">
    <h1 class="m-4">Отзывы</h1>
<?php
if($_SESSION['prava'] == "user"){?>
    <section>
    <div class="col-3 m-4">
        <h1>Напишите Ваш отзыв!</h1>
    </div>
    <form action="project/submit_review.php" method="POST">
        <div class="col-3 m-4">
            <label class="form-label" for="">Введите имя</label>
            <input class="form-control" type="text" name="name"  required>
        </div>
        <div class="col-3 m-4">
            <label class="form-label" for="">Ваш отзыв</label>
            <textarea class="form-control" id="exampleFormControlTextarea1" rows="3" name="review"></textarea>
        </div>
        <div class="col-6 m-4">
            <button class="btn btn-dark" type="submit">Отправить отзыв</button>
        </div>
    </form>
</section>
<?php
foreach($result as $row){
        echo "<div class='review m-4'>";
        echo "<h4>" . htmlspecialchars($row['name']) . "</h4>";
        echo "<p>" . htmlspecialchars($row['review']) . "</p>";
        echo "<p><em>" . htmlspecialchars($row['created_at']) . "</em></p>";
        echo "<p><strong>Ответ Менеджера:</strong> " . htmlspecialchars($row['manager_reply']) . "</p>";
        echo "</div>";
  
}
}else{
    foreach($result as $row){
        echo "<div class='review col-3 m-4'>";
        echo "<h4>" . htmlspecialchars($row['name']) . "</h4>";
        echo "<p>" . htmlspecialchars($row['review']) . "</p>";
        echo "<p><em>" . htmlspecialchars($row['created_at']) . "</em></p>";
        echo "<p><strong>Ответ Менеджера:</strong> " . htmlspecialchars($row['manager_reply']) . "</p>";
        echo "<form action='project/manager_pr.php' method='POST'>"; 
        echo "<textarea class='form-control' name='manager_reply' required></textarea>";
        echo "<input type='hidden' name='review_id' value='" . $row['id'] . "'>"; 
        echo "<button class='btn btn-dark mt-2' type='submit'>Ответить</button>"; 
        echo "</form>";

        echo "<form action='project/delete_reviews_pr.php' method='GET'>"; 
        echo "<input type='hidden' name='review_id' value='" . $row['id'] . "'>"; 
        echo "<button class='btn btn-dark mt-2' type='submit'>Удалить</button>"; 
        echo "</form>";
        echo "</div>";
  
}
}
?>
</div>

<?php
require_once('footer.php');
?>
</body>
</html>
