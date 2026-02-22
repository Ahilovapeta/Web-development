<!DOCTYPE html>
<html>
    <head>
        <title>PHP - Primjer 22</title>
        <meta charset="utf-8">
    </head>
    <body>
        <?php
        $arr['broj'] = "12345";
        $arr['prezime'] = "Kos";
        $arr['ime'] = "Pero";
        $arr['spol'] = "M";
        $arr['mbg'] = "1512976320089";
        foreach ($arr as $k => $vr) {
            echo "$k=$vr<br>\n";
        }
        ?>

    </body>
</html>