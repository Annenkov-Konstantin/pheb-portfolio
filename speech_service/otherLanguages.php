<?php  require_once "start_mysql.php"; require_once "header.php";  require_once "main.php";?>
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
                    <ul class="navbar-nav ml-auto">
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="layoutDd" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><img src="images/foreign_languages_32.png" title="Выбрать голоса для доступных иностранных языков">
                            Прослушать и выбрать голоса
                            </a>
                            <form method="POST" action="">

                            <div class="dropdown-menu" aria-labelledby="layoutDd">
                                <figure>
                                    <span>&ensp;<img src="images/usa_16.png" title="Английский язык (США)"></span>
                                    <input type="radio" id="john" name="selectedVoice" value="john"  checked="checked">
                                    <label for="john">&ensp;Djon&ensp;</label></br>
                                    <div class="sub-options" id="john-options">
                                        <input type="hidden" name='lang' value="en-US" checked>
                                        <audio class="ear" controls controlslist="nodownload" src="audioSource/john.mp3">Ваш браузер не поддерживает аудио</audio>
                                    </div><hr class="hr-shadow">

                                    <span>&ensp;<img src="images/germ_16.png" title="Немецкий язык"></span>
                                    <input type="radio" id="lea" name="selectedVoice" value="lea">
                                    <label for="lea">&ensp;Lea&ensp;</label></br>
                                    <div class="sub-options" id="lea-options">
                                        <input type="hidden" name='lang' value="de-DE" checked>
                                        <audio  class="ear" controls  controlslist="nodownload" src="audioSource/lea.mp3">Ваш браузер не поддерживает аудио</audio>
                                    </div><hr class="hr-shadow">

                                    <span>&ensp;<img src="images/kaz_16.png" title="Казахский язык"></span>
                                    <input type="radio" id="madi" name="selectedVoice" value="madi">
                                    <label for="madi">&ensp;Мади&ensp;</label></br>
                                    <div class="sub-options" id="madi-options">
                                        <input type="hidden" name='lang' value="kk-KK" checked>
                                        <audio  class="ear" controls  controlslist="nodownload" src="audioSource/madi.mp3">Ваш браузер не поддерживает аудио</audio>
                                    </div><hr class="hr-shadow">

                                    <span>&ensp;<img src="images/kaz_16.png" title="Казахский язык"></span>
                                    <input type="radio" id="amira" name="selectedVoice" value="amira">
                                    <label for="amira">&ensp;Амира&ensp;</label></br>
                                    <div class="sub-options" id="amira-options">
                                        <input type="hidden" name='lang' value="kk-KK" checked>
                                        <audio class="ear" controls  controlslist="nodownload" src="audioSource/amira.mp3">Ваш браузер не поддерживает аудио</audio>
                                    </div><hr class="hr-shadow">

                                    <span>&ensp;<img src="images/uzb_16.png" title="Узбекский язык"></span>
                                    <input type="radio" id="nigora" name="selectedVoice" value="nigora">
                                    <label for="nigora">&ensp;Nigora&ensp;</label></br>
                                    <div class="sub-options" id="nigora-options">
                                        <input type="hidden" name='lang' value="uz-UZ" checked>
                                        <audio class="ear" controls  controlslist="nodownload" src="audioSource/nigora.mp3">Ваш браузер не поддерживает аудио</audio>
                                    </div>
                                </figure>
                            </div>                           
                        </li>
                    </ul>
                    <div class="d-md-block">            
                        <ul class="navbar-nav ml-auto">
                            <li class="nav-item dropdown">
                                <a class="nav-link" href="index.php" aria-haspopup="true" aria-expanded="false" title="Вернуться к выбору голосов для русского языка"><img src="images/rus_32.png"></a>
                            </li>
                            <li class="nav-item dropdown">
                                <a class="nav-link" href="register.php" aria-haspopup="true" aria-expanded="false">Зарегистрироваться</a>
                            </li>
                            <li class="nav-item dropdown">
                                <a class="nav-link" href="authorization.php" aria-haspopup="true" aria-expanded="false">Войти</a>
                            </li>
                            <li class="nav-item dropdown">
                                <a class="nav-link" href="./admin/index.php" aria-haspopup="true" aria-expanded="false">Вход для администратора</a>
                            </li>
                        </ul>
                    </div>   
                </div>
            </div>
        </nav> 
    </header> 
    <main class="startPage">
        <section class="container">
            <div class="text-center m-0 vh-100 d-flex flex-column justify-content-center text-light">
                <h1 class="mainTitleBig display-4">Преобразуйте ваш текст в аудио!</h1>
                <h2 class="mainTitleSmall">Преобразуйте ваш текст в аудио!</h2>
                <p class="lead">Для незарегистрированных пользователей доступно 100 символов.</p>
                <p id="charCount" class="lead">Осталось 100 символов</p>
                <div class="mainTextAria ml-3 flex-grow-1 justify-items-center">
                    <div class="slider-container justify-content-center">
                        <p class="lead small">Установить скорость:</p>
                        <input type="range" min="0.1" max="3.0" step="0.1" value="1.0" name="speed" id="slider">
                        <span id="slider-value">1.0</span>
                    </div>
                    <div class="button-container">
                        <p class="lead small">Поставить ударение:</p>
                        <button type="button" class="insert-btn" data-symbol="+" title="Добавьте перед ударной гласной">'</button>
                        <p class="lead small">&ensp;Акцентировать слово:</p>
                        <button type="button" class="insert-btn" data-symbol="**" title="Добавьте символы перед и после акцентируемого слова">></button>
                        <p class="lead small">&ensp;Добавить паузу:</p>
                        <button type="button" class="insert-btn" data-symbol="<[tiny]>" title="Крошечная пауза">.</button>
                        <button type="button" class="insert-btn" data-symbol="<[small]>" title="Маленькая пауза">..</button>
                        <button type="button" class="insert-btn" data-symbol="<[medium]>" title="Средняя пауза">...</button>
                        <button type="button" class="insert-btn" data-symbol="<[large]>" title="Большая пауза">....</button>
                        <button type="button" class="insert-btn" data-symbol="<[huge]>" title="Огромная пауза">.....</button> 
                    </div><br/>
                    <textarea id="myTextarea" name="textForUnauthorized" class="form-control form-control-lg" placeholder="Введите текст..."></textarea>
                    <br/>
                    <button class="btn-outline-light btn-lg rounded-right" type="submit">Преобразовать</button>
    </form><br/>
                </div>                      
            </div>
        </section>
    </main> 
        <?php 
        callingFunctionTextToSpeechForOtherLanguages();
         require_once "footer.php"; ?>
         <script src="js/myscript.js"></script>
    </body>
</html>
        