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
 $output ='Nie nawiązano połączenia z serwerem bazy danych:
  '.$e->getMessage();
 include 'output.html.php';
 exit();
}
$output="Nawiązano połączenie z bazą";
include 'output.html.php';
?>