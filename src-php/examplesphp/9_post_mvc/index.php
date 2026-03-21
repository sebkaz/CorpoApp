<?php
if(!isset($_REQUEST['iloscoleju']))
{
	include 'form.html.php';
}
else
{
if($_REQUEST['iloscoleju']=="" || $_REQUEST['iloscopon']=="" || $_REQUEST['iloscswiec']==""){
$output ="<h1>Nie wpisałeś ilości towarów !!!</h1>";
}
else{

$head = <<<header
<h2>Części samochodowe</h2>
<h3>Wynik zamówienia</h3>
header;

$datazam = date('H:i,  jS F');
$data = "<p> zamówienie przyjęte o: $datazam </p>";

$opony=$_REQUEST['iloscopon'];
$olej=$_REQUEST['iloscoleju'];
$swiece=$_REQUEST['iloscswiec'];


$wynik = '<p>Państwa zamówienie wygląda następująco: <br/>'
		.$opony.' opony <br/>'
		.$olej.' butelek oleju <br/>'
		.$swiece.' świec </p>';

$ilosc = 0;
$ilosc = $opony+$olej+$swiece;
$wynik_two.='<p> Łącznie zamówiono '.$ilosc.' produktów.</p>';

$dozaplaty = 0.00;

define('CENAOPONY',180);
define('CENAOLEJ',68);
define('CENASWIECE',13);

$dozaplaty = $olej * CENAOLEJ
		   + $opony * CENAOPONY
		   + $swiece * CENASWIECE;

$wynik_two.= 'Do zapłaty (netto): '.number_format($dozaplaty,2).' zł <br/>';

$tax = 0.21; //podatek 21%
$zaplac = $dozaplaty * (1 + $tax);

$wynik_two.= 'Do zapłaty (brutto): '.number_format($zaplac,2).' zł <br/>';

$wynik_two.= "<h2> Dziękujemy </h2>";


$output = $head.' '.$data.' '.$wynik.' '.$wynik_two; 
}

include 'zamowienie.html.php';

}

?>