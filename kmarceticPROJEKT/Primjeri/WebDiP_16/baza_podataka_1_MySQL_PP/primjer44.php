<!DOCTYPE html>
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
        "values ('" . $_POST["kime"] . "', '" . $_POST["prezime"] . "', " .
        "'" . $_POST["ime"] . "', '" . $_POST["lozinka"] . "', " .
        "'" . $_POST["email"] . "')";

$rs = mysqli_query($dbc, $sql);
if (!$rs) {
    echo "Problem kod upisa u bazu podataka!<br>";
    echo mysqli_error($dbc);
    exit;
}

mysqli_close($dbc);
header("Location: primjer42.php");
exit;
?>
