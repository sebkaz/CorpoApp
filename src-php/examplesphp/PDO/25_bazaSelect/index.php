<?php
try
{
$pdo= new PDO('mysql:host=localhost;dbname=ijdb','seba','1qazxsw2');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->exec('SET NAMES "utf8"');
	
}
catch (PDOException $e)
{
	// tutaj generujemy komunikat z wyjątku metodą getMessage();
 $output ='Nie nawiązano połączenia z serwerem bazy danych: '.$e->getMessage();
 include 'output.html.php';
 exit();
}

try
{

$sql='select joketext from joke';
$result=$pdo ->query($sql);	

}
catch (PDOException $e)
{
	// tutaj generujemy komunikat z wyjątku metodą getMessage();
 $error ='blad przy select: '.$e->getMessage();
 include 'error.html.php';
 exit();
}
while($row=$result->fetch())
{
	$jokes[]=$row['joketext'];
}
include 'jokes.html.php';
?>