<!DOCTYPE html>
<html>
<head>
<title>kalendarz w PHP</title>
<meta charset="UTF-8"/>
</head>
<body>
<?php
$miesiace=array(1 =>'Styczeń', 'Luty', 'Marzec', 'Kwiecień', 'Maj', 'Czerwiec', 'Lipiec','Sierpień', 'Wrzesień', 'Październik','Listopad','Grudzień');
$dni=range(1,31);
$lata=range(2000,2015);

echo'<form action="kalendarz.php" method="post">';
echo '<select name="miesac">';

foreach($miesiace as $key=>$value){
echo "<option value=\"$key\">$value</option>\n";
}
echo '</select>';


echo'<select name="dzien">';
foreach($dni as $value) {
echo "<option value=\"$value\">$value</option>\n";
}
echo '</select>';

echo'<select name="rok">';
foreach($lata as $value){
echo "<option value=\"$value\">$value</option>\n";
}
echo '</select>';

?>
</body>
</html>
