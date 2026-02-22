<!DOCTYPE html>
<html>
    <head>
        <title>PHP - Primjer 23_1</title>
        <meta charset="utf-8">
    </head>
    <body>
        <?php
        square();  // nema argument
        echo "<br>";
        square(3);

        function square($num = 7) {
            echo $num * $num;
        }
        ?>

    </body>
</html>