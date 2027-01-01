<?php

$db;

function StartDB()
{
	global $db;
	$db = mysqli_connect("localhost","u152628_konstantina","mGt7CX-S2R","u152628_minebd");


	if (mysqli_connect_errno()) 
	{
		print "Не удалось подключиться: %s\n".mysqli_connect_error();
		exit();
	}
	//mysqli_set_charset($db, "utf8");
	    // Установка кодировки соединения с базой данных
    mysqli_set_charset($db, "utf8mb4");
}

function EndDB()
{
	global $db;
	mysqli_close($db);
}	
