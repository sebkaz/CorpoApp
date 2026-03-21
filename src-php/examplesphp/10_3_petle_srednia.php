<!doctype html>
<html>
<head>
<meta charset="utf-8"/>
<title> Warunki w PHP</title>
</head>
<body>
<form method="get">
	<?php
		$liczbapol=1;
		while($liczbapol<=10)
		{
			echo 'Ocena nr '.$liczbapol.': ';
			echo '<input type="text" name="ocena'.$liczbapol.'" placeholder="'.$_GET['ocena'.$liczbapol].'" /><br/>';
			$liczbapol+=1;
		}
	?>
	<input type="submit" value="Policz średnią">
</form>
<?php 
$liczbapol = 1;
$liczbaocen = 0;
$sumaocen = 0;
while($liczbapol <= 10){
	if($_GET['ocena'.$liczbapol]>0){
		$liczbaocen=$liczbaocen+1;
		$sumaocen = $sumaocen + $_GET['ocena'.$liczbapol];
	}
	$liczbapol = $liczbapol + 1;
}
if($liczbaocen>0){
	$srednia=$sumaocen/$liczbaocen;
	echo '<p>Liczba wpisanych ocen: '.$liczbaocen.'</p>';
	echo '<p>Średnia: '.round($srednia,3).'</p>';
}
?>
</body>
</html>