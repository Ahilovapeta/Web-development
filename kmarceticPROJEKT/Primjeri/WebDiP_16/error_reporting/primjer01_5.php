<!DOCTYPE html>
<html>
    <head>
        <title>PHP - Primjer 1_5</title>
        <meta charset="utf-8">
    </head>
    <body>
        <h1>Korištenje postavljene razine izvještavanja o pogreškama</h1>
        <?php
        include_once 'postavke.php';

        echo "Postavljena razina: " . error_reporting() . "<br>";

        echo $varijabla;
        echo 3 / 0;
        ?>

    </body>
</html>
