<?php

include 'dbc.php';

$query = "CREATE TABLE testowa(id int not null auto_increment primary key,
	liczba1 Int not null, liczba2 int null, data DATE null)DEFAULT CHARACTER SET utf8 Engine=INNODB;";
$wynik = $dbc->query($query) or die("Zapytanie nie wykonało się!!! ");
echo "Tabela została dodana do bazy";
//$query2 = "drop table testowa";
//$wynik2 = mysqli_query($dbc,$query2) or die ("nie można usunąć tablicy z bazy");
?>