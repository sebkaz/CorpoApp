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
				$elementy = explode(';',$wiersze[$licznik]);
				echo '<tr>';
				echo '<td>'.$elementy[0].'</td>';
				echo '<td>'.$elementy[1].'</td>';	
				echo '<td>'.$elementy[2].'</td>';
				echo '</tr>';
				$licznik = $licznik +1;	
			}
		 ?>
	</table>
</body>
</html>