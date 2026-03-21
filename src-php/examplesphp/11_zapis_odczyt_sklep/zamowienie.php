<?php 
/*
Autor: Sebastian Zając
Utworzony: 01.04.2015
Cel: przetwarzanie zamówienia klientów
*/

$opony		   = $_REQUEST['iloscopon'];
$olej 		   = $_REQUEST['iloscoleju'];
$swiece		   = $_REQUEST['iloscswiec'];
$adres 		   = $_REQUEST['adres'];
$data  	       = date('H:i , jS F Y'); 
?>
<!doctype html>
<html lang="pl">
<head>
<title>Części samochodowe - wynik zamówienia</title>
<meta charset="utf-8" />
</head>
<body>

<h1>Części samochodowe</h1>
<h2>Wynik zamówienia</h2>
<?php

echo '<p> zamówienie przyjęte o '.$data.'</p>';
echo '<p>Państwa zamówienie wygląda następująco: </p>';
$ilosc = 0;
$ilosc = $opony+$olej+$swiece;
if($ilosc == 0){
	echo "Nie złożyłeś poprawnie zamówienia!!!<br/></body></html>";
	exit;
}
else{
	if($opony >0){
		echo $opony." opony <br/>";
	}
	if($olej >0){
		echo $olej.' butelek oleju <br/>';
	}
	if($swiece >0){
		echo $swiece.' świec <br/>';
	}
}

$wartosc = 0.00;

define('CENAOPONY',180);
define('CENAOLEJ',68);
define('CENASWIECE',13);
 
echo '<p> Łącznie zamówiono '.$ilosc.' produktów.</p>';

$wartosc = $olej * CENAOLEJ
		   + $opony * CENAOPONY
		   + $swiece * CENASWIECE;
$tax = 0.21; //podatek 21%
$wartosc = $wartosc * (1 + $tax);
$wartosc = number_format($wartosc,2);

echo '<p>Wartość zamówienia (brutto): '.$wartosc.' zł </p>';
echo '<p> Adres wysyłki: '.$adres.'</p>';

$dopliku = $data." \t ".$opony." opon \t ".$olej." butelek oleju \t ".
		 $swiece." świec zapłonowych \t ".$wartosc." PLN \t ".$adres." \n";

$plik = @fopen("zamowienia/zamowienia.txt",'a');
if(!$plik){
	echo '<p><strong>Państwa zamówienie nie może zostać w tej chwili przyjęte. 
	Proszę spróbować później</strong></p></body></html>';
	exit;
}
fwrite($plik, $dopliku);
fclose($plik);

echo "<p> Zamówienie zapisane</p>";
echo "<h2> Dziękujemy </h2>";

?>
</body>
</html>
