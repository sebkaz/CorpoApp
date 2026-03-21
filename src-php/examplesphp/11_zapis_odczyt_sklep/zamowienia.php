<!doctype html>
<html lang="pl">
<head>
<title>Części samochodowe - wynik zamówienia</title>
<meta charset="utf-8" />
</head>
<body>

<h1>Części samochodowe</h1>
<h2>Zamówienia</h2>
<?php

if ($plik = fopen("zamowienia/zamowienia.txt",'r'))
  {
  	while ($linia=fgets($plik))
   	 	{
   		 	echo $linia.'<br/>';
   	 	}
  	fclose($plik);
  }
else die ("Brak zamówień! Proszę spróbować później.");



?>
</body>
</html>


