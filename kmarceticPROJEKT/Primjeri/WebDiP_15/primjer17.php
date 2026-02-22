<!DOCTYPE html>
<html>
    <head>
        <title>PHP - Primjer 17</title>
        <meta charset="utf-8">
    </head>
    <body>
        <?php
        $a = 6;
        $b = 5;
        $c = 4;

        print '$a=' . $a . ', $b=' . $b . "<br>";
        if ($a > $b) {
            print "a > b";
        } elseif ($a === $b) {
            print "a === b";
        } elseif ($a == $b) {
            print "a == b";
        } else {
            print "a < b";
        }

        print "<br>";

        if ($a > $b && $b > $c) {
            print "a > b > c";
        } else {
            print "a ?	b ? c";
        }
        ?>
    </body>
</html>