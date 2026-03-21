<!DOCTYPE html>
<html>
<head>
<title>Operator warunkowy w PHP</title>
<meta charset="UTF-8"/>
</head>
<body>
<h2>Efekt działania if bez if </h2>
﻿<?php
$a = 34; // przypisujemy wartość zmiennej $a
$odpowiedz = ($a>5) ? 'Większa od 5' : 'Mniejsza, bądź równa 5';
echo $odpowiedz;
?>
</body>
</html>
