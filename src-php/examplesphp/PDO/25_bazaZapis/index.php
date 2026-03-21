<?php
if (isset($_GET['addwpis'])) {
	include 'form.html.php';
	exit();
}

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
 include 'error.html.php';
 exit();
}

if(isset($_POST['joketext']))
{
try
{

$sql='insert into joke set 
		joketext =:joketext,
		jokedate = CURDATE()';
	$s=$pdo->prepare($sql);	
	$s=bindValue(':joketext',$_POST['joketext']);
	$s->execute();	

}
catch (PDOException $e)
{
	// tutaj generujemy komunikat z wyjątku metodą getMessage();
 $error ='blad przy dodawaniu wpisu: '.$e->getMessage();
 include 'error.html.php';
 exit();
}
header('Location: .');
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
include 'wpis.html.php';
?>