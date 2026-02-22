<!DOCTYPE html>
<html>
    <head>
        <title>PHP - Primjer 26</title>
        <meta charset="utf-8">
    </head>
    <body>
        <?php
        $pero = "1";
        foreach ($GLOBALS as $k => $vr) {
            echo $k . "<br>";
        }
        unset($pero);
        $mato = "2";
        echo "<br>";
        foreach ($GLOBALS as $k => $vr) {
            echo $k . "<br>";
        }
        ?>
    </body>
</html>