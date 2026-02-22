<!DOCTYPE html>
<html>
    <head>
        <title>PHP - Primjer 29</title>
        <meta charset="utf-8">
    </head>
    <body>
        <?php
        foreach ($_GET as $k => $vr) {
            echo "$k=$vr<br>\n";
        }
        ?>

    </body>
</html>