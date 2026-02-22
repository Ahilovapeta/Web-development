<!DOCTYPE html>
<html>
    <head>
        <title>PHP - Primjer 2</title>
        <meta charset="utf-8">
    </head>
    <body>
        <?php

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
        if (!isset($_GET["vrsta"])) {
            $vrsta = 99;
        } else {
            $vrsta = $_GET["vrsta"];
        }

        switch ($vrsta) {
            case 0: $razina = E_ALL;
                break;
            case 1: $razina = E_ALL ^ E_NOTICE;
                break;
            case 2: $razina = E_ERROR | E_WARNING | E_PARSE | E_NOTICE;
                break;
            case 3: $razina = E_ERROR | E_WARNING | E_PARSE;
                break;
            case 4: $razina = E_ERROR | E_WARNING;
                break;
            case 5: $razina = E_ERROR;
                break;
            default: $razina = 0;
                break;
        }
        error_reporting($razina);

        echo "Postavljena razina: " . error_reporting() . "<br>";

        set_error_handler('obradaPogresaka');

        echo $varijabla;
        echo 3 / 0;
        ?>

    </body>
</html>
