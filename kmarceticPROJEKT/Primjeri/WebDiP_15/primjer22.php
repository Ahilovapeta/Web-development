<!DOCTYPE html>
<html>
    <head>
        <title>PHP - Primjer 22</title>
        <meta charset="utf-8">
    </head>
    <body>
        <?php
        $arr['jedan'] = "VaraŽdin";
        $arr['dva'] = "KriŽevci";
        $arr['tri'] = "Zabok";
        $arr['cetiri'] = "Sisak";
        $arr['pero'] = "pet";
        foreach ($arr as $k => $vr) {
            echo "$k=$vr<br>\n";
        }
        ?>

    </body>
</html>