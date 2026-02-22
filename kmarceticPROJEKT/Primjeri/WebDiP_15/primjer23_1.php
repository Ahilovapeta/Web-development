<!DOCTYPE html>
<html>
    <head>
        <title>PHP - Primjer 23_1</title>
        <meta charset="utf-8">
    </head>
    <body>
        <?php
        square();  // nema argument

        function square($num) {
            echo $num * $num;
        }
        ?>

    </body>
</html>