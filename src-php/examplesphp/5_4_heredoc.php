<!doctype html>
<html>
<head>
<title>składnia Heredoc</title>
<meta charset="utf-8">
</head>
<body>
<?php 

$output=<<<ID1
Tutaj rozpoczyna sie tekst
i może być wpisany przez wiele długich lini
a kończy się dopiero gdy drugi raz pojawi się identyfikator
ID1;

echo $output;
?>
</body>
</html>
