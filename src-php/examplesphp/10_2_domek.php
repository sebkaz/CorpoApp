

<!DOCTYPE html>
<html>
        <head>
                <title>Zadanie 1 - losowanie</title>
                <!-- CSS
                <link rel="stylesheet" type="text/css" media="screen" href="pcss/linki.css"/> -->
                <meta charset="utf-8" />
        </head>

        <body>

                 <form action="13_zdomek.php" method="post">
                Podaj liczbę n:
                <br><input type="text" name="en" size=5/>
                <br><input type="submit" value="OK"><br>
                </form>
                <br><br><br>
                <?php

                        $ile = $_POST[en];

                        for( $s = 0; $s < $ile-1; $s++)
                        echo "<font color=white>*</font>";

                        echo "*<br>";

                        for( $i = 1; $i < $ile; $i++)
                        {
                                for( $j = 0; $j < $ile-$i-1; $j++)
                                         echo  "<font color=white>*</font>";
                                echo "*";



                                for( $k = 0; $k < $i*2 -1; $k++)
                                echo "<font color=white>*</font>";

                                echo "*<br>";

                                if($i==$ile-1)
                                for($w = 0; $w < $ile -1; $w++)
                                        {
                                        echo "*";

                                        for( $d = 0; $d < $i*2 -1; $d++) echo "<font color=white>*</font>";

                                   echo "*<br>";
                                }


                        }
                        for($z = 0; $z < $ile *2 -1; $z++) echo "*";

                ?>

        </body>

</html>

