<?php
include_once('aplikacijskiOkvir.php');

dnevnik_zapis("Odjava korisnika");
$dbc->zatvoriDB();

Sesija::obrisiSesiju();
header("Location: index.php");
?>