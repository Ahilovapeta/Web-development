<!DOCTYPE html>
<html>
    <head>
        <title>PHP - Primjer 42_1</title>
        <meta charset="utf-8">
    </head>
    <body>
        <?php
        require("baza.class.php");
        $bp = new Baza();
        $sql = "select prezime, ime, maticni_broj FROM POLAZNICI " .
                "order by prezime, ime";
        
        $bp->spojiDB();
        $rs = $bp->selectDB($sql);

        if ($bp->pogreskaDB()) {
            echo "Problem kod upita na bazu podataka!";
            exit;
        }

        print "<table border=1><tr><td>Prezime</td><td>Ime</td><td>Maticni_broj</td></tr>\n";

        while (list($prezime, $ime, $maticni_broj) = $rs->fetch_array()) {
            print "<tr><td>$prezime</td><td>$ime</td><td>$maticni_broj</td></tr>\n";
        }
        print "</table>\n";

        $rs->close();
        $bp->zatvoriDB();
        ?>
    </table>
</body>
</html>
