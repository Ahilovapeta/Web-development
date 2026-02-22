<!DOCTYPE html>
<html>
    <head>
        <title>PHP - Primjer 1_2</title>
        <meta charset="utf-8">
    </head>
    <body>
        <h1>Postavljenje razine izvještavanja o pogreškama</h1>
        <?php
        if ($_SERVER["REQUEST_METHOD"] != "POST") {
            echo "Samo za POST metodu!";
            exit;
        }

        echo "Postojeca razina: " . error_reporting() . "<br>";

        $vrste = array("E_ALL", "E_ERROR", "E_WARNING", "E_PARSE", "E_NOTICE");
        $razina = 0;

        foreach ($vrste as $i => $v) {
            if (isset($_POST[$v])) {
                echo "i: " . $i . " v: " . $v . "<br>";
                switch ($i) {
                    case 0: $razina |= E_ALL;
                        break;
                    case 1: $razina |= E_ERROR;
                        break;
                    case 2: $razina |= E_WARNING;
                        break;
                    case 3: $razina |= E_PARSE;
                        break;
                    case 4: $razina |= E_NOTICE;
                        break;
                }
            }
        }

        error_reporting($razina);

        echo "Postavljena razina: " . error_reporting() . "<br>";

        echo $varijabla;
        echo 3 / 0;
        ?>

    </body>
</html>
