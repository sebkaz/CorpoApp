<!doctype html>
<html>
<head>
<meta charset="utf-8"/>
<title> Warunki w PHP</title>
</head>
<body>

<form method="GET">
	<input type="text" name="promien">
	<input type="submit" value="Oblicz!">
</form>

<?php


if(isset($_GET['promien'])){
	$promien = $_GET['promien'];
	$pi = 3.1415;
	$obwod = 2 * $pi * $promien;
	$pole = $pi * $promien *$promien;
	$objetosc = 4 * $pi * $promien * $promien * $promien /3;
	echo 'Dla promienia '.$promien.' obwód wynosi: '.$obwod.', pole 
      	  powierzchni wynosi: '.$pole.' a objętość: '.$objetosc;
}


?>
</body>
</html>