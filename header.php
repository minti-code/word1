<?php
session_start();
require_once('project/connect.php')
?>
<header>
<nav class="navbar navbar-expand-lg navbar-light bg-light">
  <div class="container-fluid">
    <a class="navbar-brand tZ" href="index.php">Love & Lace</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link active tz" aria-current="page" href="index.php">Главная</a>
        </li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle tz menu" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">Каталог</a>
          <ul class="dropdown-menu">
            <!-- фильтр категории -->
              <?php
                  $sqp = "SELECT * FROM categorie"; 
                  $result = mysqli_query($link,$sqp);
                  // Проверка наличия результатов
                  if ($result->num_rows > 0) {
                      // Вывод данных 
                      while ($row = $result->fetch_assoc()) {
                          ?>
                          <a href="filtr_ctg.php?id=<?=$row['id_categorie']?>" class="menu">
                            <li class="dropdown-item"><?php echo  $row['name_cat'] . "<br>";?></li>
                          </a>
                          <?php
                      }}
                          ?>
                           <a href="filtr_ctg.php?id=4" class="menu">
                           <li class="dropdown-item">Все категории</li>
                          </a>
          </ul>
          </li>
        <li class="nav-item">
          <a class="nav-link active tz" href="contact.php">Контакты</a>
        </li>
        <li class="nav-item">
          <a class="nav-link active tz" href="index.php#onas">О нас</a>
        </li>
        <li class="nav-item">
          <a class="nav-link active tz" href="reviews.php">Отзывы</a>
        </li>
      </ul>
      <?php
                        if (isset($_SESSION['prava'])){
                          if($_SESSION['prava'] == "user") {
                            echo "<a href=\"basket.php\"><img src=\"img/basket.png\" class=\"kn\"></a>";
                            echo "<a href=\"user.php\" class=\"btn btn-dark kn name=\"submit\">Личный кабинет</a>";
                            echo "<a href=\"project/logout_pr.php\" class=\"btn btn-dark kn name=\"submit\">Выход</a>";     
                          }elseif($_SESSION['prava'] == "admin"){
                              echo "<a href=\"admin.php\" class=\"btn btn-dark kn  name=\"submit\">Панель Администратора</a>";
                              echo "<a href=\"project/logout_pr.php\" class=\"btn btn-dark kn name=\"submit\">Выход</a>";
                          }elseif($_SESSION['prava'] == "manager"){
                            echo "<a href=\"manager.php\" class=\"btn btn-dark kn  name=\"submit\">Панель Менеджера</a>";
                            echo "<a href=\"project/logout_pr.php\" class=\"btn btn-dark kn name=\"submit\">Выход</a>";
                        }
                      }else{
                          echo "<a href=\"#\" class=\"btn btn-dark kn\" data-bs-toggle=\"modal\" data-bs-target=\"#loginModal\">Вход</a>";
                          }
                          
                ?> 

      <!-- Модальное окно авторизации -->
      <div class="modal fade" id="loginModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="loginModalLabel" aria-hidden="true">
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header">
              <h1 class="modal-title fs-5" id="loginModalLabel">Авторизация</h1>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Закрыть"></button>
            </div>
            <div class="modal-body">
              <form action="project/login_pr.php" method="POST">
              <div class="md-2">
            <label for="exampleInputEmail1" class="form-label" a> Введите E-mail </label>
            <input type="email" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp" name="email_a">
            <div id="emailHelp" class="form-text">Мы не сообщаем вашу почту сторонним лицам.</div>
          </div>
          <div class="md-2">
            <label for="exampleInputPassword1" class="form-label">Введите пароль</label>
            <input type="password" class="form-control" id="exampleInputPassword1" name="password_a">
          </div>
          <div class="md-2 form-check">
            <input type="checkbox" class="form-check-input" id="exampleCheck1">
            <label class="form-check-label" for="exampleCheck1">Я согласен войти</label>
          </div>

          <a href="#" data-bs-toggle="modal" data-bs-target="#registrationModal" data-bs-dismiss="modal">Регистрация</a>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Закрыть</button>
              <a href="project/login_pr.php"><button type="submit" class="btn btn-dark">Войти</button></a>
            </div>
            </form>
          </div>
        </div>
      </div>

      <!-- Модальное окно регистрации -->
      <div class="modal fade" id="registrationModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="registrationModalLabel" aria-hidden="true">
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header">
              <h1 class="modal-title fs-5" id="registrationModalLabel">Регистрация</h1>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Закрыть"></button>
            </div>
            <div class="modal-body">
              <form action="project/registr_pr.php" method="POST">
              <div class="mb-3">
                      <label for="inputEmail4" class="form-label">Введите ФИО</label>
                      <input type="text" class="form-control" id="fio1" name="fio_r">
                  </div>
                  <div class="mb-3">
                    <label for="inputPassword4" class="form-label">Номер телефона</label>
                    <input type="text" class="form-control" id="tel1"  name="tel_r">
                </div>
                  <div class="mb-3">
                      <label for="inputAddress" class="form-label">Эл. почта</label>
                      <input type="email" class="form-control" id="inputEmail1" placeholder="" name="email_r">
                  </div>
                  <div class="mb-3">
                      <label for="inputAddress2" class="form-label">Логин</label>
                      <input type="text" class="form-control" id="login1" placeholder="" name="login_r">
                  </div>
                  <div class="mb-3">
                      <label for="inputCity" class="form-label">Пароль</label>
                      <input type="password" class="form-control" id="inputPassword1" placeholder="" name="password_r">
                  </div>
                  <div class="mb-3">
                    <div class="form-check">
                      <input class="form-check-input" type="checkbox" id="gridCheck">
                      <label class="form-check-label" for="gridCheck">
                        Примите условия и соглашения
                      </label>
                    </div>
                  </div>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Закрыть</button>
              <a href="project/registr_pr.php"><button type="submit" class="btn btn-dark">Зарегистрироваться</button></a>
            </div>
            </form>
          </div>
        </div>
      </div>
      </div>
  </div>
</nav>
</header>