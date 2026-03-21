<?php

if(isset($_GET['promien'])){
	$promien = $_GET['promien'];
	$pi = 3.1415;
	$obwod = 2 * $pi * $promien;
	$pole = $pi * $promien *$promien;
	$objetosc = 4 * $pi * $promien * $promien * $promien /3;
	$output =  'Dla promienia'.$promien.'obwód wynosi: '.$obwod.', pole 
      	  powierzchni wynosi: '.$pole.'a objętość: '.$objetosc;
    include 'strona.html.php';  	  
}
else{
	$output = '<form method="GET">
			   <input type="text" name="promien">
			   <input type="submit" value="Oblicz!">
		       </form>';

	include 'strona.html.php';
}

?>
