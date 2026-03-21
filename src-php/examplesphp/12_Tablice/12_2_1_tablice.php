<!doctype html>
<html>
<head>
<meta charset="utf-8"/>
<title> Warunki w PHP</title>
</head>
<body>
	<table>
		<tr>
			<th>Imię</th>
			<th>Nazwisko</th>
			<th>Ocena</th>
		</tr>
		<?php
			$wiersze=file('dane.txt');
			$licznik = 0;
			while($licznik<count($wiersze)){
				echo '<tr>';
				echo '<td>'.$wiersze[$licznik].'</td>';
				echo '<td>'.$wiersze[$licznik].'</td>';	
				echo '<td>'.$wiersze[$licznik].'</td>';
				echo '</tr>';
				$licznik = $licznik +1;	
			}
		 ?>
	</table>
</body>
</html>