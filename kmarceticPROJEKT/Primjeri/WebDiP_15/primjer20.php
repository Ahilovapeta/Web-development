<!DOCTYPE html>
<html>
    <head>
        <title>PHP - Primjer 20</title>
        <meta charset="utf-8">
    </head>
    <body>
        <?php
        for ($i = 0; $i < 10; $i++) {
            print "$i <br>";
            if ($i == 7)
                break;
            if ($i > 3)
                continue;
            print "$i <br>";
        }
        ?>

    </body>
</html>
