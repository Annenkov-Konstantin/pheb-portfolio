<?php
$file = './admin/stat.log';  // файл для записи истории посещения сайта
$size_max = 1000;      // ограничение размера log-файла 

$date = date("H:i:s d.m.Y");
$agent = $_SERVER['HTTP_USER_AGENT'];
$server = $_SERVER['SERVER_NAME'];
$home = $_SERVER['REQUEST_URI'];
$usersIP = $_SERVER['REMOTE_ADDR'];
/*$authoredUser = $_SERVER['PHP_AUTH_USER'];
$authoredUserInside = $_SERVER['REDIRECT_REMOTE_USER'];
$querySource = $_SERVER['QUERY_STRING'];*/


$data = $date."|".$agent."|".$server."|".$home."|".$usersIP."|\r\n"; //"|".$authoredUser."|".$authoredUserInside."|".$querySource.

if(file_exists($file) && filesize($file) <= $size_max)
{
  file_put_contents($file, $data, FILE_APPEND);
}
else 
{
  $handle = fopen($file, 'a');
  fwrite($handle, $data);
  fclose($handle);
}
?>