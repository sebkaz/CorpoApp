<!doctype html>
<html>
<head>
<meta charset="utf-8"/>
<title> Zmienne z URL w PHP</title>
</head>
<body>
<h2>Do adresu przeglądarki wpisz : ?promien=2</h2>
<?php
$promien = $_GET['promien'];
$pi = 3.1415;
$obwod = 2 * $pi * $promien;
$pole = $pi * $promien *$promien;
$objetosc = 4 * $pi * $promien * $promien * $promien /3;
echo 'Dla promienia'.$promien.'obwód wynosi: '.$obwod.', pole 
      powierzchni wynosi: '.$pole.'a objętość: '.$objetosc;

?>
</body>
</html>

