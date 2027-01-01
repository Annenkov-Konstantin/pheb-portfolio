<?php
session_start();
require_once '../start_mysql.php';

StartDB();

if (!$db) 
{
    echo json_encode(['error' => 'Ошибка подключения к базе данных: ' . mysqli_connect_error()]);
    exit;
}

$userId = isset($_GET['userId']) ? $_GET['userId'] : '';

if (empty($userId)) 
{
    echo json_encode(['error' => 'Не указан идентификатор пользователя']);
    exit;
}

$adminId = 1; // Код администратора
$sql = "SELECT * FROM Переписка WHERE `Код пользователя` = '$userId' AND `Код администратора` = '$adminId' ORDER BY `Дата` DESC";
$result = mysqli_query($db, $sql);

if (!$result) 
{
    echo json_encode(['error' => 'Ошибка выполнения запроса: ' . mysqli_error($db)]);
    exit;
}

$messages = array();
while ($row = mysqli_fetch_assoc($result)) 
{
    $messages[] = $row;
}

header('Content-Type: application/json');
echo json_encode($messages);

EndDB();
?>

