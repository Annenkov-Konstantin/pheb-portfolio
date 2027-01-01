<?php session_start(); $title = "Страница регистрации"; require_once "header.php";  ?>
<!-- Navigation-->
<nav  id="mainNav" class="navbar navbar-expand-lg bg-secondary text-uppercase fixed-top">
    <div class="container">
        <a class="navbar-brand service-for-autherized" href="#page-top">Страница регистрации</a>
        <button class="navbar-toggler text-uppercase font-weight-bold bg-primary text-white rounded" type="button" data-bs-toggle="collapse" data-bs-target="#navbarResponsive" aria-controls="navbarResponsive" aria-expanded="false" aria-label="Toggle navigation">
            Меню
            <i class="fas fa-bars"></i>
        </button>
        <div class="collapse navbar-collapse" id="navbarResponsive">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item mx-0 mx-lg-1"><a class="nav-link py-3 px-0 px-lg-3 rounded" href="index.php">Вернуться на главную</a></li>
                <li class="nav-item mx-0 mx-lg-1"><a class="nav-link py-3 px-0 px-lg-3 rounded" href="./admin/index.php">Вход для администратора</a></li>
                
            </ul>
        </div>
    </div>
</nav>

<section class="" id="ServiceOfBookmarks">
    <div class="serviceOfBookmarksEntrancePage">
        <!-- Contact Section Heading-->
        <h2 class="page-section-heading text-center text-uppercase text-secondary mb-0 entrance-for-autherized">Регистрация</h2>
        <!-- Icon Divider-->
        <div class="divider-custom">
            <div class="divider-custom-line"></div>
            <div class="divider-custom-icon"><i class="fa-solid fa-user-plus"></i></div>
            <div class="divider-custom-line"></div>
        </div>
        <div class="row">
          <div class="col-lg-9 ms-auto">
	<?php
            // Если была нажата кнопка регистрации
            if(isset($_POST['register'])) 
            {
			
               // Проверяем совпадение паролей
               if ($_POST['user_password'] === $_POST['password_again']) 
               {
                  // Регистрация пользователя
                  StartDB();
                  $res = RegUser();
                  EndDB();
				
                  if($res)
                  {
                      print "<p id='animatedText' class='masthead-subheading text-reverse font-weight-light mb-0 change-color-animation'>Вы успешно зарегистрировались в системе.</p>"; 
                      print "<p id='animatedText' class='masthead-subheading text-reverse font-weight-light mb-0 change-color-animation'>Сейчас вы будете переадресованы к странице авторизации.</p>"; 
                      print "<p id='animatedText' class='masthead-subheading text-reverse font-weight-light mb-0 change-color-animation'>Если это не произошло, перейдите на неё по ссылке: <a href='index.php'><big><b><i class='fa-solid fa-arrow-left-long'></i></b></big></a></p>";
                      header('Refresh: 7; URL = index.php');
                  }
                  else
                  {
                      print "<p id='animatedText' class='masthead-subheading text-reverse font-weight-light mb-0 change-color-animation'>Во время регистрации произошли ошибки!</p>"; 
                  }		
               }
               else
               {
                      print "<p id='animatedText' class='masthead-subheading text-reverse font-weight-light mb-0 change-color-animation'>Введенные пароли не совпадают!</p>";
               }	
            }
	?>
          </div>
        </div>
        <!-- Contact Section Form-->
        <div id="entrancePage" class="row justify-content-center">
            <div class="col-lg-8 col-xl-7">
                <form id="contactForm" action="register.php" method="post">
                  <!-- login input-->
                  <div class="form-floating mb-3">
                    <input id="userlogin" class="form-control" name="user_login" size="20"  type="text" placeholder="Enter your login..." data-sb-validations="required" />
                    <label for="userlogin">Введите логин</label>
                    <div class="invalid-feedback" data-sb-feedback="name:required">Требуется ввести логин</div>
                  </div>
							            
                   <!-- password input-->
                  <div class="form-floating mb-3">
                    <input class="form-control" id="password" name="user_password" size="20" type="password" placeholder="Enter your password..." value="" data-sb-validations="required" />
                    <label for="password">Введите пароль</label>
                  </div>
                  <div class="form-floating mb-3">
                    <input class="form-control" id="userpassword" name="password_again" size="20" type="password" placeholder="Repeat your password..." value="" data-sb-validations="required" />
                    <label for="userpassword">Повторите пароль</label>
                    <div class="invalid-feedback" data-sb-feedback="name:required">Требуется ввести пароль</div>
                  </div>
                  <div class="right-cide">
                    <button class="btn btn-primary btn-xl" name="register" id="submitButton" type="submit">Зарегистрироваться</button>
                  </div>
                </form>
            </div>
        </div>
    </div>
</section>

 
<?php require_once "footer.php";  ?>
