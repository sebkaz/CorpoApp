<!doctype html>
<html>
<head>
<meta charset="utf-8"/>
</head>
<body>
<?php
#deklarujemy zmienną typu int
$zmienna_1=34;
//tutaj zmienną typu float
$zmienna_2=1.5;
// i jeszcze jakiś string
$tekst="to jest jakiś tekst";


echo "teraz wyświetlimy wszystkie zmienne ";
echo "<br />";
echo "zmienna1: ".$zmienna_1;
echo "<br />";
echo "zmienna 1 jest typu ";
echo (gettype($zmienna_1));
echo "<br />";
echo "zmienna2: ".$zmienna_2;
echo "<br />";
echo "zmienna 2 jest typu ";
echo (gettype($zmienna_2));
echo "<br />";
echo "zmienna3: ".$tekst;
echo "<br />";
echo "zmienna 3 jest typu ";
echo (gettype($tekst));
echo "<br />";
echo "Uwaga przy fukcji echo z apostrofem dostaniemy : ";
echo 'zmienna1: $zmienna_1';
?>
</body>
</html>
