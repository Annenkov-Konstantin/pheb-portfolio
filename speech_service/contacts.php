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
                    <div class="d-md-block">            
                        <ul class="navbar-nav ml-auto">
                            <li class="nav-item dropdown">
                                <a class="nav-link" href="indexForAuthorized.php" aria-haspopup="true" aria-expanded="false">Вернуться на главную</a>
                            </li>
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
    <main class="averagePage">
        <section class="container_main">
            <div class="row vh-100">
                <div class="col-12 my-auto">
                    <div class="container h-100">
                        <div class="text-center m-0 vh-100 d-flex flex-column justify-content-center text-light">
                            <h1 class="mainTitleBig display-4">Переписка с администратором:</h1>
                            <h2 class="mainTitleSmall">Переписка с администратором:</h2><br/>
                            <div id="messagesContainer" class="messages-container text-light overflow-auto">
                                <?php 
                                /*StartDB();
                                $userId = $_SESSION['iduser'];
                                
                                $adminId = 1; // Код администратора
                                $sql = "SELECT `Сообщение`, `Дата`, `Отправитель`, `Тип отправителя`, `Файл переписки` FROM Переписка WHERE `Код пользователя` = '$userId' AND `Код администратора` = '$adminId' ORDER BY `Дата` DESC";
                                //$sql = "SELECT `Сообщение`, `Дата`, `Отправитель`, `Файл переписки` FROM Переписка WHERE `Код пользователя` = '$userId' AND `Код администратора` = '$adminId' ORDER BY `Дата` DESC";
                                $result = mysqli_query($db, $sql);
                                while ($row = mysqli_fetch_assoc($result)) 
                                {
                                    $sender = $row['Тип отправителя'] === 'user' ? 'Вы:' : 'Администратор:';
                                    $senderClass = $row['Тип отправителя'] === 'user' ? 'user-sender' : 'admin-sender';
                                    echo '<div class="message">';
                                    echo '<span class="message-sender ' . $senderClass . '">' . $sender . '</span>';
                                    echo '<span class="message-date">' . $row['Дата'] . '</span>';
                                    echo '<p class="message-text">' . htmlspecialchars($row['Сообщение']) . '</p>';

                                    if ($row['Файл переписки']) 
                                    {
                                        $uploadFileDir = __DIR__ . "/uploaded_files/";
                                        $fileName = htmlspecialchars($row['Файл переписки']);
                                        $filePath = $uploadFileDir . $fileName;
                                        $fileExtension = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));
                                        if (in_array($fileExtension, ['jpeg', 'jpg', 'bmp'])) 
                                        {
                                            $fullUrl = "http://" . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']; 
                                            $fileUrl = substr($fullUrl, 0, strrpos($fullUrl, '/')) . '/uploaded_files/' . $fileName;
                                            echo '<a href="' . $fileUrl . '"target="_blank">Просмотр изображения</a>';     
                                        } 
                                        elseif ($fileExtension === 'pdf') 
                                        {
                                            $fullUrl = "http://" . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']; 
                                            $fileUrl = substr($fullUrl, 0, strrpos($fullUrl, '/')) . '/uploaded_files/' . $fileName;
                                            echo '<a href="' . $fileUrl . '"target="_blank">Открыть PDF</a>'; 
                                        }
                                    }
                                    echo '</div>';
                                }
                                EndDB();*/
                                ?>
                            </div><br/>
    <form id="messageForm" action="send_message.php" method="post" enctype="multipart/form-data">
        <label for="message"><h1 class="mainTitleBig display-4">Написать новое сообщение:</h1><h2 class="mainTitleSmall">Написать новое сообщение:</h2></label>                              
        <textarea id="message" class="form-control form-control-lg" name="message" placeholder="Введите сообщение..."></textarea><br>
        <label for="file-upload-button" class="custom-file-upload"><span class="upload-text">Выберите файл</span></label>
        <input type="file" id="file-upload-button" name="uploadedFile" accept=".jpeg,.jpg,.bmp,.pdf">
        <button class="btn-outline-light btn-lg rounded-right" type="submit">Отправить</button>
    </form>


                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <?php require_once "footer.php"; ?>
    <script src="js/messages.js"></script>
    

    
  </body>
</html>
