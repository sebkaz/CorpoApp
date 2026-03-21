

<?php
if (isset($_COOKIE['ile']))
{
    $ile = $_COOKIE['ile'];
}
else
{    $ile = 0;
}
$ile++;
setcookie('ile', $ile);
?>
<!DOCTYPE html>
<html lang="pl">
<head>
<meta charset="utf-8" />
<title>Przykład</title>
</head>
<body>
<p>
<?php
echo $ile;
?>
</p>
</body>
</html>


