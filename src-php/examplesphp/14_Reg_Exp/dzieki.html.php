<html>
<head>
<title>Darowizna</title>
</head>
<body>
<h1>Drogi(a) <?php echo $imie; ?> </h1>
Serdecznie dziękujemy za Twój datek w kwocie <?php echo $kwota; ?> PLN.<br \>
Potwierdzenie złożenia darowizny zostanie wysłane na Twój adres:<br /> <?php echo $adres;?><br />
Kwota datku zostanie potrącona z Twojej karty <?php echo $kk_rodzaj.' '; ?>
o numerze: <? echo $kk_numer; ?> z terminem ważności do:   <? echo $kk_data; ?>.<br />
</body>
</html>