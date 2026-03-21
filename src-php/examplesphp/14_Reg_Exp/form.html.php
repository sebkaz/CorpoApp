<!doctype html>
<html>
<head>
<meta charset="UTF-8"/>
<title>Formularz darowizny</title>
</head>
<body>
<form action="" method="post">
<h1>Formularz darowizny</h1>
Podaj swoje imię, adres, wysokość darowizny i dane karty kredytowej. Nastepnie kliknij 'wyślij datek'.
<p>Imię: <input type="text" name="imiedar" size="15">
</p>
 <p>Adres: <textarea  name="adres" rows="4" cols="40" align="top"></textarea></p>
 <p>Wysokość darowizny:
<select name="kwota">
<?php
for($i=5;$i<101;$i=$i+5) {
	echo "<option value=\"".$i."\">".$i." PLN\n";}
?>
</select></p>
<p>Rodzaj karty kredytowej:<input type="radio" name="kk_rodzaj" value="Visa">Visa
<input type="radio" name="kk_rodzaj" value="Mastercard">Mastercard
<input type="radio" name="kk_rodzaj" value="Amierican Express">American Express</p>
<p>Numer karty kredytowej:
<input type="text" name="kk_numer" size="20" maxlength="20"></p>
<p>Data ważności karty: <input type="text" name="kk_data" size="4" maxlength="4"></p>
<input type="submit" value="wyślij datek"/>
</form>
</body>
</html>
