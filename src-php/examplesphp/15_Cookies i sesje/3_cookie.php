
<?php
// jeśli coś przyszło z formularza
if(isset($_POST['imie']))
{
    
    // ustawiamy ciacho
    setcookie('username', $_POST['imie'], time()+3600*3);
    // wymuszone przeładowanie strony
    header('Location: 3_cookie.php');
}
?>
<!DOCTYPE html>
<html lang="pl">
<head>
<meta charset="utf-8" />
<title>cookie imie</title>
</head>
<body>
<?php
// jeśli nie ma cookie, to wyświetlamy formularz
if (!isset($_COOKIE['username']))
    {
    	echo '<form action=" " method="post">
    	<p>Podaj imię: <input type="text" name="imie" />
    	<input type="submit" value="zatwierdź" /></p></form>';
     }
else
   {
    	echo '<p>Witaj, ', $_COOKIE['username'], '</p>';
    }
?>
</body>
</html>
