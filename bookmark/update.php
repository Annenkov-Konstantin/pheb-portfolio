<?php require_once "start_mysql.php";
StartDB();
	$id = $_POST['id'];
	$tab  = htmlspecialchars($_POST['tab']);
	$siteurl  = htmlspecialchars($_POST['siteurl']);
	$codeOfSelectedGroup = $_POST['selectedGroup'];
	//$SQL = "UPDATE Закладки SET `Закладка`='$tab', `Адрес`='$siteurl' WHERE `Код закладки`='$id'";
	$stmt = $db->prepare("UPDATE Закладки SET Закладка=?, Адрес=?, `Код группы`=? WHERE `Код закладки`=?"); 
  	$stmt->bind_param("ssii", $tab, $siteurl, $codeOfSelectedGroup, $id);
  	$stmt->execute();
	/* if (!$result = mysqli_query($db, $SQL)) 
	{
		printf("Ошибка в запросе: %s\n", mysqli_error($db));
	} */
EndDB();
header("Location: edit_table.php");	
