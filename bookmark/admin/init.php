<?php session_start(); $title="Создание таблиц"; require_once "header.php";?>
<!DOCTYPE html>
<html lang="ru">
<head>
<title>Создание таблиц</title>
<meta charset="utf-8">
<link rel="stylesheet" href="style.css" >
</head>
<body>
        <div id="wrapper">
			<div id="header">
            <h2>Панель администрирования</h2>
			</div> 

			<div id="content">
            <h2>Подключение к БД</h2>
            <?php StartDB(); ?>

            <h2>Создание таблиц</h2>
            <?php InitDB(); ?>

            <br><a href="index.php">Вернуться на Панель администрирования</a>

            </div> 
            <div id="footer">
            </div>

        </div> 	
    </body>
</html>