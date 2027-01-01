<?php 
require_once "start_mysql.php";
StartDB();
header("Location: ".$_SERVER['HTTP_REFERER']);
?>
