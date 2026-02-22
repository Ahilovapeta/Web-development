<?php
// provjera_korisnika.php

// Skripta koju poziva AJAX za provjeru dostupnosti korisničkog imena

require_once 'klase/baza.class.php';

if (isset($_POST['korisnicko_ime'])) {
    $baza = new Baza();
    $korisnicko_ime = $baza->ocisti($_POST['korisnicko_ime']);
    
    $sql = "SELECT korisnik_id FROM korisnik WHERE korisnicko_ime = '$korisnicko_ime'";
    $rezultat = $baza->select($sql);
    
    if ($rezultat && count($rezultat) > 0) {
        echo "zauzeto";
    } else {
        echo "slobodno";
    }
}
?>
