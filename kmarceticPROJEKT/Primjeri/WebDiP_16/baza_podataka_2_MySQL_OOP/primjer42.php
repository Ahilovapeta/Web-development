<!DOCTYPE html>
<html>
    <head>
        <title>PHP - Primjer 42</title>
        <meta charset="utf-8">
    </head>
    <body>
        <?php
        require("bazaPodataka.php");
        $mysqli = new mysqli($server, $korisnik, $lozinka, $baza);
        if ($mysqli->connect_errno) {
            echo "Problem kod povezivanja na bazu podataka! " . $mysqli->connect_error;
            exit;
        }

        $mysqli->set_charset($znakovi);

        $sql = "select prezime, ime, maticni_broj FROM POLAZNICI " .
                "order by prezime, ime";

        $rs = $mysqli->query($sql);
        if (!$rs) {
            echo "Problem kod upita na bazu podataka!";
            exit;
        }

        print "<table border=1><tr><td>Prezime</td><td>Ime</td><td>Maticni_broj</td></tr>\n";

        while (list($prezime, $ime, $maticni_broj) = $rs->fetch_array()) {
            print "<tr><td>$prezime</td><td>$ime</td><td>$maticni_broj</td></tr>\n";
        }
        print "</table>\n";

        $rs->close();
        $mysqli->close();
        ?>
    </table>
</body>
</html>
