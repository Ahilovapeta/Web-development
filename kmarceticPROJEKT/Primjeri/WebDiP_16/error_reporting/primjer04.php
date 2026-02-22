<!DOCTYPE html>
<html>
    <head>
        <title>PHP - Primjer 4</title>
        <meta charset="utf-8">
    </head>
    <body>
        <?php
        if ($_SERVER["REQUEST_METHOD"] != "GET") {
            echo "Samo za GET metodu!";
            exit;
        }
        if (!isset($_GET["a"])) {
            $a = 5;
        } else {
            $a = $_GET["a"];
        }
        if (!isset($_GET["b"])) {
            $b = 1;
        } else {
            $b = $_GET["b"];
        }


        if ($b == 0) {
            trigger_error("Djeljenje s nulom!", E_USER_WARNING);
            exit;
            /*
              E_USER_ERROR
              E_USER_WARNING
              E_USER_NOTICE
             */
        }

        echo "Rezultat: " . $a / $b;
        ?>

    </body>
</html>
