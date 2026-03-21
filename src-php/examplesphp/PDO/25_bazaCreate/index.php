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

$sql='create table joke (
	id int not null auto_increment primary key,
	joketext text,
	jokedate date not null)default character set utf8 engine=InnoDB';
$pdo ->exec($sql);	

}
catch (PDOException $e)
{
	// tutaj generujemy komunikat z wyjątku metodą getMessage();
 $output ='blad przy tworzeniu tabeli: '.$e->getMessage();
 include 'output.html.php';
 exit();
}
$output="utworzono tabele";
include 'output.html.php';
?>