<?php

session_start();

$FORM = <<<Id
<form action=" " method="POST">
<label>Login</label><input type="text" name="username" />
<br/>
<label>Hasło</label><input type="text" name="password" />
<input type="hidden" name="check" value="1">
<input type="submit" value="wyslij">
</form>
Id;


define("LOGIN","gowork");
define("HASLO","gowork");

//echo $_POST['check'];
if(isset($_POST['check'])){
	unset($_POST['check']);
	if(($_POST['username'] == LOGIN) && ($_POST['password'] == HASLO))
	{
		$_SESSION['logged'] = true;
		$_SESSION['login'] = $_POST['username'];
	}
	else{
		echo '<p style="color:red"> podałeś błędne dane</p>';
	}
}
if(isset($_SESSION['logged']) && (!empty($_SESSION['login']))){
	echo '<p>Zostałeś pomyślnie zalogowany</p>';
	echo '<a href="logout.php" >Wyloguj </a>';

}
else
{
	echo $FORM;

}

?>