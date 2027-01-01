<?php  require_once "start_mysql.php"; require_once "main.php"; require_once "start_mysql.php"; require_once "header.php"; ?>
</head>
 
<style>
    main{
            background-image: url(./images/photo-1503756043224-101dab0dcb30.avif);
            background-repeat: no-repeat;
            background-size: cover;
            background-position: center top;
        }
  </style>
  <body data-spy="scroll" data-target="#navbar1" data-offset="60">
    <header class="bg-primary">
        <nav class="navbar fixed-top navbar-expand-lg navbar-dark bg-primary" id="navbar1">
            <div class="container">
                <a class="navbar-brand mr-1 mb-1 mt-0" href="#">Меню</a>
                <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#collapsingNavbar">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="navbar-collapse collapse justify-content-center" id="collapsingNavbar">
                    <div class="d-md-block">            
                        <ul class="navbar-nav ml-auto">
                            <li class="nav-item dropdown">
                                <a class="nav-link" href="index.php">Вернуться на главную</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </nav>
    </header> 
    <main>
        <section class="container">
            <div class="row vh-100">
                <div class="col-12 my-auto">
                    <div class="container h-100">
                        <div class="text-center m-0 vh-100 d-flex flex-column justify-content-center text-light">
                            <h1 class="mainTitleBig display-4">Регистрация</h1></br >
                            <h1 class="mainTitleSmall">Регистрация</h1></br >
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
                                                echo "<p class='lead'>Вы успешно зарегистрировались в системе. Сейчас вы будете переадресованы на страницу авторизации.</p>";                                 
                                                header('Refresh: 3; URL = authorization.php');
                                            }
                                            else
                                            {
                                                echo "<p class='lead'>Во время регистрации произошли ошибки!</p>"; 
                                            }		
                                        }
                                        else
                                        {
                                            echo "<p class='lead'>Введенные пароли не совпадают!</p>";
                                        }	
                                    }
                                ?>
                                <div class="row">
                                    <div class="col-lg-4 col-sm-6 mx-auto">
                                        <form action="register.php" method="post">
                                            <div class="input-group mb-3">
                                                <input id="useremail"  name="user_email" type="text" class="form-control form-control-lg" placeholder="ваш@имейл" data-sb-validations="required" />
                                                <!-- <div class="invalid-feedback" data-sb-feedback="name:required">Требуется ввести имейл</div> -->
                                            </div>
                                            <!-- login input-->
                                            <div class="input-group mb-3">
                                                <input id="userlogin" class="form-control form-control-lg" name="user_login" size="20"  type="text" placeholder="Введите логин..." data-sb-validations="required" />
                                                <!-- <div class="invalid-feedback" data-sb-feedback="name:required">Требуется ввести логин</div> -->
                                            </div>
                                            <!-- password input-->
                                            <div class="input-group mb-3">
                                                <input class="form-control form-control-lg" id="password" name="user_password" size="20" type="password" placeholder="Введите пароль..." value="" data-sb-validations="required" />
                                            </div>
                                            <div class="input-group mb-3">
                                                <input class="form-control form-control-lg" id="userpassword" name="password_again" size="20" type="password" placeholder="Повторите пароль..." value="" data-sb-validations="required" />
                                                <!-- <div class="invalid-feedback" data-sb-feedback="name:required">Требуется ввести пароль</div> -->
                                            </div>
                                            <div class="input-group-append  justify-content-center">
                                                <button class="btn-outline-light btn-lg rounded-right"  name="register" id="submitButton" type="submit">Зарегистрироваться</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main> 
    <?php require_once "footer.php"; ?>
  </body>
</html>