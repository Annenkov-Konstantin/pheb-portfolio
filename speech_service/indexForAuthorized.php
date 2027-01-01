<?php session_start();  require_once "start_mysql.php"; require_once "main.php"; require_once "header.php"; ?>
<!-- Font Awesome icons (free version)-->
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
    <script src="https://kit.fontawesome.com/0db16b0d7c.js" crossorigin="anonymous"></script>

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
                            <a class="nav-link dropdown-toggle" href="#" id="layoutDd" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><img src="images/rus_32.png" title="Выбор голосов для русского языка">
                            Прослушать и выбрать голоса
                            </a>
                            <form method="POST" action="">
                            <div class="dropdown-menu" aria-labelledby="layoutDd">
                                <figure>
                                    <span>&ensp;<img src="images/rus_16.png" title="Русский язык"></span>
                                    <input type="radio" id="zahar" name="selectedVoice" value="zahar" checked onchange="showOptions('zahar')">
                                    <label for="zahar">&ensp;Захар&ensp;</label></br>
                                    <div class="sub-options" id="zahar-options"><hr>

                                        <span>&ensp;</span>
                                        <input type="radio" id="zahar-neutral" name="selectedEmotion" value="neutral" checked onchange="showAudio('zahar-neutral-audio')">
                                        <label class="smiley-label" for="zahar-neutral" title="Нейтральный">&ensp;😐</label><span class="smollText">&ensp;нейтральный:</span></br>
                                        <audio id="zahar-neutral-audio" class="ear" controls controlslist="nodownload" src="audioSource/zahar_neutral.mp3">Ваш браузер не поддерживает аудио</audio><hr>
        
                                        <span>&ensp;</span>
                                        <input type="radio" id="zahar-good" name="selectedEmotion" value="good" onchange="showAudio('zahar-good-audio')">
                                        <label class="smiley-label" for="zahar-good" title="Радостный">&ensp;😊</label><span class="smollText">&ensp;радостный:</span></br>
                                        <audio id="zahar-good-audio" class="ear" controls controlslist="nodownload" src="audioSource/zahar_good.mp3">Ваш браузер не поддерживает аудио</audio>

                                    </div><hr class="hr-shadow">

                                    <span>&ensp;<img src="images/rus_16.png" title="Русский язык"></span>
                                    <input type="radio" id="alena" name="selectedVoice" value="alena" onchange="showOptions('alena')">
                                    <label for="alena">&ensp;Алёна&ensp;</label></br>
                                    <div class="sub-options" id="alena-options"><hr>

                                        <span>&ensp;</span>
                                        <input type="radio" id="alena-neutral" name="selectedEmotion" value="neutral" checked onchange="showAudio('alena-neutral-audio')">
                                        <label class="smiley-label" for="alena-neutral" title="Нейтральная">&ensp;😐</label><span class="smollText">&ensp;нейтральная:</span></br>
                                        <audio id="alena-neutral-audio" class="ear" controls controlslist="nodownload" src="audioSource/alena_neutral.mp3">Ваш браузер не поддерживает аудио</audio><hr>

                                        <span>&ensp;</span>
                                        <input type="radio" id="alena-good" name="selectedEmotion" value="good" onchange="showAudio('alena-good-audio')">
                                        <label class="smiley-label" for="alena-good" title="Радостная">&ensp;😊</label><span class="smollText">&ensp;радостная:</span></br>
                                        <audio id="alena-good-audio" class="ear" controls controlslist="nodownload" src="audioSource/alena_good.mp3">Ваш браузер не поддерживает аудио</audio>

                                    </div><hr class="hr-shadow">

                                    <span>&ensp;<img src="images/rus_16.png" title="Русский язык"></span>
                                    <input type="radio" id="ermil" name="selectedVoice" value="ermil" onchange="showOptions('ermil')">
                                    <label for="ermil">&ensp;Ермил&ensp;</label></br>
                                    <div class="sub-options" id="ermil-options"><hr>

                                        <span>&ensp;</span>
                                        <input type="radio" id="ermil-neutral" name="selectedEmotion" value="neutral" checked onchange="showAudio('ermil-neutral-audio')">
                                        <label class="smiley-label" for="ermil-neutral" title="Нейтральный">&ensp;😐</label><span class="smollText">&ensp;нейтральный:</span></br>
                                        <audio id="ermil-neutral-audio" class="ear" controls controlslist="nodownload" src="audioSource/ermil_neutral.mp3">Ваш браузер не поддерживает аудио</audio><hr>

                                        <span>&ensp;</span>
                                        <input type="radio" id="ermil-good" name="selectedEmotion" value="good" onchange="showAudio('ermil-good-audio')">
                                        <label class="smiley-label" for="ermil-good" title="Радостный">&ensp;😊</label><span class="smollText">&ensp;радостный:</span></br>
                                        <audio id="ermil-good-audio" class="ear" controls controlslist="nodownload" src="audioSource/ermil_good.mp3">Ваш браузер не поддерживает аудио</audio>

                                    </div><hr class="hr-shadow">

                                    <span>&ensp;<img src="images/rus_16.png" title="Русский язык"></span>
                                    <input type="radio" id="jane" name="selectedVoice" value="jane" onchange="showOptions('jane')">
                                    <label for="jane">&ensp;Жанна&ensp;</label></br>
                                    <div class="sub-options" id="jane-options"><hr>
        
                                        <span>&ensp;</span>
                                        <input type="radio" id="jane-neutral" name="selectedEmotion" value="neutral" checked onchange="showAudio('jane-neutral-audio')">
                                        <label class="smiley-label" for="jane-neutral" title="Нейтральная">&ensp;😐</label><span class="smollText">&ensp;нейтральная:</span></br>
                                        <audio id="jane-neutral-audio" class="ear" controls controlslist="nodownload" src="audioSource/jane_neutral.mp3">Ваш браузер не поддерживает аудио</audio><hr>
                                    
                                        <span>&ensp;</span>
                                        <input type="radio" id="jane-good" name="selectedEmotion" value="good" onchange="showAudio('jane-good-audio')">
                                        <label class="smiley-label" for="jane-good" title="Радостная">&ensp;😊</label><span class="smollText">&ensp;радостная:</span></br>
                                        <audio id="jane-good-audio" class="ear" controls controlslist="nodownload" src="audioSource/jane_good.mp3">Ваш браузер не поддерживает аудио</audio>
    
                                    </div><hr class="hr-shadow">

                                    <span>&ensp;<img src="images/rus_16.png" title="Русский язык"></span>
                                    <input type="radio" id="omazh" name="selectedVoice" value="omazh" onchange="showOptions('omazh')">
                                    <label for="omazh">&ensp;Мария&ensp;</label></br>
                                    <div class="sub-options" id="omazh-options"><hr>
        
                                        <span>&ensp;</span>
                                        <input type="radio" id="omazh-neutral" name="selectedEmotion" value="neutral" checked onchange="showAudio('omazh-neutral-audio')">
                                        <label class="smiley-label" for="omazh-neutral" title="Нейтральная">&ensp;😐</label><span class="smollText">&ensp;нейтральная:</span></br>
                                        <audio id="omazh-neutral-audio" class="ear" controls controlslist="nodownload" src="audioSource/omazh_neutral.mp3">Ваш браузер не поддерживает аудио</audio><hr>
        
                                        <span>&ensp;</span>
                                        <input type="radio" id="omazh-evil" name="selectedEmotion" value="evil" onchange="showAudio('omazh-evil-audio')">
                                        <label class="smiley-label" for="omazh-evil" title="Раздражённая">&ensp;😠</label><span class="smollText">&ensp;раздражённая:</span></br>
                                        <audio id="omazh-evil-audio" class="ear" controls controlslist="nodownload" src="audioSource/omazh_evil.mp3">Ваш браузер не поддерживает аудио</audio>
    
                                    </div><hr class="hr-shadow">

                                    <span>&ensp;<img src="images/rus_16.png" title="Русский язык"></span>
                                    <input type="radio" id="filipp" name="selectedVoice" value="filipp" onchange="showOptions('filipp')">
                                    <label for="filipp">&ensp;Филипп&ensp;</label></br>
                                    <div class="sub-options" id="filipp-options"><hr>
        
                                        <span>&ensp;</span>
                                        <input type="radio" id="filipp-neutral" name="" value="neutral" checked onchange="showAudio('filipp-neutral-audio')">
                                        <label class="smiley-label" for="filipp-neutral" title="Нейтральный">&ensp;😐</label><span class="smollText">&ensp;нейтральный:</span></br>
                                        <audio id="filipp-neutral-audio" class="ear" controls controlslist="nodownload" src="audioSource/filipp.mp3">Ваш браузер не поддерживает аудио</audio>
    
                                    </div><hr  class="hr-shadow">

                                    <span>&ensp;<img src="images/rus_16.png" title="Русский язык"></span>
                                    <input type="radio" id="marina" name="selectedVoice" value="marina" onchange="showOptions('marina')">
                                    <label for="marina">&ensp;Ольга&ensp;</label></br>
                                    <div class="sub-options" id="marina-options"><hr>
                            
                                        <span>&ensp;</span>
                                        <input type="radio" id="marina-neutral" name="" value="neutral" checked onchange="showAudio('marina-neutral-audio')">
                                        <label class="smiley-label" for="marina-neutral" title="Нейтральная">&ensp;😐</label>
                                        <span class="smollText">&ensp;нейтральная:</span></br>
                                        <audio id="marina-neutral-audio" class="ear" controls controlslist="nodownload" src="audioSource/marina.mp3">Ваш браузер не поддерживает аудио</audio>
    
                                    </div><hr class="hr-shadow">

                                    <span>&ensp;<img src="images/rus_16.png" title="Русский язык"></span>
                                    <input type="radio" id="madirus" name="selectedVoice" value="madirus" onchange="showOptions('madirus')">
                                    <label for="madirus">&ensp;Дмитрий&ensp;</label></br>
                                    <div class="sub-options" id="madirus-options"><hr>
        
                                        <span>&ensp;</span>
                                        <input type="radio" id="madirus-neutral" name="" value="neutral" checked onchange="showAudio('madirus-neutral-audio')">
                                        <label class="smiley-label" for="madirus-neutral" title="Нейтральный">&ensp;😐</label><span class="smollText">&ensp;нейтральный:</span></br>
                                        <audio id="madirus-neutral-audio" class="ear" controls controlslist="nodownload" src="audioSource/madirus.mp3">Ваш браузер не поддерживает аудио</audio>
    
                                    </div>
                                </figure>
                            </div>
                        </li>
                    </ul>
                    <div>            
                        <ul class="navbar-nav ml-auto">
                            <li class="nav-item dropdown">
                                <a class="nav-link" href="otherLanguagesForAuthorized.php" aria-haspopup="true" aria-expanded="false" title="Выбор голосов для других доступных языков"><img src="images/foreign_languages_32.png"></a>
                            </li>
                            <li class="nav-item dropdown">
                                <a class="nav-link" href="audioPageForAuthorized.php" aria-haspopup="true" aria-expanded="false">Файлы</a>
                            </li>
                            <li class="nav-item dropdown">
                                <a class="nav-link" href="setAccount.php" aria-haspopup="true" aria-expanded="false">Настройки</a>
                            </li>
                            <?php checkAuthenticationAndAuthorizationForUser(); ?>
                            <li class="nav-item dropdown">
                                <a class="nav-link" href="exit.php" aria-haspopup="true" aria-expanded="false" title="Завершить работу">Выйти</a>
                            </li>
                            <?php checkAuthenticationAndAuthorization(); ?>
                        </ul>
                    </div>
                             
                </div>
            </div>
        </nav> 
    </header>
    <main class="averagePage">
        <section class="container_main">
            <div class="text-center m-0 vh-100 d-flex flex-column justify-content-center text-light">
                <h1 class="mainTitleBig display-4"><br/><br/>Преобразуйте ваш текст в аудио!</h1>
                <h2 class="mainTitleSmall"><br/><br/>Преобразуйте ваш текст в аудио!</h2>
                <?php
                    StartDB();
                    checkLewelForSpeechToText();
                    callingFunctionTextToSpeech();
                    EndDB();
                ?> 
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
                    </div>
                    <br/>
                    <textarea id="myTextareaForAuthorized" name="textForAuthorized" class="form-control form-control-lg" placeholder="Введите текст..."></textarea>
                    <br/>
                    <button class="btn-outline-light btn-lg rounded-right" type="submit">Преобразовать</button>
                </div>
                <br/>
            </div>
            </form>                     
        </section>
    </main> 
    <?php require_once "footer.php"; ?>
    <script src="js/myscript.js"></script>
    <script src="js/myscriptForAuthorized.js"></script>
  </body>
</html>