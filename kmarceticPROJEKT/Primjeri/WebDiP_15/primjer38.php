<!DOCTYPE html>
<html>
    <head>
        <title>PHP - Primjer 38</title>
        <meta charset="utf-8">
    </head>
    <body>
        <?php
        $naziv = "WebDiP";
        $id = $_COOKIE[$naziv];
        print "<b>Cookie:</b> $naziv=$id\n";
        ?>
    </body>
</html>