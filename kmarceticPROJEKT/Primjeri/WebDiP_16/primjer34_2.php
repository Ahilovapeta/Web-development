<!DOCTYPE html>
<html>
    <head>
        <title>PHP - Primjer 34_2</title>
        <meta charset="utf-8">
    </head>
    <body>
        <?php
        $fn = "podaci/ADRESAR.TXT";
        $fcontents = @file($fn) or pogreska("Problem kod otvaranja: $fn");
        foreach($fcontents as $line_num => $line) {
            echo "<b>Line $line_num:</b> " . htmlspecialchars($line) . "<br>\n";
        }

        function pogreska($poruka) {
            echo "$poruka \n";
            exit;
        }
        ?>
    </body>
