<!DOCTYPE html>
<html>
    <head>
        <title>PHP - Primjer 36</title>
        <meta charset="utf-8">
    </head>
    <body>
        <table border="1">
            <tr><td>Adresa</td><td>Šalji poruku</td></tr>
            <?php
            $fn = "podaci/ADRESAR_EMAIL.TXT";
            $fcontents = file($fn);
            foreach($fcontents as $line_num => $line) {
                $value = htmlspecialchars(trim($line));
                print "<td>$value</td><td><a href=\"mailto:$value\">Šalji poruku za: $value</a></td></tr>\n";
            }
            ?>
        </table><br>
    </body>
</html>