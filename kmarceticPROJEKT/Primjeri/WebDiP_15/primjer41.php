<!DOCTYPE html>
<html>
    <head>
        <title>PHP - Primjer 41</title>
        <meta charset="utf-8">
    </head>
    <body>
        <?php
        echo "Danas je " . date("d.m.Y") . "<br>";
        echo "Today is " . date("F d, Y") . "<br>";
        echo "Sada je " . date("H:i:s") . "<br>";
        echo "Now is " . date("g:i:s a") . "<br>";
        echo "Ovo je " . date("w.") . " dan u tjednu" . "<br>";
        echo "Ovo je " . date("z.") . " dan u godini" . "<br>";
        
        $sada = date('d.m.Y H:i:s');
        $vrijeme = strtotime($sada) + 60 * 60 * 24;
        echo date('F d, Y g:i:s a', $vrijeme);
        ?>
    </body>
</html>
