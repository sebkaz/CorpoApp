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
			function OcenaZaPunkty($punkty){
					switch($punkty){
						case $punkty<20:
						return '2';
						break;
						case $punkty<25:
						return '3';
						break;
						case $punkty<30:
						return '3+';
						break;
						case $punkty<35:
						return '4';
						break;
						case $punkty<38:
						return '4+';
						break;
						default:
						return '5';
						break;
					}

	
			}


			$wiersze=file('dane2.txt');

			$licznik = 0;
			while($licznik<count($wiersze)){
				$elementy = explode(';',$wiersze[$licznik]);
				echo '<tr>';
				echo '<td>'.$elementy[0].'</td>';
				echo '<td>'.$elementy[1].'</td>';	
				echo '<td>'.OcenaZaPunkty($elementy[2]).'</td>';
				echo '</tr>';
				$licznik = $licznik +1;	
			}
		 ?>
	</table>
</body>
</html>