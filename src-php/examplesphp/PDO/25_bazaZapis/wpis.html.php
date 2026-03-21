<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<title></title>
	<link rel="stylesheet" href="">
</head>
<body>
	<p><a href="?addwpis">Dodaj nowy wpis</a></p>
	<p>Wszystkie wpisy:</p>
	<?php foreach($jokes as $joke):?>
		
			<blockquote cite="bla bla bla">
				<p>
					<?php echo htmlspecialchars($joke, ENT_QUOTES, 'UTF-8');?>
				</p>
			</blockquote>
		<?php endforeach;?>
</body>
</html>