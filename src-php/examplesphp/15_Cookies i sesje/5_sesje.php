<?php 
session_start();
?>

<html>
	<head>
		<title>Test</title>
	</head>
	<body>
		<form method="GET" action="" >
			Wpisz kolejną liczbę: <input name="liczba"
			 type="text"/>
			 <input type="submit" value="Dodaj"/>
		</form>
		<?php
			if(isset($_GET['liczba'])){
				if(!isset($_SESSION['tablica'])){
					$_SESSION['tablica'] = array();
				}
				$_SESSION['tablica'][]=$_GET['liczba'];
			}
			if(isset($_SESSION['tablica'])){
				echo '<ol>'."\r\n";
				foreach($_SESSION['tablica'] as $liczba){
					echo '<li>'.$liczba.'</li>'."\n";
				}
				echo '</ol>'."\n";
			}
		?>
	</body>
</html>