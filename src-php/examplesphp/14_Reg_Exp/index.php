<?php
if(!isset($_POST['imiedar']))
{
	include 'form.html.php';
	exit();
}

$hack=false;
$imie=htmlspecialchars($_POST["imiedar"],ENT_QUOTES,'UTF-8');
$adres=htmlspecialchars($_POST["adres"],ENT_QUOTES,'UTF-8');
$kwota=htmlspecialchars($_POST["kwota"],ENT_QUOTES,'UTF-8');
$kk_rodzaj=htmlspecialchars($_POST["kk_rodzaj"],ENT_QUOTES,'UTF-8');
$kk_numer=htmlspecialchars($_POST["kk_numer"],ENT_QUOTES,'UTF-8');
$kk_data=htmlspecialchars($_POST["kk_data"],ENT_QUOTES,'UTF-8');
$pole="";

//Weryfikacja danych

if(!preg_match("/^[a-zA-Z]*$/",$kwota)) {$hack=true; $pole.="Imię, ";}
//można też sprawdzić czy długość znaków jest różna od zera 
if(strlen($adres)==0) {$hack=true; $pole.=" Adres, ";}
//sprawdzamy czy kwota została podana tak jak w formularzu z zakresu 5-100
//if($kwota < 5 || $kwota > 100) {$hack=true; $pole.=" Kwota, ";}
 //echo $kwota;
 if(!preg_match("/^[0-9]*[05]$/",$kwota))
 	{$hack=true; $pole.=" Kwota, ";}
 if(!preg_match("/^([0-9]{4}[\ \-]?){4}$/", $kk_numer))
 {	$hack=true; $pole=" Numer Karty ";}
 if(!preg_match("/^[0-9]{4}$/", $kk_data))
 {	$hack=true; $pole=" Data Karty ";}
//sprawdzamy czy pola wybory to te podane z pol danych karty to : Visa, Mastercard i American Express
switch($kk_rodzaj) {
	case "Visa": break;
	case "Mastercard": break;
	case "Amierican Express": break;
	default: $hack=true; $pole.=" Rodzaj karty kredytowej, ";
	break;
}
	
if($hack){
include('error.html.php');
exit();
}
include('dzieki.html.php');
?>
 
