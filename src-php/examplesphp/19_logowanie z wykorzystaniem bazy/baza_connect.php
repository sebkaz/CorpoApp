<?php 
//definicja stałych potrzebnych do połączenia
define('DB_USER', 'root');
define('DB_PASSWORD', 'root');
define('DB_HOST', 'localhost');
define('DB_NAME', 'logowanie');
// łączymy się z bazą 
$dbc= new mysqli(DB_HOST,DB_USER,DB_PASSWORD,DB_NAME)
or die('Could not connect to MySQL: ');
?>
