<?php 
class haslo
{
//fun return 1 -wszystko ok return 0 -  bledne dane

public function sprawdzHaslo($log,$haslo)
{
//sprawdzenie dlugosci znakow 

$a=strlen($log);
$b=strlen($haslo);
if($a<3||$a>20||$b<4||$b>40)
	{
		return 0;
	}
//połączenie z serwerem

require "baza_connect.php";

//zapytanie sprawdzajace
$sql=$dbc->prepare("select count(*) from users where imie=? and password=?");
//$query="select count(*) from users where imie='$log' and password='$haslo'";
$sql->bind_param('ss',$log,$haslo);
if(!$result=$sql->execute())
	{
		echo "Nieprawidlowe zapytanie";
		$dbc->close();
		return 0;
	}
//sprawdzenie wynikow zapytania
	
if(!$row=$result->fetch_array(MYSQLI_NUM))
	{
		return 0;
	}
else 
	{
		if($row[0]==1)
		{	
			return 1;
		}
		else 
		{
			return 0;
		}
	}
}
}

