<?php 
/*
Autor: Sebastian Zając
Utworzony: 10.10.2013
Cel: przetwarzanie zamówienia klientów
*/
?>

<html>
<head>
<title>Części samochodowe - wynik zamówienia</title>
<meta charset="utf-8" />
</head>
<body>

<h1>Części samochodowe</h1>
<h2>Wynik zamówienia</h2>
<?php

echo '<p> zamówienie przyjęte o '.date("H:i ,  jS F Y").'</p>';


$opony=$_POST['iloscopon'];
$olej=$_POST['iloscoleju'];
$swiece=$_POST['iloscswiec'];
echo '<br/>';
echo "Państwa zamówienie wygląda następująco: <br/>  ";
echo $opony." opony <br/>";
echo $olej.' butelek oleju <br/>'; 
echo $swiece.' świec<br/>';


$ilosc = 0;
$ilosc = $opony+$olej+$swiece;
echo '<p> Łącznie zamówiono'.$ilosc.' produktów.</p>';
$dozaplaty = 0.00;

define('CENAOPONY',180);
define('CENAOLEJ',68);
define('CENASWIECE',13);

$dozaplaty = $olej * CENAOLEJ
		   + $opony * CENAOPONY
		   + $swiece * CENASWIECE;

echo 'Do zapłaty (netto): '.number_format($dozaplaty,2).' zł <br/>';

$tax = 0.21; //podatek 21%
$zaplac = $dozaplaty * (1 + $tax);

echo 'Do zapłaty (brutto): '.number_format($zaplac,2).' zł <br/>';

echo "<h2> Dziękujemy </h2>";


?>
</body>
</html>
