<!DOCTYPE html>
<html>
    <head>
        <title>PHP - Primjer 31</title>
        <meta charset="utf-8">
    </head>
    <body>
        <?php
        $ime = $_POST["ime"];
        $prezime = $_POST["prezime"];
        $fp = fopen("podaci/ADRESAR.TXT", "a+");
        fwrite($fp, $ime);
        fwrite($fp, " | ");
        fwrite($fp, $prezime);
        fwrite($fp, "\n");
        fclose($fp);
        ?>
    </body>
</html>