<!DOCTYPE html> 
<!DOCTYPE html>
<html>
    <head>
        <title>PHP - Primjer 42</title>
        <meta charset="utf-8">
    </head>
    <body>
        <?php
        require("bazaPodataka.php");
        $dbc = mysqli_connect($server, $korisnik, $lozinka, $baza);
        if (!$dbc) {
            echo "Problem kod povezivanja na bazu podataka!";
            exit;
        }
        
        mysqli_set_charset($dbc, $znakovi);

        $sql = "select prezime, ime, maticni_broj FROM POLAZNICI " .
                "order by prezime, ime";
        $rs = mysqli_query($dbc, $sql);
        if (!$rs) {
            echo "Problem kod upita na bazu podataka!";
            exit;
        }

        print "<table border=1><tr><td>Prezime</td><td>Ime</td><td>Maticni_broj</td></tr>\n";

        while (list($prezime, $ime, $maticni_broj) = mysqli_fetch_array($rs)) {
            print "<tr><td>$prezime</td><td>$ime</td><td>$maticni_broj</td></tr>\n";
        }
        print "</table>\n";

        mysqli_close($dbc);
        ?>
    </table>
</body>
</html>
