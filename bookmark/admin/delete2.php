<?php $title = "Удаление группы"; require_once "header.php"; 
StartDB();
	$groupCode = $_GET['id'];

	// Удаление записи из базы данных
	$SQL = "DELETE FROM Группы WHERE `Код группы`='$groupCode'";

	if (!$result = mysqli_query($db, $SQL)) 
	{
		printf("Ошибка в запросе: %s\n", mysqli_error($db));
	}
EndDB();
header("Location: ".$_SERVER['HTTP_REFERER']);
