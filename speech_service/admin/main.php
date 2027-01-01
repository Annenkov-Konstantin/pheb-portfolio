<?php ob_start();
// Функция вывода формы авторизации, вызываемая отдельно в index.php и выше в функции CheckLogin();---------------------------------------
function ShowLogin()
{
?>
    <form action="indexForAuthorizedAdmin.php" method="post" >
        <!-- login input-->
        <div class="input-group mb-3">
            <input id="login" class="form-control form-control-lg" name="userlogin" type="text" placeholder="Введите ваш логин..." value="" data-sb-validations="required" />
            <!-- <div class="invalid-feedback" data-sb-feedback="name:required">Требуется ввести логин</div> -->
        </div>
            <!-- password input-->
        <div class="input-group mb-3">
            <input class="form-control form-control-lg" id="password" name="userpass" type="password" placeholder="Введите ваш пароль..." value="" data-sb-validations="required" />
            <!-- <div class="invalid-feedback" data-sb-feedback="name:required">Требуется ввести пароль</div> -->
        </div>
                <div class="input-group-append  justify-content-center">
                    <button class="btn-outline-light btn-lg rounded-right" name="login" id="submitButton" type="submit">Войти</button>
                </div>
        </form>
<?php
}
// КОНЕЦ РАЗДЕЛА: Проверка авторизации, пароля, вывод формы авторизации -----------------------------------------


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
				header("Location: ../exit.php"); // Проверить целесообразность использования этой строки!!!
			}
    	}
 		else
		{
			CheckLogin();
			//print "Хелоу, админ!";
		}
	} 
	//КОНЕЦ функции проверки авторизации админа, вызываемой в indexForAuthorized.php--------------------------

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
				header("Location: ../exit.php");
			}
    	}
		else
		{
			//ShowLogin();
			header("Location: ../exit.php");
		}
	}
	//КОНЕЦ функции проверки  логина и пароля пользователя, вызываемой выше в функции CheckAdmin()-------------------------------

		//Функция проверки пароля пользователя, вызываемая выше в функции CheckLogin()------------------------------
		function CheckPassword() 
		{
			global $db;
				// Составляем строку запроса
				$SQL = "SELECT * FROM Пользователи WHERE `Логин` LIKE '".$_SESSION['login']."'";
	
			if ($result = mysqli_query($db, $SQL)) 
			{
				// Если нет пользователя с таким логином, то завершаем функцию
				if(mysqli_num_rows($result)== 0) 
				{
					//print "<br><p class='masthead-subheading text-reverse font-weight-light mb-0 change-color-animation'>Пара логин-пароль не совпадает!</p><br>";
					header("Location: ../exit.php");
					return FALSE;
				}
				// Если логин есть, то проверяем пароль
				$row = mysqli_fetch_assoc($result); 
				if (password_verify($_SESSION['password'], $row['Пароль']))
				{
					//print "<br>Пароль совпадает<br>";
					$_SESSION['iduser']=$row['Код пользователя'];
					return TRUE;
				}
				mysqli_free_result($result);
			}
			else
			{
				printf("Ошибка: %s\n", mysqli_error($db));
				header("Location: ../exit.php");
			}
			//unset($_SESSION['login']);
			//print "<p class='masthead-subheading text-reverse font-weight-light mb-0 change-color-animation'>Пара логин-пароль не совпадает!</p><br>";
			header("Location: ../exit.php");
			return FALSE;
		}
	
		//КОНЕЦ функции проверки пароля пользователя, вызываемой выше в функции CheckLogin()------------------------------


	//Функция проверки пароля при проверке авторизации админа, вызываемая выше в функции CheckAdmin()------------------------------------
	function CheckAdminPassword() 
	{
		global $db;
		$SQL = "SELECT * FROM Пользователи WHERE `Логин` LIKE '".$_SESSION['login']."'";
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
				header("Location: ../exit.php");
			    return false;
		    }

		    $row = mysqli_fetch_assoc($result);
		    // Если логин есть, то проверяем статус
		    if ($row['Доступ'] < 10)
		    {
			    header("Location: ../exit.php");
			    return false;
		    }

		    // Если логин и статус есть, то проверяем пароль
		    if (password_verify($_SESSION['password'], $row['Пароль']))
		    {
			    //print "<br><p class='lead'>Доступ разрешён!</p><br>";
			    return true;
		    }
			mysqli_free_result($result);
	    }
	    else
	    {
	        printf("Ошибка: %s\n", mysqli_error($db));
	    }
		header("Location: ../exit.php");
		//print "Нет такого admin-пароля<br>";
		return false;
	}
	//КОНЕЦ функции проверки пароля при проверке авторизации админа, вызываемой выше в функции CheckAdmin()------------------------------------



    //Функция вывода таблицы зарегестрированных пользователей (Логин, Доступ, Дата регистрации) с возможностью удаления пользователей, вызываемая в функции CheckAdmin()----------------
	function ShowUsers()
	{
		global $db;
		$records_per_page = 6; // Количество записей на страницу 
		$current_page = isset($_GET['page']) ? (int)$_GET['page'] : 1; // Текущая страница 
		$offset = ($current_page - 1) * $records_per_page; // Смещение для SQL-запроса 
  
		$SQL = "SELECT * FROM Пользователи 	WHERE `Код пользователя` > 1 ORDER BY `Регистрация` DESC LIMIT $offset, $records_per_page"; // Сортировка и ограничение по записям
	
		if ($result = mysqli_query($db, $SQL)) 
		{
			print "<table id='editUserTable'>";
			print "<tr class='firstTrOfeditSiteTable'>";
				print "<td><h6 class='bold'>Имейл</h6></td>
						<td><h6 class='bold'>Логин</h6></td>
						<td><h6 class='bold'>Уровень доступа</h6></td>
						<td><h6 class='bold'>Дата регистрации</h6></td>
						<td><h6 class='bold'>Дата редактирования</h6></td>
						<td><h6 class='bold'>Просмотр файлов</h6></td>
						<td><h6 class='bold'>Переписка</h6></td>
						<td><h6 class='bold'>Редактировать</h6></td>
						<td><h6 class='bold'>Удалить</h6></td>";
			print "</tr>";
			// Retrieve query results 
			while ($row = mysqli_fetch_assoc($result)) 
			{ 
				print "<tr>"; 
				printf("<td>%s</td><td>%s</td><td>%d</td><td>%s</td><td>%s</td>", $row['Имейл'], $row['Логин'], $row['Доступ'], $row['Регистрация'], $row['Дата редактирования']);
				print "<td><a href='userFiles.php?id=".$row['Код пользователя']."' title='Посмотреть файлы пользователя'><h4><i class='fa-solid fa-magnifying-glass'></i></h4></a></td>";
				print "<td><a href='load_user_messages.php?id=".$row['Код пользователя']."' title='Переписка с пользователем'><h4><i class='fa-regular fa-envelope'></i></h4></a></td>";
				print "<td><a href='editUserTable.php?id=".$row['Код пользователя']."' title='Открыть для редактирования'><h4><i class='fa-solid fa-pencil'></i></h4></a></td>";
				print "<td><a href='deleteUser.php?id=".$row['Код пользователя']."' title='Удалить пользователя'><h4><i class='fa-solid fa-user-xmark'></i></h4></a></td>";
				print "</tr>"; 
			}	 
			print "</table>"; 
			mysqli_free_result($result);
		}
		else
		{
			printf("Ошибка в запросе: %s\n", mysqli_error($db));
		}
		 // Вывод навигации 
		$count_SQL = "SELECT COUNT(*) as total FROM Пользователи WHERE `Код пользователя` > 1"; 
		$count_result = mysqli_query($db, $count_SQL); 
		$total_files = mysqli_fetch_assoc($count_result)['total']; 
		$total_pages = ceil($total_files / $records_per_page); 
		mysqli_free_result($count_result);	  
		print '</br><div class="row justify-content-center">'; 
		if ($current_page > 1)  
		{ 
		   $prev_page = $current_page - 1; 
		   print "&ensp;<a  class='text-light'  href='?page=$prev_page'>&laquo; Предыдущая</a>&ensp; "; 
		} 
			
		for ($page = 1; $page <= $total_pages; $page++)  
		{ 
			if ($page == $current_page)  
			{ 
			  	print "&ensp;<u>$page</u>&ensp; "; 
			}  
			else  
			{ 
			  	print "&ensp;<a  class='text-light' href='?page=$page'>$page</a>&ensp; "; 
			}  
		  
		} 
			
		if ($current_page < $total_pages)  
		{ 
			$next_page = $current_page + 1; 
			print "&ensp;<a class='text-light' href='?page=$next_page'>Следующая&raquo;</a>&ensp;"; 
		} 
			print '</div></br>'; 
	} 	

	
	//КОНЕЦ функции вывода таблицы зарегестрированных пользователей (Логин, Доступ, Дата регистрации) с возможностью удаления пользователей, вызываемой в функции CheckAdmin()----------------

	//Функция вывода формы для изменения  Логина, Уровня доступа Клиента из таблицы 'Зарегестрированные пользователи', вызываемой в editUserTable.php ---------------------------------


function EditUserTable() 
{
	$id = $_GET['id'];
	
	global $db;
	
	$SQL = "SELECT * FROM Пользователи WHERE `Код пользователя`= " . $id;
  
	if ($result = mysqli_query($db, $SQL)) 
	{
	  if (mysqli_num_rows($result) > 0) 
	  {
		$row = mysqli_fetch_assoc($result);
		print "<div class='d-flex flex-column justify-items-center'>";  
			print "<p class='lead'>Смена Имейла, Логина и Уровня Доступа:</p></br>";
		print "</div>";
		print "<table id='editAccountTable'>";
			print "<tr><td><h6 class='bold'>Имейл:</h6></td><td>" . $row['Имейл'] . "</td><td><a href='editEmail.php?id=".$row['Код пользователя']."' title='Открыть для редактирования'><h4><i class='fa-solid fa-pencil'></i></h4></a></td></tr>";
		print "<tr><td><h6 class='bold'>Логин:</h6></td><td>" . $row['Логин'] . "</td><td><a href='editLogin.php?id=".$row['Код пользователя']."' title='Открыть для редактирования'><h4><i class='fa-solid fa-pencil'></i></h4></a></td></tr>";
		print "<tr><td><h6 class='bold'>Уровень доступа:</h6></td><td>" . $row['Доступ'] . "</td><td><a href='editLewel.php?id=".$row['Код пользователя']."' title='Открыть для редактирования'><h4><i class='fa-solid fa-pencil'></i></h4></a></td></tr></table>";
  
		// Обработка изменения пароля
		if(isset($_POST['change'])) 
		{
			if(empty($_POST['newPassword']) || empty($_POST['newPassword_again'])) 
			{ 
				print "<div class='d-flex flex-column justify-content-center'>";  
					print "<p class='lead'>Пароль не может быть пустым!</p>";
				print "</div>";
				header('Refresh: 3; URL = indexForAuthorizedAdmin.php');  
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
							print "<p class='lead'>Пароль изменён!</p>";
						print "</div>"; 
						header('Refresh: 3; URL = indexForAuthorizedAdmin.php');                                
					} 
					else 
					{
						print "<div class='d-flex flex-column justify-content-center'>";
							print "<p class='lead'>Во время изменения пароля произошли ошибки!</p>";
						print "</div>"; 
						header('Refresh: 3; URL = indexForAuthorizedAdmin.php');
					}    
				} 
				else 
				{
					print "<div class='d-flex flex-column justify-content-center'>";  
						print "<p class='lead'>Введенные пароли не совпадают!</p>";
					print "</div>";
					header('Refresh: 3; URL = indexForAuthorizedAdmin.php');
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
			print "</form></br>";
	  
		}
		mysqli_free_result($result);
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
			mysqli_free_result($result_item);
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
		mysqli_free_result($result_item);
	}

	
	//Функция вывода формы для изменения Имени файла, вызываемая в edit.php ---------------------------------
	function editLewel()
	{
		global $db;
	
		// Получение записи
		$id = $_GET['id'];
		$SQL = "SELECT * FROM Пользователи WHERE `Код пользователя`=".$id;
	
		if ($result = mysqli_query($db, $SQL)) 
		{	
			$row2 = mysqli_fetch_assoc($result);
			$userLogin  = $row2['Логин'];
			$currentUserLevel = $row2['Доступ'];
			print "<h1 class='mainTitleBig display-4'>Укажите новый уровень доступа</h1><br/>";
			print "<h1 class='mainTitleSmall'>Укажите уровень доступа</h1><br/>";
			print "<p class='lead'>для '" . $userLogin . "'</p>";
				print "<div class='row'>";
					print "<div class='col-lg-4 col-sm-6 mx-auto'>";
						print "<div class='d-flex flex-column mb-3'>"; 
						print "<div class='d-flex justify-content-center'>";
							print "<table id='editLewelTable'>";
								print "<tr><form action='updateLewel.php' method='post'><th  colspan=3> вместо '" . $currentUserLevel . "':</th>";								
									print "<td><div class='input-group mb-3'>";
										print "<input  id='newUserLevel' class='form-control form-control-lg' name='newUserLevel'  type='number' min='1' max='10' value='1'>"; 
								print "</div></td></tr>";	
								print "<tr><td colspan=4><input type='hidden' name='id' value='". $id ."'><div class='input-group-append justify-content-center'>";
									print "<button class='btn-outline-light btn-lg rounded-right' id='submitButton' type='submit' value='Изменить'>Изменить</button>";
								print "</div></td></tr></form>";
							print "</table>";
		}
		else
		{
			printf("Ошибка в запросе: %s\n", mysqli_error($db));
		}
		mysqli_free_result($result);
	}		

		//КОНЕЦ функции вывода формы для изменения Имени файла, вызываемой в edit.php ---------------------------------

		function checkForAdminRights($calledFunction)
		{
			// Проверка логина
			if(isset($_SESSION['login']))
			{
				// Проверка пароля
				if(CheckAdminPassword())
				{
					//print "<br>Доступ разрешён!<br>";
					$calledFunction();
				}
				else
				{
					//print "<br><p class='masthead-subheading text-reverse font-weight-light mb-0 change-color-animation'>Доступ запрещен!</p><br>";
					//print "<br><p class='masthead-subheading text-reverse font-weight-light mb-0 change-color-animation'>Для авторизации вы будете перенаправлены на страницу авторизации!</p>";
					//print "<br><p class='masthead-subheading text-reverse font-weight-light mb-0 change-color-animation'>Если это не произошло, перейдите на неё по ссылке: <a href='../exit.php'><big><b><i class='fa-solid fa-arrow-left-long'></i></b></big></a></p>";
					header("Location: ../exit.php"); // Проверить целесообразность использования этой строки!!!
				}
			}
			else
			{
				header("Location: ../exit.php");
				//CheckLogin();
			}
		}
		 //КОНЕЦ функции проверки авторизации админа, вызываемой в indexForAuthorized.php--------------------------	
		function addingANewUser()
		{
			print "<table id='addUser'>";
			print "<tr><form action='addUser.php' method='post'>";
	        print "<td class='firstTrOfeditSiteTable bold'>Введите Имейл нового пользователя</td><td id='toRight' colspan=6><input  class='form-control form-control-lg' name='newEmailOfNewUser' value='' maxlength=50 size=60><br /></td></tr>";
			print "<td class='firstTrOfeditSiteTable bold'>Введите Логин нового пользователя</td><td id='toRight' colspan=6><input  class='form-control form-control-lg' name='newLoginOfNewUser' value='' maxlength=50 size=60><br /></td></tr>";
			print "<td class='firstTrOfeditSiteTable bold'>Введите Уровень доступа нового пользователя</td><td id='toRight' colspan=6><input  type='number' class='form-control form-control-lg' name='levelOfNewUser' value='1'  min='1' max='10' ><br /></td></tr>";
			print "<td class='firstTrOfeditSiteTable bold'>Введите Пароль нового пользователя</td><td id='toRight' colspan=6><input  class='form-control form-control-lg' name='passwordOfNewUser' value='' maxlength=255 size=60><br /></td></tr>";
			print "<td class='firstTrOfeditSiteTable bold'>Повторите Пароль нового пользователя</td><td id='toRight' colspan=6><input  class='form-control form-control-lg' name='passwordOfNewUser_again' value='' maxlength=255 size=60><br /></td></tr>";
			print "<tr><td id='toRight' colspan=7><button class='btn-outline-light btn-lg' name='registerNewUser' id='registerNewUser' type='submit' value='id'>Добавить</button></td></tr></form>";	 
			print "</table>"; 
		}

function watchUserDB()
{
    global $db;
    $records_per_page = 5; // Количество записей на страницу 
    $current_page = isset($_GET['page']) ? (int)$_GET['page'] : 1; // Текущая страница 
    $offset = ($current_page - 1) * $records_per_page; // Смещение для SQL-запроса 

    if (isset($_GET['id'])) {
        $id = (int)$_GET['id']; // Преобразуем в целое число для безопасности
        $SQL = "SELECT `Логин` FROM Пользователи WHERE `Код пользователя`=".$id;

        if ($result = mysqli_query($db, $SQL))
        {
            $row = mysqli_fetch_assoc($result);

            $userLog = $row['Логин'];
            print "<p class='lead'>пользователя '" . htmlspecialchars($userLog, ENT_QUOTES, 'UTF-8') . "':</p>";
            mysqli_free_result($result);

            $SQL = "SELECT * FROM Файлы WHERE `Код пользователя` = " . $id . " ORDER BY `Дата загрузки` DESC LIMIT $offset, $records_per_page"; // Сортировка и ограничение по записям

            if ($result = mysqli_query($db, $SQL))
            {
                print "<table id='watchUserFilesTable'>";
                print "<tr class='firstTrOfeditSiteTable'>";
                    print "<td><h6 class='bold'>Название</h6></td>
                        <td><h6 class='bold'>Дата загрузки</h6></td>
                        <td><h6 class='bold'>Дата редактирования</h6></td>
                        <td><h6 class='bold'>Слушать</h6></td>
                        <td><h6 class='bold'>Удалить</h6></td>";
                print "</tr>";
                while ($row_item = mysqli_fetch_assoc($result)) 
                {
                    print "<tr>";
                    printf("<td>%s</td>
                            <td>%s</td>
                            <td>%s</td>", htmlspecialchars($row_item['Название'], ENT_QUOTES, 'UTF-8'), $row_item['Дата загрузки'], $row_item['Дата редактирования']);
                    print "<td><audio controls src='../audioForAuthorized/" . htmlspecialchars($row_item['Название'], ENT_QUOTES, 'UTF-8') . "' title='" . htmlspecialchars($row_item['Название'], ENT_QUOTES, 'UTF-8') . "'>Ваш браузер не поддерживает аудио</audio>";
                    print "<td><a href='deleteUsersFile.php?id=".$row_item['Код файла']."' title='Удалить файл'><h4><i class='fa-solid fa-circle-xmark'></i></h4></a></td>";
                    print "</tr>"; 
                }
                print "</table>"; 
                mysqli_free_result($result);
                
                // Вывод навигации 
                $count_SQL = "SELECT COUNT(*) as total FROM Файлы WHERE `Код пользователя` = " . $id;    
                $count_result = mysqli_query($db, $count_SQL); 
                $total_files = mysqli_fetch_assoc($count_result)['total']; 
                $total_pages = ceil($total_files / $records_per_page); 
            
                print '</br><div class="row justify-content-center">'; 
                if ($current_page > 1)  
                { 
                    $prev_page = $current_page - 1; 
                    print "&ensp;<a  class='text-light'  href='?id=$id&page=$prev_page'>&laquo; Предыдущая</a>&ensp; "; 
                } 
            
                for ($page = 1; $page <= $total_pages; $page++)  
                { 
                    if ($page == $current_page)  
                    { 
                        print "&ensp;<u>$page</u>&ensp; "; 
                    }  
                    else  
                    { 
                        print "&ensp;<a  class='text-light' href='?id=$id&page=$page'>$page</a>&ensp; "; 
                    }  
                } 
            
                if ($current_page < $total_pages)  
                { 
                    $next_page = $current_page + 1; 
                    print "&ensp;<a class='text-light' href='?id=$id&page=$next_page'>Следующая&raquo;</a>&ensp;"; 
                } 
                print '</div></br>'; 
            } 
        } else {
            printf("Ошибка в запросе: %s\n", mysqli_error($db));
        }
    } else {
        print "<p class='lead'>Параметр 'id' не найден.</p>";
    }
}




		//КОНЕЦ функции вывода формы для изменения Имени файла, вызываемой в edit.php ---------------------------------
		function addUser()
		{
			global $db;
			$newEmailOfNewUser = htmlspecialchars($_POST['newEmailOfNewUser']);
	        $newLoginOfNewUser = htmlspecialchars($_POST['newLoginOfNewUser']);
            $levelOfNewUser = htmlspecialchars($_POST['levelOfNewUser']);
            $passwordOfNewUser = htmlspecialchars($_POST['passwordOfNewUser']);
            $passwordOfNewUser_again = htmlspecialchars($_POST['passwordOfNewUser_again']);
            if(empty($passwordOfNewUser) || empty($passwordOfNewUser_again)) 
            { 
                print "<div class='d-flex flex-column justify-content-center'>";  
                    print "<p class='lead'>Пароль не может быть пустым!</p>";
                print "</div>";
                header('Refresh: 3; URL = addNewUserForm.php');  
            } 
            else 
            { 
                // Проверяем совпадение паролей
            	if ($passwordOfNewUser === $passwordOfNewUser_again) 
                {
                    if(empty($newEmailOfNewUser)) 
                    {
                        print "<div class='d-flex flex-column justify-content-center'>";
                            print "<p class='lead'>Не указан имейл!</p>";
                        print "</div>";
                        header('Refresh: 3; URL = addNewUserForm.php');
                        return FALSE;
                    } 
                        // Проверяем не зарегистрирован ли уже пользователь
                    $SQL = "SELECT `Имейл` FROM `Пользователи` WHERE `Имейл` LIKE '".$_POST['newEmailOfNewUser']. "'";
                    if ($result = mysqli_query($db, $SQL))
                    {
                        if(mysqli_num_rows($result)) // Если есть пользователь с такими имейлом и логином, то завершаем функцию
                        {
                            print "<div class='d-flex flex-column justify-content-center'>";
                                print "<p class='lead'>Пользователь с указанным имейлом уже зарегистрирован!</p>";
                            print "</div>";
                            header('Refresh: 3; URL = addNewUserForm.php');
                            return FALSE;
                        }
                    }
                    mysqli_free_result($result);
                    if(empty($newLoginOfNewUser)) 
                    {
                        print "<div class='d-flex flex-column justify-content-center'>";
                            print "<p class='lead'>Не указан логин!</p>";
                        header('Refresh: 3; URL = addNewUserForm.php');
                        return FALSE;
                    }
                    else
                    {
                        if(empty($newLoginOfNewUser)) 
                        {
                            print "<div class='d-flex flex-column justify-content-center'>";
                                print "<p class='lead'>Не указан логин!</p>";
                            print "</div>";
                            header('Refresh: 3; URL = addNewUserForm.php');
                            return FALSE;
                        }
                        $SQL = "SELECT `Логин` FROM `Пользователи` WHERE `Логин` LIKE '" . $_POST['newLoginOfNewUser'] . "'"; 
                        if($result = mysqli_query($db, $SQL)) 
                        {
                            // Если есть пользователь с таким логином, то завершаем функцию
                            if(mysqli_num_rows($result) > 0) 
                            {
                                print "<div class='d-flex flex-column justify-content-center'>";  
                                    print "<p class='lead'>Пользователь с указанным логином уже зарегистрирован!</p>";
                                print "</div>";
                                header('Refresh: 3; URL = addNewUserForm.php');
                                return FALSE;
                            }
                            mysqli_free_result($result);
                        }
                    }
                    $hash_pass = password_hash($_POST['passwordOfNewUser'], PASSWORD_DEFAULT);
                    $regTime = time();
			        $regTimeFormatted = date('Y-m-d H:i:s', $regTime);
	                $SQL = "INSERT INTO `Пользователи` (`Имейл`,`Логин`,`Пароль`,`Доступ`, `Регистрация`)
			                                VALUES  ('".$newEmailOfNewUser. "','".$newLoginOfNewUser. "','".$hash_pass. "', '$levelOfNewUser', '".$regTimeFormatted."')";
	                if (!mysqli_query($db, $SQL) === TRUE)
	                {
		            	printf("Ошибка: %s\n", mysqli_error($db));
	                }
                }
                else
                {
                    print "<div class='d-flex flex-column justify-content-center'>";
                        print "<p class='lead'>Пароли не совпадают!</p>";
                    print "</div>";
                    header('Refresh: 3; URL = addNewUserForm.php');
                    return FALSE;
                }
				EndDB();
				header("Location: indexForAuthorizedAdmin.php");
            }
		}

		function deleteUser() {
			global $db;
			$id = $_GET['id'];
			
			// Проверка входных данных
			if (!is_numeric($id)) {
				die("Неверный идентификатор пользователя");
			}
		
			// Удаление файлов пользователя
			$SQL = "SELECT `Название` FROM Файлы WHERE `Код пользователя`='$id'";
			if ($result_item = mysqli_query($db, $SQL)) {
				while ($row = mysqli_fetch_assoc($result_item)) {
					$file = "../audioForAuthorized/" . $row['Название'];
					if (file_exists($file)) {
						unlink($file);
					}
				}
				mysqli_free_result($result_item);
			} else {
				printf("Ошибка в запросе: %s\n", mysqli_error($db));
			}
		
			// Удаление записей о файлах пользователя из базы данных
			$SQL = "DELETE FROM Файлы WHERE `Код пользователя`='$id'";
			if (!mysqli_query($db, $SQL)) {
				printf("Ошибка в запросе: %s\n", mysqli_error($db));
			}
		
			// Удаление файлов переписки и самих сообщений переписки
			$SQL = "SELECT `Файл переписки` FROM Переписка WHERE `Код пользователя`='$id'";
			if ($result_item = mysqli_query($db, $SQL)) {
				while ($row = mysqli_fetch_assoc($result_item)) {
					$file = "../uploaded_files/" . $row['Файл переписки'];
					if ($file && file_exists($file)) {
						unlink($file);
					}
				}
				mysqli_free_result($result_item);
			} else {
				printf("Ошибка в запросе: %s\n", mysqli_error($db));
			}
		
			// Удаление записей переписки пользователя из базы данных
			$SQL = "DELETE FROM Переписка WHERE `Код пользователя`='$id'";
			if (!mysqli_query($db, $SQL)) {
				printf("Ошибка в запросе: %s\n", mysqli_error($db));
			}
		
			// Удаление пользователя из базы данных
			$SQL = "DELETE FROM Пользователи WHERE `Код пользователя`='$id'";
			if (!mysqli_query($db, $SQL)) {
				printf("Ошибка в запросе: %s\n", mysqli_error($db));
			}
		
			EndDB();
			header("Location: " . $_SERVER['HTTP_REFERER']);
			exit();
		}
		
		

	function deleteUsersFile()
	{
		global $db;
		$id = $_GET['id'];

		// Удаление файла из папки
		$SQL = "SELECT * FROM Файлы WHERE `Код файла`=".$id;
	
		if ($result_item = mysqli_query($db, $SQL)) 
		{
			$row = mysqli_fetch_assoc($result_item);
			$file = "../audioForAuthorized/" . $row['Название'];
			unlink($file);
			mysqli_free_result($result_item);
		}
		else
		{
			printf("Ошибка в запросе: %s\n", mysqli_error($db));
		}
	
		// Удаление записи из базы данных
		$SQL = "DELETE FROM Файлы WHERE `Код файла`='$id'";
	
		if (!$result = mysqli_query($db, $SQL)) 
		{
			printf("Ошибка в запросе: %s\n", mysqli_error($db));
			mysqli_free_result($result);
		}
		EndDB();
		header("Location: ".$_SERVER['HTTP_REFERER']);
	}
	function updateEmail()
	{
		global $db;
		if ($_SERVER['REQUEST_METHOD'] == 'POST') 
        {
            // Получение данных из формы
            $userId = $_POST['id'];
            $newUserEmail = $_POST['newUserEmail'];
		    // Проверка данных
		    if(!$_POST['newUserEmail']) 
		    {
                print "<div class='d-flex flex-column justify-content-center'>";
                    print "<p class='lead'>Не указан имейл!</p>";
                print "</div>";
                header('Refresh: 3; URL = indexForAuthorizedAdmin.php');
			    return FALSE;
		    } 
		    // Проверяем не зарегистрирован ли уже пользователь
		    $SQL = "SELECT `Имейл` FROM `Пользователи` WHERE `Имейл` LIKE '".$_POST['newUserEmail']. "'";
		    if ($result = mysqli_query($db, $SQL))
		    {
			    if(mysqli_num_rows($result)) // Если есть пользователь с такими имейлом и логином, то завершаем функцию
			    {
                    print "<div class='d-flex flex-column justify-content-center'>";
                        print "<p class='lead'>Пользователь с указанным имейлом уже зарегистрирован!</p>";
                    print "</div>";
                    header('Refresh: 3; URL = indexForAuthorizedAdmin.php');
				    return FALSE;
			    }
                else
                {
                	$SQL = "UPDATE Пользователи SET `Имейл` = '$newUserEmail' WHERE `Код пользователя` = $userId";
	                if (mysqli_query($db, $SQL) === FALSE) 
                    {
	                    printf("Ошибка: %s\n", mysqli_error($db));
	                    return FALSE;
	                }
                    print "<div class='d-flex flex-column justify-content-center'>";
                        print "<p class='lead'>Имейл успешно изменён!</p>";
                    print "</div>";                                 
                    header('Refresh: 3; URL = indexForAuthorizedAdmin.php');
	                return TRUE;
                }
				mysqli_free_result($result);
		    }
		    else
		    {
			    printf("Ошибка: %s\n", mysqli_error($db));
		    } 
	    }
        EndDB();
        header("Location: indexForAuthorizedAdmin.php");
	}
	function updateLewel()
	{
		global $db;
		if ($_SERVER['REQUEST_METHOD'] == 'POST') 
        {
            // Получение данных из формы
            $userId = $_POST['id'];
            $newUserLewel = $_POST['newUserLevel'];
            // Проверка данных
            if(!$_POST['newUserLevel']) 
            {
                print "<div class='d-flex flex-column justify-content-center'>";
                    print "<p class='lead'>Ошибка в передаче данных</p>";
				print "</div>";
                header('Refresh: 3; URL = indexForAuthorizedAdmin.php');
                return FALSE;
            }
            else
            {
                $SQL = "UPDATE Пользователи SET `Доступ` = '$newUserLewel' WHERE `Код пользователя` = $userId";
                if (mysqli_query($db, $SQL) === FALSE) 
                {
                    printf("Ошибка: %s\n", mysqli_error($db));
                    return FALSE;
                }
                print "<div class='d-flex flex-column justify-content-center'>";
                    print "<p class='lead'>Уровень доступа успешно изменён!</p>";
                print "</div>";                                 
                header('Refresh: 3; URL = indexForAuthorizedAdmin.php');                                 
                return TRUE;
            }                                                       
        }                                    
	}
	function updateLogin()
	{
		global $db;
		if ($_SERVER['REQUEST_METHOD'] == 'POST') 
		{
			// Получение данных из формы
			$userId = $_POST['id'];
			$newUserLogin = $_POST['newUserLogin'];
			// Проверка данных
			if(!$_POST['newUserLogin']) 
			{
				print "<div class='d-flex flex-column justify-content-center'>";
				print "<p class='lead'>Не указан логин!</p>";
				header('Refresh: 3; URL = indexForAuthorizedAdmin.php');
				return FALSE;
			}
			else
			{
				$SQL = "SELECT `Логин` FROM `Пользователи` WHERE `Логин` LIKE '" . $_POST['newUserLogin'] . "'"; 
				if($result = mysqli_query($db, $SQL)) 
				{
					// Если есть пользователь с таким логином, то завершаем функцию
					if(mysqli_num_rows($result) > 0) 
					{
						print "<div class='d-flex flex-column justify-content-center'>";  
							print "<p class='lead'>Пользователь с указанным логином уже зарегистрирован!</p>";
						print "</div>";
						header('Refresh: 3; URL = indexForAuthorizedAdmin.php');
					return FALSE;
					}
					elseif(mysqli_query($db, $SQL) === FALSE) 
					{
						printf("Ошибка: %s\n", mysqli_error($db));
						header('Refresh: 3; URL = indexForAuthorizedAdmin.php');
						return FALSE;
					}
					else
					{
						$SQL = "UPDATE Пользователи SET `Логин` = '$newUserLogin' WHERE `Код пользователя` = $userId";
						if (mysqli_query($db, $SQL) === FALSE) 
						{
							printf("Ошибка: %s\n", mysqli_error($db));
							return FALSE;
						}
					print "<div class='d-flex flex-column justify-content-center'>";
						print "<p class='lead'>Логин успешно изменён!</p>";
					print "</div>";                                 
					header('Refresh: 3; URL = indexForAuthorizedAdmin.php');                                 
					return TRUE;
					}                                                       
				} 
			}
		}
		else
		{
			printf("Ошибка: %s\n", mysqli_error($db));
		} 
		mysqli_free_result($result);
		EndDB();
		header("Location: indexForAuthorizedAdmin.php");
	}
	
	function load_user_messages()
	{
		global $db;
		$userId = $_GET['id'];
		$sql = "SELECT `Логин` FROM Пользователи WHERE `Код пользователя` = '$userId'";
		$result = mysqli_query($db, $sql);
		$row = mysqli_fetch_assoc($result);
		$user = $row['Логин'];
		mysqli_free_result($result);
		echo "<h1 class='mainTitleBig display-4'>Переписка с $user:</h1>";
		echo "<h2 class='mainTitleSmall'>Переписка с $user:</h2><br/>";
		print "<script>var userLogin = '" . $user . "';</script>";
		print "<div id='messagesContainer' class='messages-container text-light overflow-auto'></div><br/>";
		print "<form id='messageForm' action='send_admin_message.php' method='post' enctype='multipart/form-data'>";
			print "<input type='hidden' name='userId' value='" . $_GET['id'] . "'>";
			print "<label for='message'><h1 class='mainTitleBig display-4'>Написать новое сообщение:</h1><h2 class='mainTitleSmall'>Написать новое сообщение:</h2></label>";                              
			print "<textarea id='message' class='form-control form-control-lg' name='message' placeholder='Введите сообщение...'></textarea><br>";
			print "<label for='file-upload-button' class='custom-file-upload'><span class='upload-text'>Выберите файл</span></label>";
			print "<input type='file' id='file-upload-button' name='uploadedFile' accept='.jpeg,.jpg,.bmp,.pdf'>";
			print "<button class='btn-outline-light btn-lg rounded-right' type='submit'>Отправить</button>";
		print "</form>";
	}

	function send_admin_messages()
	{
		if ($_SERVER['REQUEST_METHOD'] == 'POST') 
		{
			global $db;
			if (!$db) 
			{
				echo "Ошибка подключения к базе данных: " . mysqli_connect_error();
				exit;
			}
		
			$userId = $_POST['userId'];
			$adminId = 1;
			$senderId = $adminId;
			$senderType = 'admin'; // Для администратора. Для пользователя используйте 'user'
			
			$message = isset($_POST['message']) ? mysqli_real_escape_string($db, htmlspecialchars($_POST['message'])) : '';
			$filePath = null;
			$fileName = null;
			$emeilMessage = null;
		
			// Проверка загрузки файла
			if (isset($_FILES['uploadedFile']) && $_FILES['uploadedFile']['error'] === UPLOAD_ERR_OK) 
			{
				$fileTmpPath = $_FILES['uploadedFile']['tmp_name'];
				$fileName = $senderId . time() . $_FILES['uploadedFile']['name'];
				$fileSize = $_FILES['uploadedFile']['size'];
				$fileType = $_FILES['uploadedFile']['type'];
				$fileNameCmps = explode(".", $fileName);
				$fileExtension = strtolower(end($fileNameCmps));
			
				$allowedfileExtensions = array('jpeg', 'jpg', 'bmp', 'pdf');
				if (in_array($fileExtension, $allowedfileExtensions)) 
				{
					$uploadFileDir = "../uploaded_files/";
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
				// Храним только имя файла
				$fileName = $fileName;
			 }
			 $sql = "SELECT `Имейл` FROM Пользователи WHERE `Код пользователя` = '$userId'";
			 $result = mysqli_query($db, $sql);
			 $row = mysqli_fetch_assoc($result);
			 $email = $row['Имейл'];
			 mysqli_free_result($result);
		
			 if (!empty($message) || !empty($fileName)) 
			 {
				$sql = "INSERT INTO Переписка (`Код пользователя`, `Код администратора`, `Сообщение`, `Отправитель`, `Тип отправителя`, `Файл переписки`)
										 VALUES ('$userId', '$adminId', '$message', '$senderId', '$senderType', '$fileName')";
										 $to = $email; // емайл получателя
										 $tema = "Новое сообщение на сайте: http://pheb.ru/speech_service/index.php"; // тема полученного емайла
										 $emeilMessage .= "Сообщение: Вы получили новое сообщение от администратора на сайте: http://pheb.ru/speech_service/index.php Вы можете
										 просмотреть его во вкладке 'Контакты'. С уважением! Администрация сайта 'speech_service'."; //полученное из формы name=message
										 $headers = 'MIME-Version: 1.0' . "\r\n"; // заголовок соответствует формату плюс символ перевода строки
										 $headers .= 'Content-type: text/html; charset=utf-8' . "\r\n"; // указывает на тип посылаемого контента
										 mail($to, $tema, $emeilMessage, $headers); //отправляет получателю на емайл значения переменных
			 }
			 elseif(!empty($message) || empty($fileName))
			 {
				 $sql = "INSERT INTO Переписка (`Код пользователя`, `Код администратора`, `Сообщение`, `Отправитель`, `Тип отправителя`)
										VALUES ('$userId', '$adminId', '$message', '$senderId', '$senderType')";
										 $to = $email; // емайл получателя
										 $tema = "Новое сообщение на сайте: http://pheb.ru/speech_service/index.php"; // тема полученного емайла
										 $emeilMessage .= "Сообщение: Вы получили новое сообщение от администратора на сайте: http://pheb.ru/speech_service/index.php Вы можете
										 просмотреть его во вкладке 'Контакты'. С уважением! Администрация сайта 'speech_service'."; //полученное из формы name=message
										 $headers = 'MIME-Version: 1.0' . "\r\n"; // заголовок соответствует формату плюс символ перевода строки
										 $headers .= 'Content-type: text/html; charset=utf-8' . "\r\n"; // указывает на тип посылаемого контента
										 mail($to, $tema, $emeilMessage, $headers); //отправляет получателю на емайл значения переменных
			 }
			 elseif(empty($message) || !empty($fileName))
			 {
				 $sql = "INSERT INTO Переписка (`Код пользователя`, `Код администратора`, `Сообщение`, `Отправитель`, `Тип отправителя`, `Файл переписки`)
										VALUES ('$userId', '$adminId', NULL, '$senderId', '$senderType', '$fileName')";
										 $to = $email; // емайл получателя
										 $tema = "Новое сообщение на сайте: http://pheb.ru/speech_service/index.php"; // тема полученного емайла
										 $emeilMessage .= "Сообщение: Вы получили новое сообщение от администратора на сайте: http://pheb.ru/speech_service/index.php Вы можете
										 просмотреть его во вкладке 'Контакты'. С уважением! Администрация сайта 'speech_service'."; //полученное из формы name=message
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
		 header("Refresh: 2; URL=load_user_messages.php?id=$userId");
	}
	?>
	