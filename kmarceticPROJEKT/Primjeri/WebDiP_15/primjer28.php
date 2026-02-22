<!DOCTYPE html>
<html>
    <head>
        <title>PHP - Primjer 28</title>
        <meta charset="utf-8">
    </head>
    <body>
        <?php
        foreach ($_SERVER as $k => $vr) {
            echo "$k=$vr<br>\n";
        }
        ?>

    </body>
</html>
