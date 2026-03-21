<?php 
if(!isset($_POST['check'])){
	include 'form.html.php';
	exit();
}
include 'dbc.php';
// $dbc = new mysqli('host','user','haslo','baza') or die("brak polaczenia z bazy");
$data = date("Y-m-d");
$trescWpisu = htmlspecialchars($_POST['wpis'],ENT_QUOTES,'UTF-8'); 
$query = $dbc->prepare("insert into wpisy (wpis,data_w,id_a)
	values (?,'$data',1)")or die("Nie przygotowano zapytania");
$query->bind_param("s",$trescWpisu);
$query->execute();
$query->close();

echo "wpis dodano ";			 