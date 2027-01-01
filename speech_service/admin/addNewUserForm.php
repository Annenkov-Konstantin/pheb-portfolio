<?php session_start(); require_once "../start_mysql.php"; require_once "main.php"; require_once "header.php"; ?>
    <!-- Font Awesome icons (free version)-->
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
    <script src="https://kit.fontawesome.com/0db16b0d7c.js" crossorigin="anonymous"></script>
  </head>
  <style>
      main {
                background-image: url(../images/photo-1503756043224-101dab0dcb30.avif);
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
                                <a class="nav-link" href="indexForAuthorizedAdmin.php" aria-haspopup="true" aria-expanded="false">Вернуться назад</a>
                            </li>
                            <li class="nav-item dropdown">
                                <a class="nav-link" href="../exit.php" aria-haspopup="true" aria-expanded="false">Завершить работу</a>
                            </li>
                        </ul>
                    </div>   
                </div>
            </div>
        </nav>
    </header>
    <main class="averagePage">
        <section class="container">
            <div class="row vh-100">
                <div class="col-12 my-auto">
                    <div class="container h-100">
                        <div class="text-center m-0 vh-100 d-flex flex-column justify-content-center text-light">
                            <h1 class="display-4">Добавить</h1>
                            <p class="lead">нового пользователя:</p>
                            <?php
                                StartDB();
                                $calledFunction = 'addingANewUser';
                                checkForAdminRights($calledFunction);
                                EndDB();
                            ?>
                        </div>                       
                    </div>
                </div>
            </div>
        </section>
    </main>
    <?php require_once "footer.php"; ?>
  </body>
</html>