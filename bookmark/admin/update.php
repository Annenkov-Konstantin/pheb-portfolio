<?php require_once "../start_mysql.php";
StartDB();
	
	$newNameOfNewGroup = htmlspecialchars($_POST['newNameOfNewGroup']);
    $newCodeOfNewGroup = htmlspecialchars($_POST['newCodeOfNewGroup']);

	$SQL = "INSERT INTO Группы (`Код группы`, `Группа`,`Код клиента`) 
                    VALUES ('$newCodeOfNewGroup', '$newNameOfNewGroup', '1')";
	
	if (!mysqli_query($db, $SQL) === TRUE)
	{
		printf("Ошибка: %s\n", mysqli_error($db));
	}
EndDB();
header("Location: show_table_user_group.php");
?>
