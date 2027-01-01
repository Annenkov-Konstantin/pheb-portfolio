<?php session_start();  require_once "start_mysql.php"; require_once "header.php";  require_once "main.php"; ?>
</head>
<style>
    main {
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
                  <!-- <ul class="navbar-nav">
                      <li class="nav-item dropdown">
                          <a class="nav-link dropdown-toggle" href="#" id="themesDd" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Прочитать статью по ссылке</a>       
                          <div class="dropdown-menu" aria-labelledby="themesDd">
                              <form action="" id="convertForm" method="post" onsubmit="handleSubmit(event)">
                                  <div class="dropdown-item px-2 voice"><input type="radio" id="filipp" name="selectedVoice" value="filipp" checked />&ensp;<label for="filipp">Филипп</label></div>
                                  <div class="dropdown-item px-2 voice"><input type="radio" id="alena" name="selectedVoice" value="alena" />&ensp;<label for="alena">Алёна</label></div>
                                  <div class="dropdown-item px-2 voice"><input type="radio" id="ermil" name="selectedVoice" value="ermil" />&ensp;<label for="ermil">Ермил</label></div>
                                  <div class="dropdown-item px-2 voice"><input type="radio" id="jane" name="selectedVoice" value="jane" />&ensp;<label for="jane">Жанна</label></div>
                                  <div class="dropdown-item px-2 voice"><input type="radio" id="madirus" name="selectedVoice" value="madirus" />&ensp;<label for="madirus">Мадирус</label></div>
                                  <div class="dropdown-item px-2 voice"><input type="radio" id="omazh" name="selectedVoice" value="omazh" />&ensp;<label for="omazh">Омаж</label></div>
                                  <div class="dropdown-item px-2 voice"><input type="radio" id="zahar" name="selectedVoice" value="zahar" />&ensp;<label for="zahar">Захар</label></div>
                                  <div class="dropdown-item px-2 voice"><input type="radio" id="marina" name="selectedVoice" value="marina" />&ensp;<label for="marina">Марина</label></div>
                                  <label for="website">Введите ссылку:</label>
                                  <input type="url" id="website" name="website" required>
                                  <button class="btn btn-outline-light btn-lg rounded-right" type="submit">Преобразовать</button>
                              </form>                 
                          </div>        
                      </li>
                  </ul> -->
                  <!-- <ul class="navbar-nav ml-auto">
                      <li class="nav-item dropdown">
                          <a class="nav-link dropdown-toggle" href="#" id="layoutDd" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                          Прослушать голоса
                          </a>
                          <div class="dropdown-menu" aria-labelledby="layoutDd">
                              <figure>
                                  <figcaption>&ensp;Филипп:</figcaption>
                                  <audio controls controlslist="nodownload" src="audioSource/filipp.mp3">Ваш браузер не поддерживает аудио</audio>
                                  <figcaption>&ensp;Алёна:</figcaption>
                                  <audio controls  controlslist="nodownload" src="audioSource/alena.mp3">Ваш браузер не поддерживает аудио</audio>
                                  <figcaption>&ensp;Ермил:</figcaption>
                                  <audio controls  controlslist="nodownload" src="audioSource/ermil.mp3">Ваш браузер не поддерживает аудио</audio>
                                  <figcaption>&ensp;Жанна:</figcaption>
                                  <audio controls  controlslist="nodownload" src="audioSource/jane.mp3">Ваш браузер не поддерживает аудио</audio>
                                  <figcaption>&ensp;Дима:</figcaption>
                                  <audio controls  controlslist="nodownload" src="audioSource/madirus.mp3">Ваш браузер не поддерживает аудио</audio>
                                  <figcaption>&ensp;Маша:</figcaption>
                                  <audio controls  controlslist="nodownload" src="audioSource/omazh.mp3">Ваш браузер не поддерживает аудио</audio>
                                  <figcaption>&ensp;Захар:</figcaption>
                                  <audio controls  controlslist="nodownload" src="audioSource/zahar.mp3">Ваш браузер не поддерживает аудио</audio>
                                  <figcaption>&ensp;Ольга:</figcaption>
                                  <audio controls  controlslist="nodownload" src="audioSource/marina.mp3">Ваш браузер не поддерживает аудио</audio>
                              </figure>
                          </div>
                      </li>
                  </ul> -->
                  <div class="d-md-block">            
                      <ul class="navbar-nav ml-auto">
                          <li class="nav-item dropdown">
                              <a class="nav-link" href="setAccount.php" aria-haspopup="true" aria-expanded="false">Вернуться назад</a>
                          </li>
                          <li class="nav-item dropdown">
                              <a class="nav-link" href="indexForAuthorized.php" aria-haspopup="true" aria-expanded="false">Вернуться на главную</a>
                          </li>
                          <?php checkAuthenticationAndAuthorizationForUser(); ?>
                          <li class="nav-item dropdown">
                              <a class="nav-link" href="exit.php" aria-haspopup="true" aria-expanded="false">Завершить работу</a>
                          </li>
                          <?php checkAuthenticationAndAuthorization(); ?>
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
                          <div class="row">
                              <div class="col-lg-4 col-sm-6 mx-auto">
                                  <div class="d-flex flex-column mb-3"> 
                                      <div class="d-flex justify-content-center">
                                        <?php
                                            StartDB(); // Подключение к базе данных
                                            if ($_SERVER['REQUEST_METHOD'] == 'POST') 
                                            {
                                                // Получение данных из формы
                                                $userId = $_POST['id'];
                                                $newUserLogin = $_POST['newUserLogin'];
                                                global $db;
		                                        // Проверка данных
		                                        if(!$_POST['newUserLogin']) 
		                                        {
                                                    print "<div class='d-flex flex-column justify-content-center'>";
                                                    print "<p class='lead'>Не указан логин!</p>";
                                                    header('Refresh: 3; URL = setAccount.php');
			                                        return FALSE;
		                                        }
                                                else
                                                {
                                                    $SQL = "SELECT `Логин` FROM `Пользователи` WHERE `Логин` LIKE '" . $_POST['newUserLogin'] . "'"; 
	                                                if($result = mysqli_query($db, $SQL)) 
                                                    {
                                                        // Если есть пользователь с таким логином, то завершаем функцию
                                                        if(mysqli_num_rows($result) > 0) 
                                                        {
                                                            print "<div class='d-flex flex-column justify-content-center'>";  
                                                                print "<p class='lead'>Пользователь с указанным логином уже зарегистрирован!</p>";
                                                            print "</div>";
                                                            header('Refresh: 3; URL = setAccount.php');
                                                            return FALSE;
                                                        }
                                                        elseif(mysqli_query($db, $SQL) === FALSE) 
                                                        {
	                                                        printf("Ошибка: %s\n", mysqli_error($db));
                                                            header('Refresh: 3; URL = setAccount.php');
	                                                        return FALSE;
	                                                    }
                                                        else
                                                        {
                                                            $SQL = "UPDATE Пользователи SET `Логин` = '$newUserLogin' WHERE `Код пользователя` = $userId";
                                                            if (mysqli_query($db, $SQL) === FALSE) 
                                                            {
	                                                            printf("Ошибка: %s\n", mysqli_error($db));
	                                                            return FALSE;
	                                                        }
                                                            print "<div class='d-flex flex-column justify-content-center'>";
                                                            print "<p class='lead'>Логин успешно изменён!</p>";
                                                            print "</div>";                                 
                                                            header('Refresh: 3; URL = setAccount.php');                                 
	                                                        return TRUE;
                                                        }                                                       
                                                    } 
                                                }
                                            }
                                            else
                                            {
	                                            printf("Ошибка: %s\n", mysqli_error($db));
                                            } 
                                            mysqli_free_result($result);
                                            EndDB();
                                            header("Location: setAccount.php");
                                        ?>
                                    </div> 
                                </div>
                            </div>
                        </div>
                    </div>
                </div>                       
            </div>
        </div>
    </div>        
    <?php require_once "footer.php"; ?>
  </body>
</html>
