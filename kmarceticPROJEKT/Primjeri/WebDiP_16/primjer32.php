<!DOCTYPE html>
<html>
    <head>
        <title>PHP - Primjer 32</title>
        <meta charset="utf-8">
    </head>
    <body>
        <?php
        $fn = "podaci/ADRESAR.TXT";
        $fp = fopen($fn, "r");
        $contents = fread($fp, filesize($fn));
        fclose($fp);
        echo $contents;
        ?>
    </body>
</html>