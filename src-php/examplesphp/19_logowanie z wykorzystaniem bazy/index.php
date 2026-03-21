<?php
session_start();

if(isset($_POST['check'])){

include 'haslo.class.php';
//htmlspecialchars() !!!!
$sprawdz=new haslo;
$check=$sprawdz->sprawdzHaslo($_POST['login'],$_POST['haslo']);
if($check){
	$_SESSION['logged'] = true;
	$_SESSION['login'] = $_POST['login'];
}




}
if(isset($_GET['logout'])){
	session_destroy();
	header('Location: index.php');
}
if(isset($_POST['rejestr'])){

	echo "chcesz dodac";
	echo $_POST['login'].' '.$_POST['haslo'];
}
// sekcja rejestracji 
if(isset($_GET['rejestruj'])){
include 'rejestr.html.php';
}

//#############################
if($_SESSION['logged'] && (!empty($_SESSION['login'])))
{
	include 'strona.html.php';
}
else
{
	include 'logowanie.html';
}




?>
