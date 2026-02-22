<!DOCTYPE html>
<html>
    <head>
        <title>PHP - Primjer 23</title>
        <meta charset="utf-8">
    </head>
    <body>
        <?php
        kvadrat(4);
        kvadrat(40);
        kvadrat(14);
        kvadrat(24);
        kvadrat(41);

        function kvadrat($num) {
            echo "$num^2 = " . $num * $num . "<br>";
        }
        ?>

    </body>
</html>