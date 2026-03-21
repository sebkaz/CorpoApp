<!doctype html>
<html>
<head>
<meta charset="utf-8"/>
<link href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/css/bootstrap.min.css" rel="stylesheet"  >
</head>
<body>
	<div class="container">
		<div class="jumbotron">
			
			<?php
$imie="Sebastian";
$nazwisko="Zajac";
$imie_nazwisko=$imie.$nazwisko;
echo 'to jest tekst powstały z połączenia zmiennej $imie'." ($imie) ".'i $nazwisko: '." ($nazwisko)".$imie_nazwisko;
echo "<br>";

echo "Twoje imie ma ".(strlen($imie))." liter <br/>";
echo "Można je zapisać jako  ".(strtoupper($imie));

?>

		</div>
		
	</div>

</body>
</html>
