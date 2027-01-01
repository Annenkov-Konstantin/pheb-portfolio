<?php require_once "../start_mysql.php";
StartDB();
	
	$newLoginOfNewUser = htmlspecialchars($_POST['newLoginOfNewUser']);
    $levelOfNewUser = htmlspecialchars($_POST['levelOfNewUser']);
	$hash_pass = password_hash($_POST['passwordOfNewUser'], PASSWORD_DEFAULT);
	$SQL = "INSERT INTO `Клиенты` (`Логин`,`Пароль`,`Доступ`)
			  VALUES  ('".$newLoginOfNewUser. "','".$hash_pass. "', '$levelOfNewUser')";

	if (!mysqli_query($db, $SQL) === TRUE)
	{
		printf("Ошибка: %s\n", mysqli_error($db));
	}
EndDB();
header("Location: indexForAuthorized.php");
?>