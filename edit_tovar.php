<?php
require_once('project/connect.php');
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Обновление товара</title>
</head>
<body>
<style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }
        form {
            max-width: 400px;
            margin: auto;
        }
        input, button {
            width: 100%;
            padding: 10px;
            margin: 5px 0;
        }
    </style>
    <?php
    include('header.php');
$sql = "SELECT * FROM categorie ";
$result = $link->query($sql);
// для платьев
$id_tovar = $_GET['id']; 
$sql1 = "SELECT * FROM tovar WHERE `id_tovar` = '$id_tovar'";
$result1 = $link->query($sql1);
?>
<div class="container mt-5">
<h1 class="text-center">Обновить товар</h1>
<?php foreach($result1 as $row1){ ?>
    <form action="project/edit_tovar_pr.php" id="productForm" class="mb-4" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="id_tovar" value="<?= $row1['id_tovar'] ?>">
        <label for="productName">Название товара:</label>
        <input type="text" id="productName" name="productName" value="<?php echo  $row1['name'];?>">

        <label for="productName">Описание товара:</label>
        <input type="text" id="productName" name="productopis" value="<?php echo  $row1['discription'];?>" >
        
        <label for="productPrice">Цена:</label>
        <input type="text" id="productPrice" name="productPrice" value="<?php echo  $row1['price'];?>">

        <label for="productImage">Выберите фотографию:</label>
        <input type="file" id="productImage" name="img"  value="<?php echo  $row1['img'];?>" >

        <label for="productName">Выберите категорию:</label>
        <select class="form-select mb-4" name="id_cat" aria-label="Пример выбора по умолчанию">
        <option selected>Выберите</option>
        <?php
        foreach($result as $row){
        ?>
        <option value="<?php echo  $row['id_categorie'];?>"><?php echo  $row['name_cat'];?></option>

        <?php
    }
    ?>
        </select>
        <button type="submit">Обновить товар</button>
    </form>
    <?php } ?>
    </div>
    <?php
    include('footer.php');?>
</body>
</html>
