<!DOCTYPE html>
<html>
    <head>
        <title>PHP - Primjer 46</title>
        <meta charset="utf-8">
    </head>
    <body>
        <?php
        if (!isset($_POST["prezime"]) || $_POST["prezime"] == "") {
            $prezime = "%";
        } else {
            $prezime = $_POST["prezime"];
        }
        if (!isset($_POST["odDatuma"])) {
            echo "Nije upisan Od datuma!";
            exit();
        } else {
            $pd = date_create_from_format("d.m.Y", $_POST["odDatuma"]);
            $odDatuma = date_format($pd, "Y.m.d 00:00:00");
        }
        if (!isset($_POST["doDatuma"]) || empty($_POST["doDatuma"])) {
            $doDatuma = date("Y.m.d 23:55:55");
        } else {
            $pd = date_create_from_format("d.m.Y", $_POST["doDatuma"]);
            $doDatuma = date_format($pd, "Y.m.d 23:55:55");
        }

        require("bazaPodataka.php");
        $dbc = mysqli_connect($server, $korisnik, $lozinka, $baza);
        if (!$dbc) {
            echo "Problem kod povezivanja na bazu podataka!";
            exit;
        }
        
        mysqli_set_charset($dbc, $znakovi);

        $sql = "select prezime, ime, maticni_broj, datum_kreiranja FROM POLAZNICI " .
                "WHERE prezime like '" . $prezime . "' and " .
                "datum_kreiranja between '" . $odDatuma . "' and '" . $doDatuma . "' " .
                "order by prezime, ime";

        $rs = mysqli_query($dbc, $sql);
        if (!$rs) {
            echo "Problem kod upita na bazu podataka!";
            exit;
        }

        print "<table border=1><tr><td>Prezime</td><td>Ime</td><td>Maticni_broj</td><td>Kreiran</td></tr>\n";

        while (list($prezime, $ime, $maticni_broj, $datum_kreiranja) = mysqli_fetch_row($rs)) {
            $d = date("d.m.Y H:i:s", strtotime($datum_kreiranja));
            print "<tr><td>$prezime</td><td>$ime</td><td>$maticni_broj</td><td>$d</td></tr>\n";
        }
        print "</table>\n";

        mysqli_close($dbc);
        ?>
    </table>
</body>
</html>
