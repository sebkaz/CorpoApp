<?php 


session_start();

if(isset($_SESSION['logged']) && (!empty($_SESSION['login']))){
	echo 'Sesja została zakończona - zostałeś wylogowany';
	echo '<br><a href="login.php">Zaloguj </a>';
	session_destroy();

}else
{
	echo "nie można wylogować nie zalogowanego użytkwonika";

}