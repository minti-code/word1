<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Добавление товаров</title>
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
</head>
<body>
<?php
include('header.php');
 $sql = "SELECT * FROM `categorie`";
 $result = $link->query($sql);

?>
<h1 class="text-center">Добавить новый товар</h1>
    <form action="project/add_pr.php" id="productForm" class="mb-4" method="POST">
        <label for="productName">Название товара:</label>
        <input type="text" id="productName" name="productName" required>

        <label for="productName">Описание товара:</label>
        <input type="text" id="productName" name="productopis" required>
        
        <label for="productPrice">Цена:</label>
        <input type="text" id="productPrice" name="productPrice" required>

        <label for="productImage">Выберите фотографию:</label>
        <input type="file" id="productImage" name="img" accept="img/*" required>

        <label for="productName">Выберите категорию:</label>
        <select class="form-select mb-4" name="id_cat" aria-label="Пример выбора по умолчанию">
        <option selected>Выберите</option>
        <?php
        foreach($result as $row){
        ?>
        <option value="<?php echo  $row['id_categorie'];?>"><?php echo  $row['name'];?></option>

        <?php
    }
    ?>
        </select>
        <button type="submit">Добавить товар</button>
    </form>

<?php
include('footer.php')
?>
</body>
</html>