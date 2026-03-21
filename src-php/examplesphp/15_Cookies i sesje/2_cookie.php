<?php
if(!isset($_COOKIE['nazwa2'])){
setcookie('nazwa2','Sebastianie',time()+3600);
header('Location: 2_cookie.php'); }
?>
<!DOCTYPE html>
<html lang="pl">
<head>
<meta charset="utf-8" />
<title>cookie 2</title>
</head>
<body>
<?php
 echo 'Witaj '.$_COOKIE['nazwa2'];

?>
</body>
</html>
