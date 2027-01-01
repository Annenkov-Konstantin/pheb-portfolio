<?php require_once "header.php";  require_once "main.php";?>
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
                <p class="navbar-brand mr-1 mb-1 mt-0">Меню</p>
                <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#collapsingNavbar">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="navbar-collapse collapse justify-content-center" id="collapsingNavbar">
                    <ul class="navbar-nav ml-auto">
                        <li class="nav-item dropdown">
                            <a class="nav-link" href="index.php">Вернуться назад</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#buttons">Зарегистрироваться</a>
                        </li>
                    </ul>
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
                            <h1 class="display-4">Файл создан!</h1>
                            <p class="lead">Внимание! Скачайте файл прямо сейчас, после перезагрузки страницы, ссылка на аудиофайл будет потеряна.
                                        Зарегистрируйтесь, и тогда ссылки на все аудиофайлы будут всегда доступны в вашем аккаунте.
                                        Кроме того, вы сможете переводить в речь более длинный текст.</p>
                            <div class="row">
                                <div class="col-lg-4 col-sm-6 mx-auto">
                                    <?php
                                        if (isset($_GET['success']) && $_GET['success'] === 'true') 
                                        {
                                            $filename = $_GET['file']; 
                                            $downloadUrl = "audioForUnauthorized/" . $filename; // Указываем путь к файлу на сервере
                                            echo "<a  id='linkForFile' href='$downloadUrl' download='$filename'>Скачать файл</a>";
                                        } 
                                        else 
                                        {
                                            echo "Произошла ошибка при сохранении файла. Попробуйте снова.";
                                        }
                                    ?>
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