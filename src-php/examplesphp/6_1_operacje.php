<!doctype html>
<html>
<head>
<meta charset="utf-8"/>
<title> Zmienne w PHP</title>
</head>
<body>

<?php
$promien = 7;
$pi = 3.1415;
$obwod = 2 * $pi * $promien;
$pole = $pi * $promien *$promien;
$objetosc = 4 * $pi * $promien * $promien * $promien /3;
echo 'Dla promienia'.$promien.'obwód wynosi: '
.$obwod.', pole powierzchni wynosi: '.$pole.'a objętość: '.$objetosc;

?>
</body>
</html>

