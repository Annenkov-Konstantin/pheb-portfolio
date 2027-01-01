<?php $title = "Редактирование клиентов"; require_once "header.php"; 
StartDB();
	$id = $_POST['id'];
    //print $id;
	$userLogin  = htmlspecialchars($_POST['userLogin']);
    //print $userLogin;
	$selectedUserLevel = $_POST['userLevel'];
	$SQL = "UPDATE Клиенты SET `Логин`='$userLogin', `Доступ`='$selectedUserLevel' WHERE `Код клиента`='$id'";
    if (!$result = mysqli_query($db, $SQL)) 
	{
		printf("Ошибка в запросе: %s\n", mysqli_error($db));
	}
EndDB();
header("Location: indexForAuthorized.php");	
