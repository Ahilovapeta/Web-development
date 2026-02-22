<!DOCTYPE html>
<html>
    <head>
        <title>PHP - Primjer 30</title>
        <meta charset="utf-8">
    </head>
    <body>
        <?php
        foreach ($_POST as $k => $vr) {
            if (is_array($vr)) {
                foreach ($vr as $i => $j) {
                    echo "$i=$j<br>\n";
                }
            }
            else
                echo "$k=$vr<br>\n";
        }
        ?>
    </body>
</html>