<?php
setcookie('nazwa','ciasteczko',time()+3600);
setcookie('id','245',time()+3600);
setcookie('email','jakismail@gmail.com',time()+3600); 
?>
<!DOCTYPE html>
<html lang="pl">
<head>
<meta charset="utf-8" />
<title>Cookie 1</title>
</head>
<body>
<?php
 echo 'Witaj '.$_COOKIE['id'].' wysłałem Ci 
 '.$_COOKIE['nazwa'].' a to Twój email '.$_COOKIE['email'] ;

?>
</body>
</html>
