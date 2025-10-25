<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/bootstrap.css">
    <link rel="stylesheet" href="css/style.css">
    <title>Love & Lace</title>
</head>
<body>
<?php
include('header.php');
?> 
      <?php
            if (isset($_SESSION['useremail'])){
              $email = $_SESSION['useremail'];
              $query = "SELECT * FROM `users` WHERE `email`= '{$email}'";
              $result = mysqli_query($link, $query) or die(mysqli_error());
              if (mysqli_num_rows($result)){

                $row = mysqli_fetch_assoc($result);
      ?>
<div class="container mt-5">
    <h3>Редактирование</h3>
<form action="project/edit_user_pr.php" method="POST" enctype="multipart/form-data">
    <div class="form-group col-4 mb-2">
        <label for="username">Имя пользователя:</label>
        <input type="text" class="form-control" id="username" name="fio" value="<?php echo $row['fio'] ?>" >
    </div>
    <div class="form-group col-4 mb-2">
        <label for="email">Email:</label>
        <input type="email" class="form-control" id="email" name="email" value="<?php echo $row['email'] ?>">
    </div>
    <div class="form-group col-4 mb-2">
        <label for="email">Номер телефона:</label>
        <input type="text" class="form-control" id="email" name="phone" value="<?php echo $row['phone'] ?>">
    </div>
    <div class="form-group col-4 mb-2">
        <label for="profile_picture">Изменить фото:</label>
        <input type="file" class="form-control-file" id="profile_picture" name="img">
    </div>
    <button type="submit" class="btn btn-dark m-2">Сохранить изменения</button>
</form>
</div>
<?php
        }
    }
  ?>
<?php
    include('footer.php');
?>  
<!-- скрипты -->
<script src="js/bootstrap.js"></script> 
<script src="js/bootstrap.bundle.min.js"></script> 
</body>
</html>

