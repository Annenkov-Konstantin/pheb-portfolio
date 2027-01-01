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
                                <a class="nav-link" href="contacts.php" aria-haspopup="true" aria-expanded="false">Вернуться назад</a>
                            </li>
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
                                            if ($_SERVER['REQUEST_METHOD'] === 'POST') 
                                            {
                                                StartDB();
                                                if (!$db) 
                                                {
                                                    echo "Ошибка подключения к базе данных: " . mysqli_connect_error();
                                                    exit;
                                                }
                                                
                                                $userId = $_SESSION['iduser'];
                                                $adminId = 1; // Код администратора
                                                $senderType = 'user'; // Тип отправителя для пользователя
                                                $sql = "SELECT `Логин` FROM Пользователи WHERE `Код пользователя` = '$userId'";
                                                $result = mysqli_query($db, $sql);
                                                $row = mysqli_fetch_assoc($result);
                                                $user = $row['Логин'];
                                                mysqli_free_result($result);
                                                $email = "puerromanus@yandex.ru";
                                                $message = isset($_POST['message']) ? mysqli_real_escape_string($db, htmlspecialchars($_POST['message'])) : '';
                                                $filePath = null;
                                                $fileName = null;
                                            
                                                // Проверка загрузки файла
                                                if (isset($_FILES['uploadedFile']) && $_FILES['uploadedFile']['error'] === UPLOAD_ERR_OK) 
                                                {
                                                    $fileTmpPath = $_FILES['uploadedFile']['tmp_name'];
                                                    $fileName = $userId . time() . $_FILES['uploadedFile']['name'];
                                                    $fileSize = $_FILES['uploadedFile']['size'];
                                                    $fileType = $_FILES['uploadedFile']['type'];
                                                    $fileNameCmps = explode(".", $fileName);
                                                    $fileExtension = strtolower(end($fileNameCmps));
                                            
                                                    $allowedfileExtensions = array('jpeg', 'jpg', 'bmp', 'pdf');
                                                    if (in_array($fileExtension, $allowedfileExtensions)) 
                                                    {
                                                        $uploadFileDir = __DIR__ . "/uploaded_files/";
                                                        if (!is_dir($uploadFileDir)) 
                                                        {
                                                            mkdir($uploadFileDir, 0777, true); // Создаем директорию, если её нет
                                                        }
                                                        $dest_path = $uploadFileDir . $fileName;
                                            
                                                        if (move_uploaded_file($fileTmpPath, $dest_path)) 
                                                        {
                                                            $filePath = $dest_path;
                                                        } 
                                                        else 
                                                        {
                                                            echo 'Ошибка при перемещении загруженного файла.';
                                                            exit;
                                                        }
                                                    } 
                                                    else 
                                                    {
                                                        echo 'Недопустимый формат файла. Разрешены только ' . implode(', ', $allowedfileExtensions);
                                                        exit;
                                                    }
                                                }

                                                if (!empty($message) || !empty($fileName)) 
                                                {
                                                    $sql = "INSERT INTO Переписка (`Код пользователя`, `Код администратора`, `Сообщение`, `Отправитель`, `Тип отправителя`, `Файл переписки`)
                                                                        VALUES ('$userId', '$adminId', '$message', '$userId', '$senderType', '$fileName')";
                                                                        $to = $email; // емайл получателя
                                                                        $tema = "Новое сообщение на сайте: http://pheb.ru/speech_service/index.php от $user"; // тема полученного емайла
                                                                        $emeilMessage .= "Сообщение: Вы получили новое сообщение от $user на сайте: http://pheb.ru/speech_service/index.php С уважением! $user"; //полученное из формы name=message
                                                                        $headers = 'MIME-Version: 1.0' . "\r\n"; // заголовок соответствует формату плюс символ перевода строки
                                                                        $headers .= 'Content-type: text/html; charset=utf-8' . "\r\n"; // указывает на тип посылаемого контента
                                                                        mail($to, $tema, $emeilMessage, $headers); //отправляет получателю на емайл значения переменных
                                                }
                                                elseif(!empty($message) || empty($fileName))
                                                {
                                                    $sql = "INSERT INTO Переписка (`Код пользователя`, `Код администратора`, `Сообщение`, `Отправитель`, `Тип отправителя`)
                                                                               VALUES ('$userId', '$adminId', '$message', '$userId', '$senderType')";
                                                                               $to = $email; // емайл получателя
                                                                               $tema = "Новое сообщение на сайте: http://pheb.ru/speech_service/index.php от $user"; // тема полученного емайла
                                                                               $emeilMessage .= "Сообщение: Вы получили новое сообщение от $user на сайте: http://pheb.ru/speech_service/index.php С уважением! $user"; //полученное из формы name=message
                                                                               $headers = 'MIME-Version: 1.0' . "\r\n"; // заголовок соответствует формату плюс символ перевода строки
                                                                               $headers .= 'Content-type: text/html; charset=utf-8' . "\r\n"; // указывает на тип посылаемого контента
                                                                               mail($to, $tema, $emeilMessage, $headers); //отправляет получателю на емайл значения переменных
                                                }
                                                elseif(empty($message) || !empty($fileName))
                                                {
                                                    $sql = "INSERT INTO Переписка (`Код пользователя`, `Код администратора`, `Сообщение`, `Отправитель`, `Тип отправителя`, `Файл переписки`)
                                                                               VALUES ('$userId', '$adminId', NULL, '$userId', '$senderType', '$fileName')";
                                                                               $to = $email; // емайл получателя
                                                                               $tema = "Новое сообщение на сайте: http://pheb.ru/speech_service/index.php от $user"; // тема полученного емайла
                                                                               $emeilMessage .= "Сообщение: Вы получили новое сообщение от $user на сайте: http://pheb.ru/speech_service/index.php С уважением! $user"; //полученное из формы name=message
                                                                               $headers = 'MIME-Version: 1.0' . "\r\n"; // заголовок соответствует формату плюс символ перевода строки
                                                                               $headers .= 'Content-type: text/html; charset=utf-8' . "\r\n"; // указывает на тип посылаемого контента
                                                                               mail($to, $tema, $emeilMessage, $headers); //отправляет получателю на емайл значения переменных
                                                }                                                  
                                                else 
                                                {
                                                    echo "<div class='d-flex flex-column justify-content-center'>";
                                                    echo "<p class='lead'>Ошибка: сообщение или файл должны быть переданы!</p>";
                                                    echo "</div>";
                                                    exit;
                                                }
                                            
                                                if (mysqli_query($db, $sql)) 
                                                {
                                                    echo "<div class='d-flex flex-column justify-content-center'>";
                                                    echo "<p class='lead'>Сообщение отправлено!</p>";
                                                    echo "</div>";
                                                } 
                                                else 
                                                {
                                                    echo "Ошибка: " . mysqli_error($db);
                                                }
                                            } 
                                            else 
                                            {
                                                echo "<div class='d-flex flex-column justify-content-center'>";
                                                echo "<p class='lead'>Неправильный метод запроса!</p>";
                                                echo "</div>";
                                            }
                                            EndDB();
                                            header('Refresh: 2; URL = contacts.php');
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

