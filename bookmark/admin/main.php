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

	//Функция вывода формы авторизации на странице входа в Панель Администрирования, вызываемая в index.php и ниже в функции CheckLogin()----------
	function ShowLogin()
	{
?>
		<div class="row justify-content-center">
            <div class="col-lg-8 col-xl-7">
				<form id="contactForm" action="indexForAuthorized.php" method="post" >
					<!-- login input-->
					<div class="form-floating mb-3">
						<input id="userlogin" class="form-control" name="userlogin"  type="text" placeholder="Enter your login..." value="" data-sb-validations="required" >
						<label for="userlogin">Ваш логин</label>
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
        </div>
<?php
	}
	//КОНЕЦ функции вывода формы авторизации на странице входа в Панель Администрирования, вызываемой в index.php и ниже в функции CheckLogin()------------------------


	//НАЧАЛО раздела проверки авторизации (проверка логина и пароля)-----------------------------

	// Функция проверки авторизации админа, вызываемая в indexForAuthorized.php--------------------------
	function CheckAdmin()
	{
		// Проверка логина
		if(isset($_SESSION['login']))
		{
			// Проверка пароля
			if(CheckAdminPassword())
			{
				//print "<br>Доступ разрешён!<br>";
				ShowUsers();
			}
			else
			{
				//print "<br><p class='masthead-subheading text-reverse font-weight-light mb-0 change-color-animation'>Доступ запрещен!</p><br>";
				//print "<br><p class='masthead-subheading text-reverse font-weight-light mb-0 change-color-animation'>Для авторизации вы будете перенаправлены на страницу авторизации!</p>";
				//print "<br><p class='masthead-subheading text-reverse font-weight-light mb-0 change-color-animation'>Если это не произошло, перейдите на неё по ссылке: <a href='../exit.php'><big><b><i class='fa-solid fa-arrow-left-long'></i></b></big></a></p>";
				header("Location: exit.php"); // Проверить целесообразность использования этой строки!!!
			}
    	}
 		else
		{
			CheckLogin();
		}
	} 
	//КОНЕЦ функции проверки авторизации админа, вызываемой в indexForAuthorized.php--------------------------

	//Функция проверки пароля при проверке авторизации админа, вызываемая выше в функции CheckAdmin()------------------------------------
	function CheckAdminPassword() 
	{
		global $db;
		$SQL = "SELECT * FROM `Клиенты` WHERE `Логин` LIKE '".$_SESSION['login']."'";
		// Sanitize and validate input
		//$login = mysqli_real_escape_string($db, $_SESSION['login']);

		// Prepare the query with a parameter
		//$stmt = mysqli_prepare($db, "SELECT * FROM `Клиенты` WHERE `Логин` = ?");
		//mysqli_stmt_bind_param($stmt, "s", $login);
		//mysqli_stmt_execute($stmt);
		//$result = mysqli_stmt_get_result($stmt);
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
			    header("Location: exit.php");
			    return false;
		    }

		    // Если логин и статус есть, то проверяем пароль
		    if (password_verify($_SESSION['password'], $row['Пароль']))
		    {
			    print "<br><p class='masthead-subheading text-reverse font-weight-light mb-0 change-color-animation'>Доступ разрешён!</p><br>";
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

	//Функция проверки логина и пароля, вызываемая выше в функции CheckAdmin()-------------------------------
	function CheckLogin()
	{
		if(isset($_POST['userlogin']))
		{
			$_SESSION['login'] = $_POST['userlogin'];
			$_SESSION['password'] = $_POST['userpass'];
			//print "<br>Логин ".$_SESSION['login'];
			//print "<br>Пароль ".$_SESSION['password'];
			// Проверка пароля
			if(CheckPassword())
			{
				CheckAdmin();
			}
			else
			{
				//print "<br><p class='masthead-subheading text-reverse font-weight-light mb-0 change-color-animation'>Доступ запрещен!</p>";
				//session_unset();
				//session_destroy();
				//print "<p class='masthead-subheading text-reverse font-weight-light mb-0 change-color-animation'>Введите логин и пароль повторно</p>";
				header("Location: exit.php");
			}
    	}
		else
		{
			ShowLogin();
		}
	}
	//КОНЕЦ функции проверки  логина и пароля пользователя, вызываемой выше в функции CheckAdmin()-------------------------------

	//Функция проверки пароля пользователя, вызываемая выше в функции CheckLogin()------------------------------
	function CheckPassword() 
	{
		global $db;
   	 	// Составляем строку запроса
   	 	$SQL = "SELECT * FROM `Клиенты` WHERE `Логин` LIKE '".$_SESSION['login']."'";

		if ($result = mysqli_query($db, $SQL)) 
		{
			// Если нет пользователя с таким логином, то завершаем функцию
			if(mysqli_num_rows($result)== 0) 
			{
				//print "<br><p class='masthead-subheading text-reverse font-weight-light mb-0 change-color-animation'>Пара логин-пароль не совпадает!</p><br>";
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
    	//unset($_SESSION['login']);
   	 	//print "<p class='masthead-subheading text-reverse font-weight-light mb-0 change-color-animation'>Пара логин-пароль не совпадает!</p><br>";
   	 	header("Location: exit.php");
    	return FALSE;
	}

	//КОНЕЦ функции проверки пароля пользователя, вызываемой выше в функции CheckLogin()------------------------------

	//КОНЕЦ раздела проверки авторизации (проверка логина и пароля)-----------------------------


	//Функция вывода таблицы зарегестрированных пользователей (Логин, Доступ, Дата регистрации) с возможностью удаления пользователей, вызываемая в функции CheckAdmin()----------------
	function ShowUsers()
	{
		global $db;
		$SQL = "SELECT * FROM Клиенты";
	
		if ($result = mysqli_query($db, $SQL)) 
		{
			print "<table id='editUserTable'>";
			print "<caption><h5 class='text-reverse change-color-animation'>Таблица пользователей</h5></caption>";
			print "<tr class='firstTrOfeditSiteTable'>";
			print "<td><h6>Логин</h6></td><td><h6>Уровень доступа</h6></td><td><h6>Дата регистрации</h6></td><td><h6>Редактировать</h6></td><td><h6>Удалить</h6></td>";
			print "</tr>";
			// Retrieve query results 
			while ($row = mysqli_fetch_assoc($result)) 
			{ 
				if($row['Код клиента']>1)
				{
					print "<tr>"; 
					printf("<td>%s</td><td>%d</td><td>%s</td>", $row['Логин'], $row['Доступ'], $row['Регистрация']);
					print "<td><a href='editUserTable.php?id=".$row['Код клиента']."' title='Открыть для редактирования'><h4><i class='fa-solid fa-pencil'></i></h4></a></td>";
					print "<td><a href='delete.php?id=".$row['Код клиента']."' title='Удалить пользователя'><h4><i class='fa-solid fa-user-xmark'></i></h4></a></td>";
					print "</tr>"; 
				}
			}
			print "<tr><form action='addUser.php' method='post'>";
	        print "<td class='firstTrOfeditSiteTable'>Введите Логин нового клиента</td><td id='toRight' colspan=4><input  class='form-control' name='newLoginOfNewUser' value='' maxlength=50 size=60><br /></td></tr>";
			print "<td class='firstTrOfeditSiteTable'>Введите уровень Доступа нового клиента</td><td id='toRight' colspan=4><input  class='form-control' name='levelOfNewUser' value='' maxlength=10 size=60><br /></td></tr>";
			print "<td class='firstTrOfeditSiteTable'>Введите Пароль нового клиента</td><td id='toRight' colspan=4><input  class='form-control' name='passwordOfNewUser' value='' maxlength=255 size=60><br /></td></tr>";
			print "<tr><td id='toRight' colspan=5><button class='btn btn-primary btn-xl' type='submit' value='id'>Добавить</button></td></tr></form>";	 
			print "</table>"; 
			mysqli_free_result($result);
		}
		else
		{
			printf("Ошибка в запросе: %s\n", mysqli_error($db));
		}	
	}
	//КОНЕЦ функции вывода таблицы зарегестрированных пользователей (Логин, Доступ, Дата регистрации) с возможностью удаления пользователей, вызываемой в функции CheckAdmin()----------------

	//Функция вывода формы для изменения  Логина, Уровня доступа Клиента из таблицы 'Зарегестрированные пользователи', вызываемой в editUserTable.php ---------------------------------
	function EditTableOfUsers()
	{
			global $db;
			// Получение списка групп
			$SQL = "SELECT * FROM Клиенты";
		
		if ($result = mysqli_query($db, $SQL)) 
		{
			// Получение записи
			$id = $_GET['id'];
			//print $id;
			$SQL2 = "SELECT * FROM Клиенты WHERE `Код клиента`= " . $id;
	
			if ($result_item = mysqli_query($db, $SQL2)) 
			{
				$row2 = mysqli_fetch_assoc($result_item);
				$userLogin  = $row2['Логин'];
				$userLevel = $row2['Доступ'];
			}
			else
			{
				printf("Ошибка в запросе: %s\n", mysqli_error($db));
			}
			//EndDB();
			print "<div class='center'><form id='editUsers' action='updateTableOfUsers.php' method='post'>";
				print "<table id='tableEditSiteTable'>";
					print "<caption><h5 class='text-reverse change-color-animation'>Правка данных клиента</h5></caption>";
					print "<tr><td class='firstTrOfeditSiteTable' align='center'>Логин</td><td><input class='form-control' name='userLogin' value='".$userLogin."' maxlength=50 size=60></td></tr>";
					print "<input name='id' type='hidden' value='".$id."'>";
					print "<tr><td class='firstTrOfeditSiteTable' align='center'>Уровень доступа</td><td class='select-wrapper'><div class='options-wrapper'>";
						print "<select class='tableEditFirstTrOfeditSiteTable' name='userLevel' size='1'>";
		
							// Цикл по группам 
							while( $row = mysqli_fetch_assoc($result) )	
							{		
								if ($row['Доступ'] == $userLevel)
								{
									print "<option selected value='".$row['Доступ']."'>";
								}
								else
								{
									print "<option value='".$row['Доступ']."'>";
								}
								print $row['Доступ']."</option>";
							}
							mysqli_free_result($result_item);
							mysqli_free_result($result);
					
						print "</select>";
					print "</div></td></tr>";
					print "<tr><td id='forChangeButton' align=right colspan=2>";
						print "<button class='btn btn-primary btn-xl' id='submitButton' type='submit' value='Изменить'>Изменить</button></td>";
					print "</tr>";
				print "</table>";
			print "</form></div>";
		}
		else
		{
			printf("Ошибка в запросе: %s\n", mysqli_error($db));
		}
	}
		
			//КОНЕЦ функции вывода формы для изменения Логина, Уровня доступа Клиента из таблицы 'Зарегестрированные пользователи', вызываемой в editUserTable.php ---------------------------------


	// Функция вывода таблицы 'Группы' с возможностью редактирования, вызываемая в show_table_user_group.php---------------------------------------
	function EditGroupDB()
	{
		global $db;
		if ($result = mysqli_query($db, "SELECT * FROM Группы")) 
		{
			print "<table id='editGroupTable'>";
			print "<caption><h5 class='text-reverse change-color-animation'>Таблица 'Группы'</h5></caption>";
			print "<tr class='firstTrOfeditSiteTable'>";
			print "<td><h6>Название Группы</h6></td><td><h6>Код группы</h6></td><td><h6>Редактировать</h6></td><td><h6>Удалить</h6></td>";
			print "</tr>"; 
			while ($row = mysqli_fetch_assoc($result)) 
			{
				print "<tr>"; 
				printf("<td>%s</td><td>%s</td>", $row['Группа'], $row['Код группы']); 
				print "<td><a href='edit_table_user_group.php?id=".$row['Код группы']."' title='Открыть для редактирования'><h4><i class='fa-solid fa-pencil'></i></h4></a></td>";
				print "<td><a href='delete2.php?id=".$row['Код группы']."' title='Удалить из базы данных'><h4><i class='fa-solid fa-trash'></i></h4></a></td>";
				print "</tr>"; 			
			}
			print "<tr><form action='update.php' method='post'>";
	        print "<td class='firstTrOfeditSiteTable'>Введите название  новой группы</td><td id='toRight' colspan=3><input  class='form-control' name='newNameOfNewGroup' value='' maxlength=255 size=60><br /></td></tr>";
			print "<td class='firstTrOfeditSiteTable'>Введите код  новой группы</td><td id='toRight' colspan=3><input  class='form-control' name='newCodeOfNewGroup' value='' maxlength=255 size=60><br /></td></tr>";
			print "<tr><td id='toRight' colspan=4><button class='btn btn-primary btn-xl' type='submit' value='id'>Добавить</button></td></tr></form>";	 
			print "</table><br>";
			mysqli_free_result($result);
		}
	}
	//Конец функции вывода таблицы 'Группы' с возможностью редактирования, вызываемой в show_table_user_group.php---------------------------------------


	//Функция непосредственной правки таблицы 'Группы', вызываемая в edit_table_user_group.php-------------------------------------
	function EditTableUserGroup()
{
    global $db;
    if(isset($_GET['id'])) {
        $id = $_GET['id'];
        // Получение записи группы из таблицы 'Группы'
        $SQL = "SELECT * FROM `Группы` WHERE `Код группы` = $id";

        if (!$result_group = mysqli_query($db, $SQL)) {
            printf("Ошибка в запросе: %s\n", mysqli_error($db));
        }

        if ($result_group = mysqli_query($db, $SQL)) {
            $row = mysqli_fetch_assoc($result_group);
            $codeOfGroup = $row['Код группы'];
            $nameOfGroup  = $row['Группа'];
			//print "$nameOfGroup";
        } else {
            printf("Ошибка в запросе: %s\n", mysqli_error($db));
        }

       print "<form action='update2.php' method='post'>";
        print "<table id='tableEditSiteTable'>";
        print "<caption><h5 class='text-reverse change-color-animation'>Правка группы</h5></caption>";
        print "<tr><td class='firstTrOfeditSiteTable' align='center'>Редактируемая группа</td><td class='firstTrOfeditSiteTable' align='center'>$nameOfGroup</td></tr>";
        print "<tr><td class='firstTrOfeditSiteTable' align='center'>Введите новое название группы</td><td><input class='form-control' name='newNameOfGroup' value='' maxlength=255 size=60></td></tr>";
        mysqli_free_result($result_group);
        print "<tr><td colspan=2 id='forChangeButton' align=right><input type='hidden' name='selectedCodeOfGroup' value='".$codeOfGroup."'><button class='btn btn-primary btn-xl' id='submitButton' type='submit' value='selectedCodeOfGroup'>Изменить</button></td></tr>";
        print "</table>";
        print "</form>";
    } else {
        echo "Параметр id не передан в URL";
    }
}