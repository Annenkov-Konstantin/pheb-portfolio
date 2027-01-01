<?php session_start(); require_once "../start_mysql.php";  require_once "main.php";
        StartDB();
        $id = $_GET['id'];

		// Удаление файла из папки
		$SQL = "SELECT * FROM Переписка WHERE `Код сообщения`=".$id;
		$result_item = mysqli_query($db, $SQL);
		$row = mysqli_fetch_assoc($result_item);
		$file = "../uploaded_files/" . $row['Файл переписки'];
	
		if ($file) 
		{
			unlink($file);
		}
		else
		{
			printf("Ошибка в запросе: %s\n", mysqli_error($db));
		}
		mysqli_free_result($result_item);
	
		// Удаление записи из базы данных
		$SQL = "DELETE FROM Переписка WHERE `Код сообщения`='$id'";
	
		if (!$result = mysqli_query($db, $SQL)) 
		{
			printf("Ошибка в запросе: %s\n", mysqli_error($db));
			mysqli_free_result($result);
		}
		EndDB();
		header("Location: ".$_SERVER['HTTP_REFERER']);