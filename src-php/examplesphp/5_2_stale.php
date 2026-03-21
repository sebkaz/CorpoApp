<?php
define ("Pi",3.1415);
$promien = 43;
?>
<html>
<head>
	<title>Zmienne i stałe</title>
</head>
<body>
<?php
echo "tekst wyswietlany przez stale: ";
echo Pi;
echo '<br/>';
echo "tekst wyswietlany przez zmienne: ";
echo $promien;
$promien = 2;
// echo "\n<br />\n";
echo "a to jest nowa \n wartosc zmienne promien: ";
echo $promien;
$czas = date("Y");
echo $czas;

?>
</body>
</html>
