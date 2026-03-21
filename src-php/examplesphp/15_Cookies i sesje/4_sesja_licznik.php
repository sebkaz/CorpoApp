<?php
  session_start();
  session_name("NowaSesja");
 if (isset($_SESSION["count"]) )
    $_SESSION["count"]++;
 else
    $_SESSION["count"]=1;
?>
<!DOCTYPE html>
<html lang="pl">
<head>
<meta charset="utf-8" />
<title>sesja licznik</title>
</head>
 <body>
    <h1>Obsługa sesji</h1>
    <p><?php echo "Licznik: ".$_SESSION['count']; ?> .</p>
    <p><?php echo "sesion_id: ".session_id();?></p>
    <p><?php echo "sesion_name: ".session_name();?></p>
 </body>
</html>


