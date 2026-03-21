<?php
// string do rozdzielenia
$dane = "Marcin,Wesel,Bielsko-Biała";
// wykorzystanie funkcji explode, wg przecinka
$dane_osobowe = explode(",", $dane);
// wyświetlenie otrzymanej tablicy
echo $dane_osobowe[0]."<br>";
echo $dane_osobowe[1]."<br>";
echo $dane_osobowe[2]."<br>";
?>
