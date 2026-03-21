<!doctype html>
<html>
<head>
<meta charset="utf-8"/>
</head>
<body>
<?php
$x=1;
//najpierw wypisujemy potem zwiekszamy o jeden
echo $x++;
//a teraz odwrotnie, zwiekszamy i potem wypisujemy na ekran
echo ++$x;
echo $x;
$y=$x++;
echo $y;
$z=++$x;
echo $z;
echo ++$z;
?>
</body>
</html>
