

<?php

class wypisz
{
function __construct($parametr)
{
echo "Konstruktor wywołany z parametrem $parametr <br/>";
}
}
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8"/>
<title> konstruktor </title>
</head>
<body>
<?php
$a=new wypisz('Pierwszy');
$b=new wypisz('Drugi');
$c=new wypisz();


?>

</body>
</html>
