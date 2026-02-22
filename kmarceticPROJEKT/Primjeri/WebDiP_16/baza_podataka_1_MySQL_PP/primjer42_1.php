<!DOCTYPE html>
<html>
    <head>
        <title>PHP - Primjer 42_1</title>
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
        
        $sql = "insert into POLAZNICI " .
                "(maticni_broj, prezime, ime, lozinka, email_adresa) " .
                "values ('44002/00-R', 'Kermek', 'Dragutin', '123456', 	'dkermek@foi.hr')";
        
        $rs = mysqli_query($dbc, $sql);
        if (!$rs) {
            echo "Problem kod upisa u bazu podataka!<br>";
            echo mysqli_error($dbc);
            exit;
        }

        mysqli_close($dbc);
        ?>
    </table>
</body>
</html>