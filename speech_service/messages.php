<?php
session_start();
require_once "start_mysql.php";

StartDB();

$userId = $_SESSION['iduser'];
$adminId = 1; // Код администратора
if (!$db) {
    echo json_encode(['error' => 'Ошибка подключения к базе данных: ' . mysqli_connect_error()]);
    exit;
}

$sql = "SELECT * FROM Переписка WHERE `Код пользователя` = '$userId' AND `Код администратора` = '$adminId' ORDER BY `Дата` DESC";
$result = mysqli_query($db, $sql);

if (!$result) {
    echo json_encode(['error' => 'Ошибка выполнения запроса: ' . mysqli_error($db)]);
    exit;
}

$messages = array();
while ($row = mysqli_fetch_assoc($result)) {
    $messages[] = $row;
}

header('Content-Type: application/json');
echo json_encode($messages);

EndDB();
?>


