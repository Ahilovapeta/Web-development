<!DOCTYPE html>
<html>
    <head>
        <title>PHP - Primjer 18</title>
        <meta charset="utf-8">
    </head>
    <body>
        <?php
        $i = 1;
        switch ($i) {
            case 0: print "i = 0";
                break;
            case 1: print "i = 1";
                break;
            case 2: print "i = 2";
                break;
            default:
                print "nepoznata vrijednost";
                break;
        }
        ?>

    </body>
</html>
