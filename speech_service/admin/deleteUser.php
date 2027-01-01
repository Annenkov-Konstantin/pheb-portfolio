<?php session_start(); require_once "../start_mysql.php";  require_once "main.php";
	
	StartDB();
	$calledFunction = 'deleteUser';
	checkForAdminRights($calledFunction);