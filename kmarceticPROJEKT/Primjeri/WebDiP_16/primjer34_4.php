<!DOCTYPE html>
<html>
    <head>
        <title>PHP - Primjer 34_3</title>
        <meta charset="utf-8">
    </head>
    <body>
        <?php
        if (prva(0) && druga(1)) {
            echo "Tu sam 1 <br>";
        }

        if (prva(1) && druga(1)) {
            echo "Tu sam 2 <br>";
        }

        if (prva(0) and druga(1)) {
            echo "Tu sam 3 <br>";
        }

        if (prva(1) and druga(1)) {
            echo "Tu sam 4 <br>";
        }

        function prva($status) {
            echo "prva: $status <br>";
            return $status;
        }

        function druga($status) {
            echo "druga: $status <br>";
            return $status;
        }
        ?>
    </body>
