<!DOCTYPE html>
<html>
<head>
<title>tablica w PHP</title>
<meta charset="UTF-8"/>
</head>
<body>
<?php
$tablica = array(1, 2, 4, 11, -5); 
for ($i=0; $i<5; $i++) print "Element nr $i = $tablica[$i]<br>\n";
 
$inna = array('biały', 'czarny', 'zielony', 'niebieski', 'brązowy');
for ($i=0; $i<5; $i++) print "Element nr $i = $inna[$i]<br>\n";
?>
</body>
</html>
