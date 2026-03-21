<?php 
define('DB_HOST','localhost');
define('DB_USER','root');
define('DB_PASSWORD','root');
define('DB_NAME','cwiczenia');

$dbc = new mysqli(DB_HOST,DB_USER,DB_PASSWORD,DB_NAME) or die("Brak połączenia z bazą ");
//$dbc =  mysqli_connect(DB_HOST,DB_USER,DB_PASSWORD,DB_NAME) or die("Brak połączenia z bazą ");
/* check connection */
if ($mysqli->connect_errno) {
    printf("Connect failed: %s\n", $mysqli->connect_error);
    exit();
}
echo 'połączenie z bazą ok <br />';
/* ustawienie kodowania  */ 
$dbc -> query("SET NAMES 'utf8'");


//mysqli_close($dbc);


?>