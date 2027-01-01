<?php
session_start();    require_once "../start_mysql.php"; require_once "header.php";  require_once "main.php";?>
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
                    <ul  id="chatForUser" class="navbar-nav">
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="layoutDd" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Написать администратору</a>       
                            <div  id="messages" class="dropdown-menu messages" aria-labelledby="themesDd">
                                    <form id="messageForm" action="send_message.php"  method="post">
                                        <textarea id="message"  name="message"  placeholder="Введите сообщение..."></textarea><br>
                                        <button type="submit">Отправить</button>
                                    </form>
                            </div>
                        </li>
                    </ul>
                    <div class="d-md-block">            
                        <ul class="navbar-nav ml-auto">
                            <li class="nav-item dropdown">
                                <a class="nav-link" href="setAccount.php" aria-haspopup="true" aria-expanded="false">Вернуться назад</a>
                            </li>
                            <li class="nav-item dropdown">
                                <a class="nav-link" href="indexForAuthorized.php" aria-haspopup="true" aria-expanded="false">Вернуться на главную</a>
                            </li>
                            <li class="nav-item dropdown">
                                <a class="nav-link" href="exit.php" aria-haspopup="true" aria-expanded="false">Завершить работу</a>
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
                            <div class="row">
                                <div class="col-lg-4 col-sm-6 mx-auto">
                                    <div class="d-flex flex-column mb-3"> 
                                        <div class="d-flex  justify-content-center"> 
                                            <?php
                                                StartDB();
                                                $calledFunction = 'send_admin_messages';
                                                checkForAdminRights($calledFunction);
                                            ?>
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
