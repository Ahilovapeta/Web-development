<!DOCTYPE html>
<html>
    <head>
        <title>PHP - Primjer 30</title>
        <meta charset="utf-8">
    </head>
    <body>
        <?php
        foreach ($_POST as $k => $vr) {
            echo "$k=$vr<br>\n";
        }
        ?>
    </body>
</html>