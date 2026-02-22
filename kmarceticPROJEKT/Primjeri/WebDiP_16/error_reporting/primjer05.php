<!DOCTYPE html>
<html>
    <head>
        <title>PHP - Primjer 5</title>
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
            error_log("WebDiP: Djeljenje s nulom!");
            error_log(__FILE__ . " " . __LINE__ . " Djeljenje s nulom! " . date("d.m.Y H:i:s") . "\n", 3, "dnevnik_pogresaka.txt");

            error_log(" Djeljenje s nulom! " . date("d.m.Y H:i:s") . "\n", 1, "pero@localhost", "Subject: Pero s WebDiP-a");

            exit;
        }
        echo "Rezultat: " . $a / $b;
        ?>

    </body>
</html>
