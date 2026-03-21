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

$sql='update joke set jokedate="2012-04-01" where joketext like "%blondynk%"';
$affectedRows=$pdo ->exec($sql);	

}
catch (PDOException $e)
{
	// tutaj generujemy komunikat z wyjątku metodą getMessage();
 $output ='blad przy tworzeniu tabeli: '.$e->getMessage();
 include 'output.html.php';
 exit();
}
$output="zmodyfikowano $affectedRows kolumn ";
include 'output.html.php';
?>