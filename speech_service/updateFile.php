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
                                        <div class="d-flex align-items-start">
                                            <div class="d-flex flex-column align-items-start">
                                                <?php
                                                    StartDB(); // Подключение к базе данных
                                                    if ($_SERVER['REQUEST_METHOD'] == 'POST') 
                                                    {
                                                        // Получение данных из формы
                                                        $id = $_POST['id'];
                                                        $newFileNameWithoutExtension = $_POST['fileName'];
                                                        // Удаление возможных пробелов и недопустимых символов
                                                        $newFileNameWithoutExtension = trim($newFileNameWithoutExtension);
                                                        $newFileNameWithoutExtension = preg_replace('/[^a-zA-Zа-яА-Я0-9_\-]/u', '', $newFileNameWithoutExtension);
                                                        // Проверка, что имя файла не пустое после очистки
                                                        if (empty($newFileNameWithoutExtension)) 
                                                        {
                                                            print "<div class='d-flex flex-column justify-content-center'>";
                                                                print "<p class='lead'>Ошибка: имя файла не может быть пустым!</p>";
                                                            print "</div>";
                                                            header("Refresh:3; url=audioPageForAuthorized.php");
                                                            exit;
                                                        }
                                                        // Добавляем расширение .mp3 к новому имени файла
                                                        $newFileName = $newFileNameWithoutExtension . '.mp3';
                                                        // Получение текущего имени файла из базы данных
                                                        $SQL = "SELECT * FROM Файлы WHERE `Код файла` = $id";
                                                        if ($result = mysqli_query($db, $SQL)) 
                                                        {
                                                            $row = mysqli_fetch_assoc($result);
                                                            $currentFileName = $row['Название'];
                                                            // Путь к файлам
                                                            $filePath = __DIR__ . "/audioForAuthorized/";
                                                            // Переименование файла в файловой системе
                                                            $currentFilePath = $filePath . $currentFileName;
                                                            $newFilePath = $filePath . $newFileName;
                                                            // Проверяем, существует ли файл с текущим именем и новое имя не занято
                                                            if (file_exists($currentFilePath) && !file_exists($newFilePath)) 
                                                            {
                                                                if (rename($currentFilePath, $newFilePath)) 
                                                                {
                                                                    // Обновление имени файла в базе данных
                                                                    $SQL = "UPDATE Файлы SET `Название` = '$newFileName' WHERE `Код файла` =".$id;
                                                                    if (mysqli_query($db, $SQL)) 
                                                                    {
                                                                        print "<div class='d-flex flex-column justify-content-center'>";
                                                                            print "<p class='lead'>Имя файла успешно обновлено!</p>";
                                                                        print "</div>";
                                                                    } 
                                                                    else 
                                                                    {
                                                                        print "<div class='d-flex flex-column justify-content-center'>";
                                                                            print "<p class='lead'>Ошибка при обновлении имени файла в базе данных: " . mysqli_error($db) . "</p>";
                                                                        print "</div>";
                                                                        header("Refresh:3; url=audioPageForAuthorized.php");
                                                                    }
                                                                } 
                                                                else 
                                                                {
                                                                    print "<div class='d-flex flex-column justify-content-center'>";
                                                                        print "<p class='lead'>Ошибка при переименовании файла!</p>";
                                                                    print "</div>";
                                                                    header("Refresh:3; url=audioPageForAuthorized.php");
                                                                }
                                                            } 
                                                            else 
                                                            {
                                                                print "<div class='d-flex flex-column justify-content-center'>";
                                                                    print "<p class='lead'>Файл с текущим именем не существует или файл с новым именем уже существует!</p>";
                                                                print "</div>";
                                                                header("Refresh:3; url=audioPageForAuthorized.php");
                                                            } 
                                                        } 
                                                        else 
                                                        {
                                                            print "<div class='d-flex flex-column justify-content-center'>";
                                                                print "<p class='lead'>Ошибка при получении текущего имени файла: " . mysqli_error($db) . "</p>";
                                                            print "</div>";
                                                            header("Refresh:3; url=audioPageForAuthorized.php");
                                                        }
                                                    }
                                                    EndDB();
                                                    header("Location: audioPageForAuthorized.php");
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
        </section>
    </main> 
    <?php require_once "footer.php"; ?>
  </body>
</html>



