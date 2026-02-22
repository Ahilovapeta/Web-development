<!DOCTYPE html>
<!DOCTYPE html>
<html>
    <head>
        <title>PHP - Primjer 36_2</title>
        <meta charset="utf-8">
        <meta charset="utf-8">
    </head>
    <body>
        <table border="1">
            <tr><td>Korisničko ime</td></tr>
            <?php
            $fn = "korisnici.txt";
            $fcontents = file($fn);
            while (list ($line_num, $line) = each($fcontents)) {
                list($pime) = explode(":", $line);
                $pime = htmlspecialchars(trim($pime));
                print "<td>$pime</td></td></tr>\n";
            }
            ?>
        </table>
    </body>
</html>