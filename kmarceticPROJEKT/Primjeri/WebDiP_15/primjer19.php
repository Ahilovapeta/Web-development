<!DOCTYPE html>
<html>
    <head>
        <title>PHP - Primjer 19</title>
        <meta charset="utf-8">
    </head>
    <body>
        <?php
        $a = 0;
        $b = 10;
        $c = 0;
        while ($a < $b) {
            print "$a <br>";
            $a++;
            $c = $c + $a;
        }
        print "ukupno: $c<br>";
// print "Izlaz iz 1. petlje!<br>";
        do {
            print "$a <br>";
            $a--;
        } while ($a > 0);
        ?>
    </body>
</html>
