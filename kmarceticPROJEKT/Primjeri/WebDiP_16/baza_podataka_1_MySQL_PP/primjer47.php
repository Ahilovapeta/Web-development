<!DOCTYPE html>
<html>
    <head>
        <title>PHP - Primjer 47</title>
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

        $rs = mysqli_query($dbc, 'CREATE DATABASE WebDiP_proba');
        if (!$rs) {
            echo "Problem kod kreiranja baze podataka!";
            echo mysqli_error($dbc);
            exit;
        }

        mysqli_close($dbc);
        ?>
    </table>
</body>
</html>
