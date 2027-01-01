<?php require_once "../start_mysql.php";
StartDB();
	
	$selectedCodeOfGroup = $_POST['selectedCodeOfGroup'];
	$newNameOfGroup  = htmlspecialchars($_POST['newNameOfGroup']);


	$SQL = "UPDATE `Группы` SET `Группа`='$newNameOfGroup' WHERE `Код группы`='$selectedCodeOfGroup'";
	
	if (!mysqli_query($db, $SQL) === TRUE)
	{
		printf("Ошибка: %s\n", mysqli_error($db));
	}
EndDB();
header("Location: show_table_user_group.php");
