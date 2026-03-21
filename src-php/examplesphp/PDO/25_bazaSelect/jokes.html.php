<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<title>połączenie z bazą</title>
	<link rel="stylesheet" href="">
</head>
<body>
<p>Wszystkie wpisy z bazy danych</p>
	<?php foreach($jokes as $joke):?>
		
			<blockquote cite="bla bla bla">
				<p>
					<?php echo htmlspecialchars($joke, ENT_QUOTES, 'UTF-8');?>
				</p>
			</blockquote>
		<?php endforeach;?>
</body>
</html>