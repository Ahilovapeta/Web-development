<!DOCTYPE html>
<html>
    <head>
        <title>PHP - Primjer 33</title>
        <meta charset="utf-8">
    </head>
    <body>
        <?php
        $fn = "podaci/ADRESAR.TXT";
        $fcontents = file($fn);
        foreach($fcontents as $line_num => $line) {
            echo "<b>Line $line_num:</b> " . htmlspecialchars($line) . "<br>\n";
        }
        ?>
    </body>
</html>