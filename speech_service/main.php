<?php
ob_start();

// Подключаем автозагрузку Composer (включает phpdotenv)
require_once __DIR__ . '/vendor/autoload.php';

// Загружаем переменные из .env файла
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->load();

// Теперь API-ключ берётся из окружения
$apiKey = getenv('YANDEX_CLOUD_API_KEY');

$yandexURL = "https://tts.api.cloud.yandex.net/speech/v1/tts:synthesize";
$headers = ['Authorization: Api-Key ' . $apiKey];

	//НАЧАЛО: Функция первоначального удаления и создания Таблиц Базы Данных, вызываемая (если не закоментирована) в index.php ----------------------------------
	function InitDB()
	{
		global $db;

				// Создание таблицы Клиенты
				if (mysqli_query($db, "DROP TABLE IF EXISTS Пользователи;") === TRUE)
				{
					print "Таблица Пользователи удалена<br>";
				}
				else
				{
					printf("Ошибка: %s\n", mysqli_error($db));
				}
			
				$SQL = "CREATE TABLE Пользователи 
				( 
				`Код пользователя` INT NOT NULL  AUTO_INCREMENT PRIMARY KEY,
				`Имейл` VARCHAR(50) NOT NULL, 
				`Логин` VARCHAR(50) NOT NULL, 
				`Пароль` VARCHAR(255) NOT NULL,
				`Доступ` int NOT NULL,
				`Регистрация` DATETIME,
				`Дата редактирования` TIMESTAMP NOT NULL
				);";
		
				if (mysqli_query($db, $SQL) === TRUE)
				{
					print "Таблица Пользователи создана<br>";
				}
				else
				{
					printf("Ошибка: %s\n", mysqli_error($db));
				}
				$regTime = time();
				$regTimeFormatted = date('Y-m-d H:i:s', $regTime);
				// Добавляем записи администратора и первого клиента
				$hash_pass1 = password_hash('a', PASSWORD_DEFAULT);
				$hash_pass2 = password_hash('1', PASSWORD_DEFAULT);
				$SQL = "INSERT INTO Пользователи (`Имейл`, `Логин`, `Пароль`, `Доступ`, `Регистрация`) 
									VALUES 	('puerromanus@yandex.ru', 'admin', '".$hash_pass1."', '10', '".$regTimeFormatted."'),
											('pheb@list.ru', 'Костя', '".$hash_pass2."', '1', '".$regTimeFormatted."')						
				";
				
				if (mysqli_query($db, $SQL) === TRUE)
				{
					print "Записи администратора и пользователя в таблицу Пользователи добавлена.<br>";
				}
				else
				{
					printf("Ошибка добавления записи администратора: %s\n", mysqli_error($db));
				}

		if (mysqli_query($db, "DROP TABLE IF EXISTS Файлы;") === TRUE)
		{
			print "Таблица Файлы удалена<br>";
		}
		else
		{
			printf("Ошибка: %s\n", mysqli_error($db));
		}

		$SQL = "CREATE TABLE Файлы ( 
		`Код файла` INT NOT NULL  AUTO_INCREMENT PRIMARY KEY, 
		`Название` VARCHAR(255) NOT NULL,
		`Дата загрузки` DATETIME,
		`Дата редактирования` TIMESTAMP NOT NULL,
        `Код пользователя` INT NOT NULL
		);";

		if (mysqli_query($db, $SQL) === TRUE)
		{
			print "Таблица Файлы создана<br>";
		}
		else
		{
			printf("Ошибка: %s\n", mysqli_error($db));
		}

		if (mysqli_query($db, "DROP TABLE IF EXISTS Переписка;") === TRUE)
		{
			print "Таблица Переписка удалена<br>";
		}
		else
		{
			printf("Ошибка: %s\n", mysqli_error($db));
		}
	
		$SQL = "CREATE TABLE Переписка (
			`Код сообщения` INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
			`Код пользователя` INT NOT NULL,
			`Код администратора` INT NOT NULL,
			`Сообщение` TEXT,
			`Файл переписки` VARCHAR(255) DEFAULT NULL,
			`Дата` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
			`Отправитель` INT NOT NULL,
			`Тип отправителя` ENUM('user', 'admin') NOT NULL
		);";
				
		if (mysqli_query($db, $SQL) === TRUE)
		{
			print "Таблица Переписка создана<br>";
		}
		else
		{
			printf("Ошибка: %s\n", mysqli_error($db));
		}
	}
	//КОНЕЦ: Функция первоначального удаления и создания Таблиц Базы Данных, вызываемая (если не закоментирована) в index.php--------------------------
	
	function checkLewelForSpeechToText()
	{
		global $db;
		$SQL = "SELECT * FROM Пользователи WHERE `Логин` LIKE '".$_SESSION['login']."'";
		if ($result = mysqli_query($db, $SQL)) 
		{
			$row = mysqli_fetch_assoc($result);
			$lewel = $row['Доступ'];
			//print $lewel;
			$quantity = "";
			switch($lewel)
			{
				case 1:
				$quantity = 250;
				print "<p class='lead'>Для зарегистрированных пользователей Вашего уровня доступно ". $quantity ." символов.</p>";
				print "<p id='charCountForAuthorized' class='lead'>Осталось 250 символов</p>";
				break;
				case 2:
				case 3:
				case 4:
				case 5:
				case 6:
				case 7:
				case 8:
				case 9:
				$quantity = 500;
				print "<p class='lead'>Для зарегистрированных пользователей Вашего уровня доступно ". $quantity ." символов.</p>";
				print "<p id='charCountForAuthorized' class='lead'>Осталось 500 символов</p>";
				break;
				case 10:
				$quantity = 5000;
				print "<p class='lead'>Для зарегистрированных пользователей Вашего уровня доступно ". $quantity ." символов.</p>";
				print "<p id='charCountForAuthorized' class='lead'>Осталось 5000 символов</p>";
			}
?>
			<script>let quantity = <?php echo $quantity; ?>;</script>
			<script src="js/myscriptForAuthorized.js"></script>
<?php

		mysqli_free_result($result);
	}
}

function callingFunctionTextToSpeech()
{
    if (isset($_POST['textForAuthorized'])) 
    {
        $selectedVoice = $_POST['selectedVoice'];
        $text = $_POST['textForAuthorized'];
		$speed = $_POST['speed'];
        
        if (isset($_POST['selectedEmotion']))
        {
            $selectedEmotion = $_POST['selectedEmotion'];
            textToSpeechForAuthorized($text, $selectedVoice, $speed, $selectedEmotion);
        }
        else
        {
            textToSpeechForAuthorized($text, $selectedVoice, $speed);
        }
    }
    else if (isset($_POST['textForUnauthorized']))
    {
        $selectedVoice = $_POST['selectedVoice'];
        $text = $_POST['textForUnauthorized'];
		$speed = $_POST['speed'];

        if (isset($_POST['selectedEmotion']))
        {
            $selectedEmotion = $_POST['selectedEmotion'];
            textToSpeechForUnauthorized($text, $selectedVoice, $speed, $selectedEmotion);
        }
        else
        {
            textToSpeechForUnauthorized($text, $selectedVoice, $speed);
        }
	}
}

function callingFunctionTextToSpeechForOtherLanguages()
{
    if (isset($_POST['textForAuthorized'])) 
    {
        $selectedVoice = $_POST['selectedVoice'];
        $text = $_POST['textForAuthorized'];
		$speed = $_POST['speed'];
		$lang = $_POST['lang'];
        
        textToSpeechForAuthorized($text, $selectedVoice, $speed, $lang);

    }
    else if (isset($_POST['textForUnauthorized']))
    {
        $selectedVoice = $_POST['selectedVoice'];
        $text = $_POST['textForUnauthorized'];
		$speed = $_POST['speed'];
		$lang = $_POST['lang'];

        textToSpeechForUnauthorized($text, $selectedVoice, $speed,  $lang);
        
	}
}

function textToSpeechForUnauthorized($text, $selectedVoice, $speed, $selectedEmotion = null, $lang = 'ru-RU') 
{
	global $yandexURL;
    global $headers;

    $audioFilename = 'speech-' . time() . '.mp3'; // Добавлен timestamp для уникальности
    
    $audioFilePath = __DIR__ . "/audioForUnauthorized/" . $audioFilename;

    $post = array(
        'text' => $text,
        'lang' => $lang,
        'voice' => $selectedVoice,
		'speed' =>  $speed
    );
 	// Если эмоция передана, добавляем её в массив $post
 	if ($selectedEmotion !== null) 
	{
		$post['emotion'] = $selectedEmotion;
	}
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_AUTOREFERER, TRUE);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($ch, CURLOPT_CAINFO, __DIR__ . "/certificates/cacert.pem");
    curl_setopt($ch, CURLOPT_URL, $yandexURL);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, TRUE);
    curl_setopt($ch, CURLOPT_HEADER, false);
    if ($post !== false) {
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $post);
    }
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

    $response = curl_exec($ch);
    if (curl_errno($ch)) {
        print "Error: " . curl_error($ch);
    }
    if (curl_getinfo($ch, CURLINFO_HTTP_CODE) != 200) {
        $decodedResponse = json_decode($response, true);
        echo "Error code: " . $decodedResponse["error_code"] . "\r\n";
        echo "Error message: " . $decodedResponse["error_message"] . "\r\n";
    } 
	else 
    {
        if (file_put_contents($audioFilePath, $response) !== false) 
        {
            header("Location: download.php?success=true&file=" . $audioFilename); 
            ob_end_flush();
            exit;
        } 
        else 
        {
			print "<div class='d-flex flex-column justify-content-center'>";  
				print "<p class='lead'>Ошибка при сохранении файла!</p>";
			print "</div>";
            return;
        }
    }
    curl_close($ch);
}

function textToSpeechForAuthorized($text, $selectedVoice, $speed, $selectedEmotion = null, $lang = 'ru-RU') 
{
    global $yandexURL;
    global $headers;
    global $db;

    $audioFilename = 'speech-' . time() . '.mp3'; // Добавлен timestamp для уникальности
    $audioFilePath = __DIR__ . "/audioForAuthorized/" . $audioFilename;

    // Формируем массив $post
    $post = array(
        'text' => $text,
        'lang' => $lang,
        'voice' => $selectedVoice,
		'speed' =>  $speed
    );

    // Если эмоция передана, добавляем её в массив $post
    if ($selectedEmotion !== null) {
        $post['emotion'] = $selectedEmotion;
    }

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_AUTOREFERER, TRUE);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($ch, CURLOPT_CAINFO, __DIR__ . "/certificates/cacert.pem");
    curl_setopt($ch, CURLOPT_URL, $yandexURL);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, TRUE);
    curl_setopt($ch, CURLOPT_HEADER, false);
    if ($post !== false) {
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $post);
    }
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

    $response = curl_exec($ch);
    if (curl_errno($ch)) {
        print "Error: " . curl_error($ch);
    }
    if (curl_getinfo($ch, CURLINFO_HTTP_CODE) != 200) {
        $decodedResponse = json_decode($response, true);
        echo "Error code: " . $decodedResponse["error_code"] . "\r\n";
        echo "Error message: " . $decodedResponse["error_message"] . "\r\n";
    } 
    else 
    {
        if (file_put_contents($audioFilePath, $response) !== false) 
        {

                $codeOfUser = $_SESSION['iduser'];
                $uploadDate = date("Y-m-d H:i:s"); // Добавление текущей даты и времени
                $editTime = time();
                $editTimeFormatted = date('Y-m-d H:i:s', $editTime);
                $SQL = "INSERT INTO Файлы (`Название`, `Дата загрузки`, `Дата редактирования`, `Код пользователя`) 
                        VALUES ('$audioFilename', '$uploadDate', '$editTimeFormatted', $codeOfUser)";
                
                if (mysqli_query($db, $SQL) === TRUE)
                {
                    print "<div class='d-flex flex-column justify-content-center'>";  
                    print "<p class='lead'>Запись файла добавлена.</p>";
                    print "</div>";
                }
                else
                {
                    printf("Ошибка добавления записи файла: %s\n", mysqli_error($db));
                }
                print "<div class='d-flex flex-column justify-content-center'>";  
                print "<p class='lead'>Файл создан. Сейчас вы будете переадресованы на страницу просмотра.</p>";
                print "</div>";                       

                header("Location: audioPageForAuthorized.php");
                ob_end_flush();
                exit;

        }
        else 
        {
            print "<div class='d-flex flex-column justify-content-center'>";  
            print "<p class='lead'>Ошибка при сохранении файла!</p>";
            print "</div>";
            return;
        }
    }
    curl_close($ch);
}

function clear_old_files() 
{
    $expire_time = 86400; // Время через которое файл считается устаревшим через сутки (в сек.)
    $dir =  __DIR__ . "/audioForUnauthorized/";
        
    if (is_dir($dir)) 
    {
        $files = glob($dir . "*");
                
        if ($files) 
        {
            foreach ($files as $file) 
            {
                if (strpos($file, '.') === 0) 
                { 
                    // Пропускаем скрытые файлы
                    continue;
                }
        
                $time = time() - filemtime($file);
        
                if ($time > $expire_time) 
                {
                    unlink($file); 
                }
            }
        } 

    } 
}
   
    // Функция регистрации пользователя, вызываемая в register.php------------------------
	function RegUser() 
	{
		global $db;
		// Проверка данных

		if(!$_POST['user_email']) 
		{
			print "<div class='d-flex flex-column justify-content-center'>";  
				print "<p class='lead'>Не указан имейл!</p>";
			print "</div>";
			return FALSE;
		} 
		elseif(!$_POST['user_login']) 
		{
			print "<div class='d-flex flex-column justify-content-center'>";  
				print "<p class='lead'>Не указан логин!</p>";
			print "</div>";
			return FALSE;
		}
        elseif(!$_POST['user_password']) 
		{
			print "<div class='d-flex flex-column justify-content-center'>";  
				print "<p class='lead'>Не указан пароль!</p>";
			print "</div>";
			return FALSE;
		}
	
		// Проверяем не зарегистрирован ли уже пользователь
		$SQL = "SELECT `Имейл` FROM `Пользователи` WHERE `Имейл` LIKE '".$_POST['user_email']. "'";

		if ($result = mysqli_query($db, $SQL))
		{
			if(mysqli_num_rows($result)) // Если есть пользователь с такими имейлом и логином, то завершаем функцию
			{
				print "<div class='d-flex flex-column justify-content-center'>";  
					print "<p class='lead'>Пользователь с указанным имейлом уже зарегистрирован!</p>";
				print "</div>";
				return FALSE;
			}
		}
		$SQL = "SELECT `Логин` FROM `Пользователи` WHERE `Логин` LIKE '".$_POST['user_login']. "'";
		if($result = mysqli_query($db, $SQL)) 
		{
			// Если есть пользователь с таким логином, то завершаем функцию
			if(mysqli_num_rows($result) > 0) 
			{
				print "<div class='d-flex flex-column justify-content-center'>";  
					print "<p class='lead'>Пользователь с указанным логином уже зарегистрирован!</p>";
				print "</div>";
				return FALSE;
			}
		}
		else
		{
			printf("Ошибка: %s\n", mysqli_error($db));
		} 
			// Если такого пользователя нет, регистрируем его
			$regTime = time();
			$regTimeFormatted = date('Y-m-d H:i:s', $regTime);
			$hash_pass = password_hash($_POST['user_password'], PASSWORD_DEFAULT);
			$SQL = "INSERT INTO `Пользователи` (`Имейл`,`Логин`,`Пароль`,`Доступ`, `Регистрация`)
								  VALUES  ('".$_POST['user_email']. "','".$_POST['user_login']. "','".$hash_pass. "', '1', '".$regTimeFormatted."')";
	
			if (mysqli_query($db, $SQL) === FALSE)
			{
				printf("Ошибка: %s\n", mysqli_error($db));
				return FALSE;
			}
		return TRUE;
	}

	//КОНЕЦ функции регистрации пользователя, вызываемой в register.php------------------------
    // Функция вывода формы авторизации, вызываемая отдельно в index.php и выше в функции CheckLogin();---------------------------------------
	function ShowLogin()
	{
?>
		<form action="indexForAuthorized.php" method="post" >
		    <!-- login input-->
			<div class="input-group mb-3">
				<input id="login" class="form-control form-control-lg" name="userlogin" type="text" placeholder="Введите ваш логин..." value="" data-sb-validations="required"  maxlength=255 size=60/>
				<!-- <div class="invalid-feedback" data-sb-feedback="name:required">Требуется ввести логин</div> -->
			</div>
		        <!-- password input-->
			<div class="input-group mb-3">
				<input class="form-control form-control-lg" id="password" name="userpass" type="password" placeholder="Введите ваш пароль..." value="" data-sb-validations="required"  maxlength=255 size=60/>
				<!-- <div class="invalid-feedback" data-sb-feedback="name:required">Требуется ввести пароль</div> -->
			</div>
					<div class="input-group-append  justify-content-center">
						<button class="btn-outline-light btn-lg rounded-right" name="login" id="submitButton" type="submit">Войти</button>
					</div>
			</form>
<?php
	}
	// КОНЕЦ РАЗДЕЛА: Проверка авторизации, пароля, вывод формы авторизации -----------------------------------------
	// Функция проверки авторизации админа, вызываемая в indexForAuthorized.php--------------------------
	function checkAuthenticationAndAuthorization()
	{   
		require_once "start_mysql.php"; 
		StartDB();
		// Если авторизация уже есть и осуществляется перех админа из админки
		if(isset($_SESSION['login']))
		{
			if(CheckAdminPassword())
			{
				//print "<li class='nav-item mx-0 mx-lg-1'><a class='nav-link py-3 px-0 px-lg-3 rounded textToLowerMore' href='./admin/indexForAuthorized.php'>Администрирование</a></li>";
				print "<li class='nav-item dropdown'><a class='nav-link' href='./admin/indexForAuthorizedAdmin.php' title='Администрирование' aria-haspopup='true' aria-expanded='false'><h6><i class='fa-solid fa-key'></i></h6></a></li>";

			}
			return;
		}
		// Проверка логина при авторизации
		if(isset($_POST['userlogin']))
		{
			$_SESSION['login'] = $_POST['userlogin'];
			$_SESSION['password'] = $_POST['userpass'];
			//print "<br>Логин ".$_SESSION['login'];
			//print "<br>Пароль ".$_SESSION['password'];
			// Проверка пароля
			global $db;
			// Составляем строку запроса
			$SQL = "SELECT * FROM Пользователи WHERE `Логин` LIKE '".$_SESSION['login']."'";

			if ($result = mysqli_query($db, $SQL)) 
			{
				// Если нет пользователя с таким логином, то завершаем функцию
				if(mysqli_num_rows($result)== 0) 
				{
					//print "<p class='masthead-subheading text-reverse font-weight-light mb-0 change-color-animation'>Пара логин-пароль не совпадает!</p>";
					header("Location: exit.php");
					return FALSE;
				}
				// Если логин есть, то проверяем пароль
				$row = mysqli_fetch_assoc($result); 
				if (password_verify($_SESSION['password'], $row['Пароль']))
				{
					//print "<br>Пароль совпадает<br>";
					$_SESSION['iduser']=$row['Код пользователя'];
					if(CheckAdminPassword())
					{
						//print "<li class='nav-item mx-0 mx-lg-1'><a class='nav-link py-3 px-0 px-lg-3 rounded textToLowerMore' href='./admin/indexForAuthorized.php'>Администрирование</a></li>";
						print "<li class='nav-item dropdown'><a class='nav-link' href='./admin/indexForAuthorizedAdmin.php' title='Администрирование' aria-haspopup='true' aria-expanded='false'><h6><i class='fa-solid fa-key'></i></h6></a></li>";
					}
					return TRUE;
				}
			}
			else
			{
				printf("Ошибка: %s\n", mysqli_error($db));
			}
			//unset($_SESSION['user']);
			//print "<p class='masthead-subheading text-reverse font-weight-light mb-0 change-color-animation'>Пара логин-пароль не совпадает!</p>";
		}
		header("Location: exit.php");
		return FALSE;
		EndDB();
	} 
	//КОНЕЦ функции проверки авторизации админа, вызываемой в indexForAuthorized.php--------------------------
	function checkAuthenticationAndAuthorizationForUser()
	{   
		require_once "start_mysql.php"; 
		StartDB();
		// Если авторизация уже есть и осуществляется перех админа из админки
		if(isset($_SESSION['login']))
		{
			if(CheckAdminPassword())
			{
				return;
			}
			else
			{
				print "<li class='nav-item dropdown'>";
					print "<a class='nav-link' href='contacts.php' aria-haspopup='true' aria-expanded='false'>Контакты</a>";
				print "</li>";
			}			
		}
		// Проверка логина при авторизации
		if(isset($_POST['userlogin']))
		{
			$_SESSION['login'] = $_POST['userlogin'];
			$_SESSION['password'] = $_POST['userpass'];
			//print "<br>Логин ".$_SESSION['login'];
			//print "<br>Пароль ".$_SESSION['password'];
			// Проверка пароля
			global $db;
			// Составляем строку запроса
			$SQL = "SELECT * FROM Пользователи WHERE `Логин` LIKE '".$_SESSION['login']."'";

			if ($result = mysqli_query($db, $SQL)) 
			{
				// Если нет пользователя с таким логином, то завершаем функцию
				if(mysqli_num_rows($result)== 0) 
				{
					//print "<p class='masthead-subheading text-reverse font-weight-light mb-0 change-color-animation'>Пара логин-пароль не совпадает!</p>";
					header("Location: exit.php");
					return FALSE;
				}
				// Если логин есть, то проверяем пароль
				$row = mysqli_fetch_assoc($result); 
				if (password_verify($_SESSION['password'], $row['Пароль']))
				{
					//print "<br>Пароль совпадает<br>";
					$_SESSION['iduser']=$row['Код пользователя'];
					if(CheckAdminPassword())
					{
						return;
					}
					else
					{
						print "<li class='nav-item dropdown'>";
							print "<a class='nav-link' href='contacts.php' aria-haspopup='true' aria-expanded='false'>Контакты</a>";
						print "</li>";
					}
					return TRUE;
				}
			}
			else
			{
				printf("Ошибка: %s\n", mysqli_error($db));
			}
			//unset($_SESSION['user']);
			//print "<p class='masthead-subheading text-reverse font-weight-light mb-0 change-color-animation'>Пара логин-пароль не совпадает!</p>";
		}
		EndDB();
	} 
	//Функция проверки пароля при проверке авторизации админа, вызываемая выше в функции CheckAdmin()------------------------------------
	function CheckAdminPassword() 
	{
		global $db;
		$SQL = "SELECT * FROM `Пользователи` WHERE `Логин` LIKE '".$_SESSION['login']."'";
		if ($result = mysqli_query($db, $SQL)) 
		{
		    // Если нет пользователя с таким логином, то завершаем функцию
			if (mysqli_num_rows($result) == 0) 
			{
				//print "<br>Нет такого администратора";
				return false;
			}
			$row = mysqli_fetch_assoc($result);
			// Если логин есть, то проверяем статус
			if ($row['Доступ'] < 10)
			{
				return false;
			}
			// Если логин и статус есть, то проверяем пароль
			if (password_verify($_SESSION['password'], $row['Пароль']))
			{
				//print "<br><p class='masthead-subheading text-reverse font-weight-light mb-0 change-color-animation'>Доступ разрешён!</p><br>";
				return true;
			}
		}
		else
		{
			printf("Ошибка: %s\n", mysqli_error($db));
			return false;
		}	
	}
	
	function EditDB()
	{
		global $db;
		
		$records_per_page = 5; // Количество записей на страницу
		$current_page = isset($_GET['page']) ? (int)$_GET['page'] : 1; // Текущая страница
		$offset = ($current_page - 1) * $records_per_page; // Смещение для SQL-запроса
		
		$user_id = (int)$_SESSION['iduser']; // Преобразуем к целому типу для безопасности
		
		$SQL = "SELECT * FROM Файлы WHERE `Код пользователя` = $user_id ORDER BY `Дата загрузки` DESC LIMIT $offset, $records_per_page"; // Сортировка и ограничение по записям
	
		if($result = mysqli_query($db, $SQL))
		{
			while ($row = mysqli_fetch_assoc($result)) 
			{
				print "<div class='row justify-content-center'><span>";
				printf(htmlspecialchars($row['Название']));
				print "</span><span><a href='editFile.php?id=" . htmlspecialchars($row['Код файла']) . "' title='Открыть для редактирования'><h4><i class='fa-solid fa-pencil'></i></h4></a></span>";
				print "<span><a href='deleteFile.php?id=" . htmlspecialchars($row['Код файла']) . "' title='Удалить из базы данных'><h4><i class='fa-solid fa-trash'></i></h4></a></span></div>"; 
				print "<audio controls src='audioForAuthorized/" . htmlspecialchars($row['Название']) . "' title='" . htmlspecialchars($row['Название']) . "'>Ваш браузер не поддерживает аудио</audio>";
				print "<div class='row justify-content-center'><span><h4><i class='fa-solid fa-ellipsis'></i></h4></span></div><br/>";           
			}
		}
	
		// Вывод навигации
		$count_SQL = "SELECT COUNT(*) as total FROM Файлы WHERE `Код пользователя` = $user_id";
		$count_result = mysqli_query($db, $count_SQL);
		$total_files = mysqli_fetch_assoc($count_result)['total'];
		$total_pages = ceil($total_files / $records_per_page);
		
		print '<div class="row justify-content-center">';
		if ($current_page > 1) {
			$prev_page = $current_page - 1;
			print "&ensp;<a  class='text-light'  href='?page=$prev_page'>&laquo; Предыдущая</a>&ensp; ";
		}
	
		for ($page = 1; $page <= $total_pages; $page++) {
			if ($page == $current_page) {
				print "&ensp;<u>$page</u>&ensp; ";
			} else {
				print "&ensp;<a  class='text-light' href='?page=$page'>$page</a>&ensp; ";
			}
		}
	
		if ($current_page < $total_pages) {
			$next_page = $current_page + 1;
			print "&ensp;<a class='text-light' href='?page=$next_page'>Следующая &raquo;</a>&ensp;";
		}
		print '</div></br>';
	}
	

	//Функция вывода формы для изменения Имени файла, вызываемая в edit.php ---------------------------------

	function EditFile()
	{
		global $db;
	
		// Получение записи
		$id = $_GET['id'];
		$SQL = "SELECT * FROM Файлы WHERE `Код файла`=".$id;
	
		if ($result_item = mysqli_query($db, $SQL)) 
		{
			$row = mysqli_fetch_assoc($result_item);
			$nameWithExtension = $row['Название'];
			
			// Разделение имени файла и его расширения
			$fileInfo = pathinfo($nameWithExtension);
			$name = $fileInfo['filename'];
		}
		else
		{
			printf("Ошибка в запросе: %s\n", mysqli_error($db));
		}
		print "<div class='d-flex flex-column justify-content-center'>";
		print "<h6>'" . $nameWithExtension . "' в</h6><br />";
		print "<form action='updateFile.php' method='post'>";
			print "<div class='input-group mb-3'>";
				print "<input type='hidden' name='id' value='". htmlspecialchars($id, ENT_QUOTES, 'UTF-8') ."'>";
				print "<input class='form-control form-control-lg' name='fileName' value='". htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ."' maxlength=255 size=60><span>.mp3</span>"; 
			print "</div>";
			print "<div class='input-group-append justify-content-center'>";
				print "<button class='btn-outline-light btn-lg rounded-right' id='submitButton' type='submit' value='Изменить'>Изменить</button>";
			print "</div>";
		print "</form>";
	}
		//КОНЕЦ функции вывода формы для изменения Имени файла, вызываемой в edit.php ---------------------------------


//Функция вывода таблицы данных пользователя с возможностью редактирования----------------

function editAccount() 
{
	
	global $db;
	
	$SQL = "SELECT * FROM Пользователи WHERE `Код пользователя` = " . $_SESSION['iduser'];
  
	if ($result = mysqli_query($db, $SQL)) 
	{
	  if (mysqli_num_rows($result) > 0) 
	  {
		$row = mysqli_fetch_assoc($result);
  
		print "<table id='editAccountTable'>";
		print "<tr><th>Имейл:</th><td>" . $row['Имейл'] . "</td><td><a href='editEmail.php?id=".$row['Код пользователя']."' title='Открыть для редактирования'><h4><i class='fa-solid fa-pencil'></i></h4></a></td></tr>";
		print "<tr><th>Логин:</th><td>" . $row['Логин'] . "</td><td><a href='editLogin.php?id=".$row['Код пользователя']."' title='Открыть для редактирования'><h4><i class='fa-solid fa-pencil'></i></h4></a></td></tr></table>";
  
		// Обработка изменения пароля
		if(isset($_POST['change'])) 
		{
			if(empty($_POST['newPassword']) || empty($_POST['newPassword_again'])) 
			{ 
				print "<div class='d-flex flex-column justify-content-center'>";  
					print "<p class='lead'>Поле не может быть пустым!</p>";
				print "</div>";
				header('Refresh: 3; URL = setAccount.php');  
			} 
			else 
			{ 
				// Проверяем совпадение паролей
				if ($_POST['newPassword'] === $_POST['newPassword_again']) 
				{
					$res = ChangePass($row['Код пользователя']); 
					if($res) 
					{
						print "<div class='d-flex flex-column justify-content-center'>";
							print "<p class='lead'>Ваш пароль изменён!</p>";
						print "</div>"; 
						header('Refresh: 3; URL = setAccount.php');                                
					} 
					else 
					{
						print "<div class='d-flex flex-column justify-content-center'>";
							print "<p class='lead'>Во время изменения пароля произошли ошибки!</p>";
						print "</div>"; 
						header('Refresh: 3; URL = setAccount.php');
					}    
				} 
				else 
				{
					print "<div class='d-flex flex-column justify-content-center'>";  
						print "<p class='lead'>Введенные пароли не совпадают!</p>";
					print "</div>";
					header('Refresh: 3; URL = setAccount.php');
				}
			}  
		}
		else
		{
			print "<div class='row justify-content-center'><span><h4><i class='fa-solid fa-ellipsis'></i></h4></span></div><br/>";
			print "<div class='d-flex flex-column justify-items-center'>";  
				print "<p class='lead'>Смена пароля:</p>";
			print "</div>";
			print "<form action='' method='post'><br />"; 
				print "<div class='input-group mb-3'>";
					print "<input class='form-control form-control-lg' id='newPassword' name='newPassword'  size='20' type='user_password' placeholder='Введите новый пароль...' value='' maxlength=255><br />";
				print "</div>";
				print "<div class='input-group mb-3'>";
					print "<input class='form-control form-control-lg' id='newPassword_again' name='newPassword_again'  size='20' type='password_again' placeholder='Повторите новый пароль...' value='' maxlength=255><br />";
				print "</div>";
				print "<div class='input-group-append justify-content-center'>";
					print "<button class='btn-outline-light btn-lg rounded-right' id='submitButton' type='submit'   name='change' value='Изменить'>Изменить</button>";
				print "</div>";
			print "</form>";
	  
		}
	  }
	}
  }

function ChangePass($userId)
{ 
	// Добавляем параметр $userId
	global $db;
	$hash_pass = password_hash($_POST['newPassword'], PASSWORD_DEFAULT);
  
	// Исправленный SQL-запрос
	$SQL = "UPDATE Пользователи SET `Пароль` = '$hash_pass' WHERE `Код пользователя` = $userId";
  
	if (mysqli_query($db, $SQL) === FALSE) {
	  printf("Ошибка: %s\n", mysqli_error($db));
	  return FALSE;
	}
	return TRUE;
  }
  
  //Функция вывода формы для изменения Имени файла, вызываемая в edit.php ---------------------------------
	function EditEmail()
	{
		global $db;
	
		// Получение записи
		$id = $_GET['id'];
		$SQL = "SELECT * FROM Пользователи WHERE `Код пользователя`=".$id;
	
		if ($result_item = mysqli_query($db, $SQL)) 
		{
			$row = mysqli_fetch_assoc($result_item);
			$email = $row['Имейл'];	
		}
		else
		{
			printf("Ошибка в запросе: %s\n", mysqli_error($db));
		}
			print "<div class='d-flex flex-column justify-items-center'>";
				print "<h6 class='justify-content-center'>" . $email . " </h6><br />";
				print "<form action='updateEmail.php' method='post'>"; 
					print "<div class='input-group mb-3'>";
						print "<input type='hidden' name='id' value='". $id ."'>";
						print "<input  id='newUserEmail' class='form-control form-control-lg' name='newUserEmail'  type='text' value='' maxlength=255  placeholder='новый@имейл' >"; 
					print "</div>";
					print "<div class='input-group-append justify-content-center'>";
						print "<button class='btn-outline-light btn-lg rounded-right' id='submitButton' type='submit' value='Изменить'>Изменить</button>";
					print "</div>";
				print "</form>";
			print "</div>";
	}
		//КОНЕЦ функции вывода формы для изменения Имени файла, вызываемой в edit.php ---------------------------------

	function EditLogin()
	{
		global $db;
	
		// Получение записи
		$id = $_GET['id'];
		$SQL = "SELECT * FROM Пользователи WHERE `Код пользователя`=".$id;
	
		if ($result_item = mysqli_query($db, $SQL)) 
		{
			$row = mysqli_fetch_assoc($result_item);
			$login = $row['Логин'];	
		}
		else
		{
			printf("Ошибка в запросе: %s\n", mysqli_error($db));
		}
		print "<div class='d-flex flex-column justify-items-center'>";
			print "<h6>'" . $login . "' </h6><br />";
			print "<form action='updateLogin.php' method='post'>"; 
				print "<div class='input-group mb-3'>";
					print "<input type='hidden' name='id' value='". $id ."'>";
					print "<input  id='newUserLogin' class='form-control form-control-lg' name='newUserLogin'  type='text' value='' maxlength=255  placeholder='новый логин' >"; 
				print "</div>";
				print "<div class='input-group-append justify-content-center'>";
					print "<button class='btn-outline-light btn-lg rounded-right' id='submitButton' type='submit' value='Изменить'>Изменить</button>";
				print "</div>";
			print "</form>";
		print "</div>";
	}
	

?>


