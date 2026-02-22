<!DOCTYPE html>
<html>
    <head>
        <title>PHP - Primjer 2_1</title>
        <meta charset="utf-8">
    </head>
    <body>
        <?php
        include_once 'postavke.php';

        function obradaPogresaka($errno, $errstr, $errfile, $errline, $errcontext) {
            echo "Desila se pogreška kod izvršavanja!<br>";
            echo "Datoteka: $errfile<br>";
            echo "Linija: $errline<br>";
            echo "Opis: $errstr<br>";
            echo "Kod: $errno<br>";
            exit;
        }

        if ($_SERVER["REQUEST_METHOD"] != "GET") {
            echo "Samo za GET metodu!";
            exit;
        }

        echo "Postavljena razina: " . error_reporting() . "<br>";

        set_error_handler('obradaPogresaka');

        echo $varijabla;
        echo 3 / 0;
        ?>

    </body>
</html>
