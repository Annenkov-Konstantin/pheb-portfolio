<?php
	$APIkey = 'a1a8fb'; // Введите сюда API key с сайта https://www.screenshotmachine.com/
	//НАЧАЛО: Функция первоначального удаления и создания Таблиц Базы Данных, вызываемая (если не закоментирована) в indexForAuthorized.php ----------------------------------
	function InitDB()
	{
		global $db;

		if (mysqli_query($db, "DROP TABLE IF EXISTS Закладки;") === TRUE)
		{
			print "Таблица Закладки удалена<br>";
		}
		else
		{
			printf("Ошибка: %s\n", mysqli_error($db));
		}
	
		if (mysqli_query($db, "DROP TABLE IF EXISTS Группы;")  === TRUE)
		{
			print "Таблица Группы удалена<br>";
		}
		else
		{
			printf("Ошибка: %s\n", mysqli_error($db));
		}
	
	
		$SQL = "CREATE TABLE Закладки ( 
		`Код закладки` INT NOT NULL  AUTO_INCREMENT PRIMARY KEY, 
		`Закладка` VARCHAR(255) NOT NULL, 
		`Адрес` VARCHAR(2048) NOT NULL, 
		`Скриншот` VARCHAR(255) DEFAULT NULL,
		`Код клиента` INT NOT NULL,
		`Код группы` INT NOT NULL
		);";

		if (mysqli_query($db, $SQL) === TRUE)
		{
			print "Таблица Закладки создана<br>";
		}
		else
		{
			printf("Ошибка: %s\n", mysqli_error($db));
		}
	
		$SQL = "CREATE TABLE Группы ( 
		`Код группы` INT NOT NULL  AUTO_INCREMENT PRIMARY KEY, 
		`Группа` VARCHAR(50) NOT NULL,
		`Код клиента` INT NOT NULL)
		";
	
		if (mysqli_query($db, $SQL) === TRUE)
		{
			print "Таблица Группы создана<br>";
		}
		else
		{
			printf("Ошибка создания таблицы 'Группы': %s\n", mysqli_error($db));
		}
	
				// Добавление групп
			$SQL = "INSERT INTO Группы (`Группа`, `Код клиента` ) 
								VALUES ('Общая', '1'),
										('Музыка', '1'),
									   ('Программирование', '1'),
									   ('Иностранные языки', '1'),
									   ('Путешествия', '1'),
									   ('Новости', '1'),
									   ('История', '1'),
									   ('Образование', '1')
			";

		if (mysqli_query($db, $SQL) === TRUE)
		{
			print "Записи в таблицу Группы добавлена.<br>";
		}
		else
		{
			printf("Ошибка: %s\n", mysqli_error($db));
		}
	
	
		// Создание таблицы Клиенты
		if (mysqli_query($db, "DROP TABLE IF EXISTS Клиенты;") === TRUE)
		{
			print "Таблица Клиенты удалена<br>";
		}
		else
		{
			printf("Ошибка: %s\n", mysqli_error($db));
		}
	
		$SQL = "CREATE TABLE Клиенты 
		( 
		`Код клиента` INT NOT NULL  AUTO_INCREMENT PRIMARY KEY, 
		`Логин` VARCHAR(50) NOT NULL, 
		`Пароль` VARCHAR(255) NOT NULL,
		`Доступ` int NOT NULL,
		`Регистрация` TIMESTAMP NOT NULL
		);";

		if (mysqli_query($db, $SQL) === TRUE)
		{
			print "Таблица Клиенты создана<br>";
		}
		else
		{
			printf("Ошибка: %s\n", mysqli_error($db));
		}

		// Добавляем записи администратора и первого клиента
		$hash_pass1 = password_hash('a', PASSWORD_DEFAULT);
		$hash_pass2 = password_hash('1', PASSWORD_DEFAULT);
		$SQL = "INSERT INTO Клиенты (`Логин`, `Пароль`, `Доступ`) 
							VALUES 	('admin', '".$hash_pass1."', '10'),
									('user', '".$hash_pass2."', '1')						
		";
		
		if (mysqli_query($db, $SQL) === TRUE)
		{
			print "Записи администратора и usera в таблицу Клиенты добавлена.<br>";
		}
		else
		{
			printf("Ошибка добавления записи администратора: %s\n", mysqli_error($db));
		}
	}
	//КОНЕЦ: Функция первоначального удаления и создания Таблиц Базы Данных, вызываемая (если не закоментирована) в indexForAuthorized.php--------------------------


	// НАЧАЛО: Проверка авторизаци, пароля, вывод формы авторизации -----------------------------------------

	// Функция проверки авторизации, вызываемая в indexForAuthorized.php ---------------------------------------

/*	function CheckLogin()
	{
		// Если авторизация есть
		if(isset($_SESSION['login']))
		{
			ShowSites();
			return;
		}
		// Проверка логина
		if(isset($_POST['userlogin']))
		{
			//$_SESSION['login'] = $_POST['userlogin'];
			//$_SESSION['password'] = $_POST['userpass'];
			//print "<br>Логин ".$_SESSION['login'];
			//print "<br>Пароль ".$_SESSION['password'];
			// Проверка пароля
			if(CheckPassword())
			{
				ShowSites();
			}
			else
			{
				//print "<p class='masthead-subheading text-reverse font-weight-light mb-0 change-color-animation'>Доступ запрещен!</p>";
				//print "<p class='masthead-subheading text-reverse font-weight-light mb-0 change-color-animation'><a href='index.php' class='masthead-subheading text-reverse font-weight-light mb-0 change-color-animation'><br>Введите логин и пароль повторно, нажав сюда!</a></p>";
				header("Location: exit.php");
			}
		}
		else
		{
			header("Location: exit.php");
			//ShowLogin();
		}
	}

	// Функция проверки пароля, вызываемая выше в функции CheckLogin(); --------------------------------
	function CheckPassword() 
	{
		global $db;
		// Составляем строку запроса
		$SQL = "SELECT * FROM Клиенты WHERE `Логин` LIKE '".$_SESSION['login']."'";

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
				$_SESSION['iduser']=$row['Код клиента'];
				return TRUE;
			}
		}
		else
		{
			printf("Ошибка: %s\n", mysqli_error($db));
		}
		//unset($_SESSION['user']);
	    //print "<p class='masthead-subheading text-reverse font-weight-light mb-0 change-color-animation'>Пара логин-пароль не совпадает!</p>";
	    header("Location: exit.php");
		return FALSE;
	}*/
	// Функция вывода формы авторизации, вызываемая отдельно в index.php и выше в функции CheckLogin();---------------------------------------
	function ShowLogin()
	{
?>
		<section class="indexForAuthorizedForm" id="">
			
			<div class="serviceOfBookmarksEntrancePage">

				<form id="indexForAuthorizedForm" action="indexForAuthorized.php" method="post" >
		            <!-- login input-->
					<div class="left-cide">
						<p class="masthead-subheading text-reverse font-weight-light mb-0 change-color-animation textAlignFrom400px">Еще не зарегистрированы? Для возможности использования сервиса пройдите регистрацию.</p>
					</div>
					<div class="form-floating mb-3">

						<input id="login" class="form-control" name="userlogin" type="text" placeholder="Enter your login..." value="" data-sb-validations="required" />
						<label for="login">Ваш логин</label>
						<div class="invalid-feedback" data-sb-feedback="name:required">Требуется ввести логин</div>
					</div>

		           <!-- password input-->
					<div class="form-floating mb-3">
						<input class="form-control" id="password" name="userpass" type="password" placeholder="Enter your password..." value="" data-sb-validations="required" />
						<label for="password">Ваш пароль</label>
						<div class="invalid-feedback" data-sb-feedback="name:required">Требуется ввести пароль</div>
					</div>
					<div class="right-cide">
						<button class="btn btn-primary btn-xl" name="login" id="submitButton" type="submit">Войти</button>
					</div>

				</form>
			</div>
		</section>
<?php
	}
	// КОНЕЦ РАЗДЕЛА: Проверка авторизации, пароля, вывод формы авторизации -----------------------------------------

	// Функция вывода скриншотов сайтов, вызываемая выше в функции CheckLogin(); ----------------------------
	function ShowSites()
	{
		global $db;
		if (isset($_POST['selectedGroup'])) 
		{
			$group = $_POST['selectedGroup'];
			$SQL = "SELECT * FROM Закладки WHERE `Код клиента` = ".$_SESSION['iduser'] . " AND `Код группы` = $group";
			//print $SQL;
			if ($result = mysqli_query($db, $SQL)) 
			{
				// выполнение запроса к базе данных
				$SQLGROUP = "SELECT `Группа` FROM Группы WHERE `Код группы` = $group";
				$result_for_view = mysqli_query($db, $SQLGROUP);
				$rowForView = mysqli_fetch_assoc($result_for_view);
				$showSelectedGroup = $rowForView['Группа'];
				print "<h2 class='page-section-heading text-center text-uppercase text-secondary entrance-for-autherized mb-0'>Закладки группы <i>'".$showSelectedGroup."':</i></h2>";
				print "<div class='divider-custom'>";
				print "<div class='divider-custom-line'></div>";
				print "<div class='divider-custom-icon'><i class='fa-brands fa-sistrix'></i></div>";
				print "<div class='divider-custom-line'></div></div>";
				//printf ("Число строк в запросе: %d<br>", mysqli_num_rows($result));
				// Выборка результатов запроса 
				print "<div class='flex-container'>";
				while( $row = mysqli_fetch_assoc($result) )
				{ 
					$url = 'http://'.$row['Адрес'];
					print "<div class='flex-item'><a href='".$url."'><img class='img-fluid img-of-site' src='".$row['Скриншот']."'></a></div>";
				} 
				mysqli_free_result($result_for_view);
				print "</div>";
			}
			else
			{
				printf("Ошибка в запросе: %s\n", mysqli_error($db));
			}
		} 
		else
		{
			justShowAll();
		}
?>
			<form id="formForSelectGroup" action="show_all_files_name.php" method="post">
				<!-- Other form elements -->
				<input type="hidden" name="iduser" value="<?php echo $_SESSION['iduser']; ?>">
				<button class="btn btn-primary btn-xl buttonMargin" type="submit" id="showAllBookmarksButton">Отобразить все закладки</button>
			</form><br /><br />
<?php
		  print "<h5 class='page-section-heading text-center text-uppercase text-secondary entrance-for-autherized mb-0'>Поиск по имени:</h5>";
		  print "<div class='divider-custom'>";
		  print "<div class='divider-custom-line'></div>";
		  print "<div class='divider-custom-icon'><i class='fa-solid fa-file-signature'></i></div>";
		  print "<div class='divider-custom-line'></div></div><div id='searchNameOfBookmark'>";
		  echo  "<div class='form-floating mb-3'><form class='form-floating'><input id='searchInput'class='form-control' type='text' placeholder='Введите текст для поиска'><label for='searchInput'>Введите имя сайта для отображения по имени: </label></div></form></div><br />";
  
		   // JavaScript для AJAX-запроса
		  echo "<script src='https://code.jquery.com/jquery-3.6.0.min.js'></script>";
		  echo "<script>
		  $(document).ready(function(){
			let originalResults; // Переменная для хранения исходных результатов
			let originalTitle; // Переменная для хранения исходного заголовка
		  
			// Сохраняем исходные результаты и заголовок при загрузке страницы
			originalResults = $('.flex-container').html();
			originalTitle = $('#mainTitle').html();
								  
			$('#searchInput').on('input', function() {
			  let query = $(this).val();
			  // Изменяем заголовок перед отправкой запроса
			  //$('#mainTitle').html('Идет поиск...');
		  
			  if(query !== '') {
				// Отправляем AJAX-запрос на сервер
				$.ajax({
				  url: 'searchBookmarks.php', // Файл-обработчик для поиска закладок
				  method: 'POST',
				  data: {query: query}, // Передаем поисковой запрос на сервер
				  success: function(searchResults) {
					// Если результатов нет, выводим 'Ничего не найдено!'
					if (searchResults.length === 0) {
					  $('#mainTitle').html('Ничего не найдено!');
					  $('.flex-container').html(''); // Очищаем контейнер с результатами
					} else {
					  $('.flex-container').html(searchResults);
					  $('#mainTitle').html('Закладки, соответствующие Вашему запросу:');
					}
				  },
				  error: function() {
					// Обработка ошибок в случае неудачного запроса
					console.log('Ошибка при выполнении запроса!');
				  }
				});
			  } else {
				// Восстанавливаем все исходные результаты и заголовок
				$('.flex-container').html(originalResults);
				$('#mainTitle').html(originalTitle);
			  }
			});
		  });
		  </script>";

		print "<h5 class='page-section-heading text-center text-uppercase text-secondary entrance-for-autherized mb-0'>Поиск по группам:</h5>";
		print "<div class='divider-custom'>";
		print "<div class='divider-custom-line'></div>";
		print "<div class='divider-custom-icon'><i class='fa-solid fa-layer-group'></i></div>";
		print "<div class='divider-custom-line'></div></div>";

		  		// Получение списка групп из базы данных
		$groupOptions = ''; // переменная для хранения HTML-кода опций
		$SQL = "SELECT * FROM Группы";
		if ($result = mysqli_query($db, $SQL)) 
		{
		  while ($row = mysqli_fetch_assoc($result)) 
		  {
			$groupOptions .= "<option value=\"{$row['Код группы']}\">{$row['Группа']}</option>";
		  }
		  mysqli_free_result($result);
		}
?>		
		<script src="js/scripts.js"></script>
		<form id="formForSelectGroup" class="" action="indexForAuthorized.php" method="post" >
            <!-- Выпадающий список для выбора группы -->
      		<div>
				<div class="left-cide">
					<label for="groupSelect" class="masthead-subheading text-reverse font-weight-light mb-0 change-color-animation textAlignFrom400px marginBottom">Выберите тему для отображения по группам: </label>
				</div>
        		<select id="groupSelect"  class='form-control' name="selectedGroup">
          			<?=$groupOptions?>
        		</select>
				<div class="right-cide">
				&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; <button class="btn btn-primary btn-xl buttonMargin" name="addSiteForm" id="submitGroupButton" type="submit">Отобразить выбранную группу</button>
				</div>
    		</div>
		</form><br />

<?php
	}	
	// КОНЕЦ функции вывода скриншотов сайтов, вызываемой выше в функции CheckLogin(); ----------------------------

	

	// Функция вывода формы для добавления новых сайтов и создания скриншотов, вызываемый в indexForAuthorized.php ----------------------------
	function ShowAddSite()
	{
		if(isset($_SESSION['iduser']))
		{
			global $db; 

			// Получение списка групп из базы данных
			$groupOptions = ''; // переменная для хранения HTML-кода опций
			$SQL = "SELECT * FROM Группы";
			if ($result = mysqli_query($db, $SQL)) 
			{
			  while ($row = mysqli_fetch_assoc($result)) 
			  {
				$groupOptions .= "<option value=\"{$row['Код группы']}\">{$row['Группа']}</option>";
			  }
			  mysqli_free_result($result);
			}
			// Вывод формы добавления сайта
?>
        <h5 class="page-section-heading text-center text-uppercase text-secondary entrance-for-autherized mb-0 marginTop">Добавление новой закладки:</h5>
        <!-- Icon Divider-->
        <div class="divider-custom">
            <div class="divider-custom-line"></div>
            <div class="divider-custom-icon"><i class="fa-solid fa-bookmark"></i></div>
            <div class="divider-custom-line"></div>
        </div>
		<form id="formForAddSite" action="addsite.php" method="post" >
        	<div class="form-floating mb-3">
        		<input id="addSiteForm" class="form-control" name="siteurl" type="text" placeholder="Enter your login..." value="" data-sb-validations="required" maxlength=2048/>
        		<label for="addSiteForm">Введите адрес сайта: </label>
        		<div class="invalid-feedback" data-sb-feedback="name:required">Требуется ввести адрес сайта</div>
      		</div>

      		<!-- Выпадающий список для выбора группы -->
      		<div>
				<div class="left-cide">
					<label for="groupSelect" class="masthead-subheading font-weight-light mb-0 textAlignFrom400px marginBottom colorOfButtonAndBoldWeight">Выберите тематическую группу для добавления закладки: </label>
				</div>
        		<select id="groupSelect" class="SelectAndInputInTd form-control" name="selectedGroup">
          			<?=$groupOptions?>
        		</select>
				&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; 
				<button class="btn btn-primary btn-xl buttonMargin" name="addSiteForm" id="submitButton" type="submit">Добавить сайт</button>
    		</div>
    	</form>
    <br>  
<?php
  }
}
	// КОНЕЦ функции вывода формы для добавления новых сайтов и создания скриншотов, вызываемой в indexForAuthorized.php ----------------------------
	
	// Функция вывода всех скриншотов (по умолчанию) и после нажатия кнопки "отображать все скриншоты"----------------------------
	function justShowAll()
	{
				global $db; 
				$SQL = "SELECT * FROM Закладки WHERE `Код клиента` = ".$_SESSION['iduser'];
				//print $SQL;
				if ($result = mysqli_query($db, $SQL)) 
				{
					//printf ("Число строк в запросе: %d<br>", mysqli_num_rows($result));
					print "<h2 id='mainTitle' class='page-section-heading text-center text-uppercase text-secondary entrance-for-autherized mb-0'>Просмотр всех имеющихся закладок:</h2>";
					print "<div class='divider-custom'>";
					print "<div class='divider-custom-line'></div>";
					print "<div class='divider-custom-icon'><i class='fa-brands fa-sistrix'></i></div>";
					print "<div class='divider-custom-line'></div></div>";
				// Выборка результатов запроса 
					print "<div class='flex-container'>";
					while( $row = mysqli_fetch_assoc($result) )
					{ 
						$url = 'http://'.$row['Адрес'];
						print "<div class='flex-item'><a href='".$url."'><img class='img-fluid img-of-site' src='".$row['Скриншот']."'></a></div>";
					} 
					mysqli_free_result($result);
					print "</div>";
				}
				else
				{
					printf("Ошибка в запросе: %s\n", mysqli_error($db));
				}
	}
	//Конец функции вывода всех скриншотов (по умолчанию) и после нажатия кнопки "отображать все скриншоты"----------------------------
	
	
	//НАЧАЛО РАЗДЕЛА: Обработка скриншота и url-адреса с последующим присвоением уникального имени скриншоту с помощью его адреса и с добавлением Кода Клиента, а также вывод скриншота на экран (обе функции вызываются в addsite.php)---------------------

	// Функция сохранения скриншот в файл и возвращения имени скриншота, вызываемая в addsite.php----------------------
	function SiteScreenshot($url)
	{
		global $APIkey;
		// Удаляем протокол из адреса
		$url = str_replace (['http://', 'https://'], '', $url); 
		// Удаляем пробелы и слеш
		$url = trim($url, ' /'); 
		// К имени файла добавляем код клиента
		$file = $url.$_SESSION['iduser'];
		// Получаем хэш для имени файла
		$filename = md5($file) . ".png";
		// Папка, где хранятся скриншоты сайтов
		$dir = "pics/";
		// Если скриншот существует, то выдаем его на экран
		if (is_file($dir.$filename)) 
		{
			return $dir.$filename;
		}
		// Иначе создаем скриншот
		else 
		{
			// Запрос для скриншота
			$geturl = "https://api.screenshotmachine.com?key=" . $APIkey . "&dimension=320x240&format=png&url=" . $url;
			// Получаем скриншот
			$screenshot = file_get_contents($geturl);
			// Создаем файл
			$openfile = fopen($dir.$filename, "w+");
			// Сохраняем изображение
			$write = fwrite($openfile, $screenshot);
			return $dir.$filename;
		}
	}
	// Функция возвращения заголовка сайта, вызываемая в addsite.php------------------------------
	function SiteTitle($url)
	{
		// Если нет протокола в адресе добавляем его
		if ((strpos($url, 'http://') === false) && (strpos($url, 'https://') === false)) 
		{
			$url = 'http://' . $url;
		}
		$fp = file_get_contents($url);
		if (!$fp) 
		{
			return null;
		}
		$res = preg_match("/<title>(.*)<\/title>/siU", $fp, $title_matches);
		if (!$res) 
		{
			return null;
		}
		// Чистка заголовка
		$title = preg_replace('/\s+/', ' ', $title_matches[1]);
		$title = trim($title);
		return $title;
	}
	// КОНЕЦ РАЗДЕЛА: Обработка скриншота и url-адреса с последующим присвоением уникального имени скриншоту с помощью его адреса и с добавлением Кода Клиента, а также вывод скриншота на экран (обе функции вызываются в addsite.php)---------------------



	//Функция вывода таблицы с функциями редактирования, вызываемая в edit_table.php-----
	function EditDB()
	{
		global $db;
		
		$SQL = "SELECT * FROM Закладки WHERE `Код клиента` = ".$_SESSION['iduser'];

		$SQLGROUP = "SELECT * FROM Группы";
		
		if($resGroup = mysqli_query($db, $SQLGROUP) and $result = mysqli_query($db, $SQL))
		{
			print "<table id='tableEditSiteTable' class='editTable'><caption><h5 class='text-reverse change-color-animation'>Таблица закладок</h5></caption>";
			print "<tr class='firstTrOfeditSiteTable'>";
			print "<th>Группа</th><th>Имя сайта</th><th>Адрес сайта</th><th>Редактировать</th><th>Удалить</th>";
			print "</tr>"; 
			while ($row = mysqli_fetch_assoc($result)) 
			{
				$groupId = $row['Код группы'];
				$groupQuery = "SELECT * FROM Группы WHERE `Код группы` = $groupId";
				$resGroup = mysqli_query($db, $groupQuery);
				$rowGroup = mysqli_fetch_assoc($resGroup);
				print "<tr>";
				printf("<td>%s</td><td>%s</td><td>%s</td>", $rowGroup['Группа'], $row['Закладка'], $row['Адрес']); 
				print "<td align='center'><a href='edit.php?id=".$row['Код закладки']."' title='Открыть для редактирования'><h4><i class='fa-solid fa-pencil'></i></h4></a></td>";
				print "<td align='center'><a href='delete.php?id=".$row['Код закладки']."' title='Удалить из базы данных'><h4><i class='fa-solid fa-trash'></i></h4></a></td>";
				print "</tr>"; 			
			}	 
			print "</table><br>";
			mysqli_free_result($result);
		}
	}
	//КОНЕЦ: функции вывода таблицы с функциями редактирования, вызываемая в edit_table.php-----
	
	//Функция вывода формы для изменения Имени, Адреса закладки и имени Группы из таблицы 'Группы', вызываемая в edit.php ---------------------------------
	function EditBookmark()
	{
		global $db;
		// Получение списка групп
		$SQL = "SELECT * FROM Группы";
	
		if (!$result = mysqli_query($db, $SQL)) 
		{
			printf("Ошибка в запросе: %s\n", mysqli_error($db));
		}

		// Получение записи
		$id = $_GET['id'];
		$SQL = "SELECT * FROM Закладки WHERE `Код закладки`=".$id;

		if ($result_item = mysqli_query($db, $SQL)) 
		{
			$row = mysqli_fetch_assoc($result_item);
			$tab  = $row['Закладка'];
			$siteurl = $row['Адрес'];
			$shot = $row['Скриншот'];
			$group = $row['Код группы'];
		}
		else
		{
			printf("Ошибка в запросе: %s\n", mysqli_error($db));
		}
		//EndDB();
		print "<form id='formTableEditSite' action='update.php' method='post'>";
		print "<table id='edTable' class='editTable'>";
		print "<caption><h5 class='text-reverse change-color-animation'>Правка закладок</h5></caption>";
		print "<tr class='marginBottom'><th class='firstTrOfeditSiteTable thNoneBreakWord text-reverse change-color-animation''>Имя сайта</th><td><input class='form-control' name='tab' value='".$row['Закладка']."' maxlength=255 size=60></td></tr>";
		print "<tr class='marginBottom'><th class='firstTrOfeditSiteTable thNoneBreakWord text-reverse change-color-animation marginBottom''>Адрес</th><td><input class='form-control' name='siteurl' value='".$row['Адрес']."'maxlength=2048 size=60></td></tr>";
		print "<input name='id' type='hidden' value='".$id."'>";
				print "<tr class='marginTop'><th class='firstTrOfeditSiteTable thNoneBreakWord text-reverse change-color-animation paddingBottom'>Группа</th><td class='select-wrapper'><br /><br /><div class='options-wrapper'>";
					print "<select class='SelectAndInputInTd form-control' name='selectedGroup' size='1'>";
	
						// Цикл по группам 
						while( $row = mysqli_fetch_assoc($result) )	
						{		
							if ($row['Код группы'] == $group)
							{
								print "<option selected value='".$row['Код группы']."'>";
							}
							else
							{
								print "<option value='".$row['Код группы']."'>";
							}
							print $row['Группа']."</option>";
						}
						mysqli_free_result($result);
						mysqli_free_result($result_item);
				
					print "</select>";
				print "</div></td></tr>";
        		print "<tr><td id='forChangeButton' align=right colspan=2>";
					print "<button class='btn btn-primary btn-xl buttonMargin' id='submitButton' type='submit' value='Изменить'>Изменить</button></td>";
				print "</tr>";
			print "</table>";
		print "</form>";
	}
		//КОНЕЦ функции вывода формы для изменения Имени, Адреса закладки и имени Группы из таблицы 'Группы', вызываемой в edit.php ---------------------------------


	// Функция регистрации пользователя, вызываемая в register.php------------------------
	function RegUser() 
	{
		global $db;
		// Проверка данных
		if(!$_POST['user_login']) 
		{
			print "<p class='masthead-subheading text-reverse font-weight-light mb-0 change-color-animation'>Не указан логин!</p>";
			return FALSE;
		} 
		elseif(!$_POST['user_password']) 
		{
			print "<p class='masthead-subheading text-reverse font-weight-light mb-0 change-color-animation'>Не указан пароль!</p>";
			return FALSE;
		}
	
		// Проверяем не зарегистрирован ли уже пользователь
		$SQL = "SELECT `Логин` FROM `Клиенты` WHERE `Логин` LIKE '".$_POST['user_login']. "'";

		// Делаем запрос к базе
		if ($result = mysqli_query($db, $SQL)) 
		{
			// Если есть пользователь с таким логином, то завершаем функцию
			if(mysqli_num_rows($result) > 0) 
			{
				print "<p class='masthead-subheading text-reverse font-weight-light mb-0 change-color-animation'>Пользователь с указанным логином уже зарегистрирован!</p>";
				return FALSE;
			}
		}
		else
		{
			printf("Ошибка: %s\n", mysqli_error($db));
		} 
		// Если такого пользователя нет, регистрируем его
		$hash_pass = password_hash($_POST['user_password'], PASSWORD_DEFAULT);
		$SQL = "INSERT INTO `Клиенты` (`Логин`,`Пароль`,`Доступ`)
							  VALUES  ('".$_POST['user_login']. "','".$hash_pass. "', '1')";

		if (mysqli_query($db, $SQL) === FALSE)
		{
			printf("Ошибка: %s\n", mysqli_error($db));
			return FALSE;
		}
	
		return TRUE;
	}
	//КОНЕЦ функции регистрации пользователя, вызываемой в register.php------------------------
	// Функция проверки авторизации админа, вызываемая в indexForAuthorized.php--------------------------
	function checkAuthenticationAndAuthorization()
	{
		StartDB();
				// Если авторизация есть
		if(isset($_SESSION['login']))
		{
			if(CheckAdminPassword())
			{
				//print "<li class='nav-item mx-0 mx-lg-1'><a class='nav-link py-3 px-0 px-lg-3 rounded textToLowerMore' href='./admin/indexForAuthorized.php'>Администрирование</a></li>";
				print "<li class='nav-item mx-0 mx-lg-1'><a class='nav-link py-3 px-0 px-lg-3 rounded textToLowerMore' href='./admin/indexForAuthorized.php' title='Администрирование'><h6><i class='fa-solid fa-key'></i></h6></a></li>";
			}
			return;
		}
		// Проверка логина
		if(isset($_POST['userlogin']))
		{
			$_SESSION['login'] = $_POST['userlogin'];
			$_SESSION['password'] = $_POST['userpass'];
			//print "<br>Логин ".$_SESSION['login'];
			//print "<br>Пароль ".$_SESSION['password'];
			// Проверка пароля
			global $db;
			// Составляем строку запроса
			$SQL = "SELECT * FROM Клиенты WHERE `Логин` LIKE '".$_SESSION['login']."'";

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
					$_SESSION['iduser']=$row['Код клиента'];
					if(CheckAdminPassword())
					{
						//print "<li class='nav-item mx-0 mx-lg-1'><a class='nav-link py-3 px-0 px-lg-3 rounded textToLowerMore' href='./admin/indexForAuthorized.php'>Администрирование</a></li>";
						print "<li class='nav-item mx-0 mx-lg-1'><a class='nav-link py-3 px-0 px-lg-3 rounded textToLowerMore' href='./admin/indexForAuthorized.php' title='Администрирование'><h6><i class='fa-solid fa-key'></i></h6></a></li>";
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
			header("Location: exit.php");
			return FALSE;
		}
		//EndDB();
	} 
	//КОНЕЦ функции проверки авторизации админа, вызываемой в indexForAuthorized.php--------------------------

	//Функция проверки пароля при проверке авторизации админа, вызываемая выше в функции CheckAdmin()------------------------------------
	function CheckAdminPassword() 
	{
			global $db;
			$SQL = "SELECT * FROM `Клиенты` WHERE `Логин` LIKE '".$_SESSION['login']."'";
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
			}
			//print "Нет такого admin-пароля<br>";
			return false;
	}
	//КОНЕЦ функции проверки пароля при проверке авторизации админа, вызываемой выше в функции CheckAdmin()------------------------------------
?>
