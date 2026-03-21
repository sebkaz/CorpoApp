<!DOCTYPE html>
<html>
<head>
<title>Pętle w PHP</title>
<meta charset="UTF-8"/>
</head>
<body>
<h2>Efekt działania pętli for</h2>
<?php
for ($i=0; $i<10; $i = $i+1)
  {
  print "$i-";
  }
$i=0;
?>
 
<h2>Efekt działania pętli while</h2>
<?php
while ($i<10)
  {
  print "$i-";
  $i = $i + 1;
  }
?>
 
<h2>Efekt działania pętli do .. while</h2>
<?php
$i = 0;
do
  {
  print "$i-";
  $i = $i + 1;
  } while ($i < 10);
?>
</body>
</html>
