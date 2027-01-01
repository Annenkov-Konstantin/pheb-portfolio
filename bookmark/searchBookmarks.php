<?php
session_start();
// Подключение к базе данных
require_once "start_mysql.php";
StartDB();
global $db;

// Получение поискового запроса из AJAX-запроса
if(isset($_POST['query'])) {
  $query = $_POST['query'];
  $userId = $_SESSION['iduser'];
  $SQL = "SELECT * FROM Закладки WHERE `Код клиента` = $userId AND `Закладка` LIKE '%$query%'"; // Или другое подходящее поле для поиска

  if ($result = mysqli_query($db, $SQL)) {
    if(mysqli_num_rows($result) > 0) {
      while( $row = mysqli_fetch_assoc($result) ) {
        $url = 'http://'.$row['Адрес'];
        echo "<div class='flex-item'><a href='".$url."'><img class='img-fluid img-of-site' src='".$row['Скриншот']."'></a></div>";
      }
    } 
    }
  } else {
    echo "Ошибка в запросе: " . mysqli_error($db);
  }

?>