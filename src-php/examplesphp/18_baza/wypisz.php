<?php
include 'dbc.php';

$query = "select * from wpisy";
$wynik = $dbc->query($query);
while($row = $wynik->fetch_array(MYSQLI_ASSOC))
{
	foreach($row as $k=>$v){
	echo $k.' - '.$v.'<br/>'; 
}
}
?>