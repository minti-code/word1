<!-- Вывод отзывов -->

<?php
// Запрос на получение отзывов
$query = "SELECT * FROM reviews";
$result = mysqli_query($link, $query);?>

<div class="col-3 m-4">
    <h1>Отзывы</h1>
<?php
if($_SESSION['prava'] == "manager"){
foreach($result as $row){
    ?>
<table class="table">
<thead>
<tr>
    <th scope="col">Имя</th>
    <th scope="col">Отзыв</th>
    <th scope="col">Дата</th> 
    <th scope="col">Ответ</th>
    <th scope="col">Менеджер</th>    
</tr>
</thead>
<tbody>
<tr>
<td><?php echo $row['name'] ?></td>
<td><?php echo $row['review'] ?></td>
<td><?php echo $row['created_at'] ?></td>
<td><?php echo $row['manager_reply'] ?></td>
<td>
    <form action="project/submit_reply.php" method="POST">
        <input type="hidden" name="review_id" value="<?php echo $row['id']; ?>">
        <textarea name="reply" class="form-control" rows="3" required></textarea>
        <button type="submit" class="btn btn-dark">Ответить</button>
    </form>
</td>
<?php
}
}else{
    foreach($result as $row){
        ?>
    <table class="table">
    <thead>
    <tr>
        <th scope="col">Имя</th>
        <th scope="col">Отзыв</th>
        <th scope="col">Дата</th> 
        <th scope="col">Ответ</th>
    </tr>
    </thead>
    <tbody>
    <tr>
    <td><?php echo $row['name'] ?></td>
    <td><?php echo $row['review'] ?></td>
    <td><?php echo $row['created_at'] ?></td>
    <td><?php echo $row['manager_reply'] ?></td>
    <?php
    }
}
?>