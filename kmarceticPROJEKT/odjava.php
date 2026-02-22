<?php
// odjava.php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once 'klase/sesija.class.php';
require_once 'klase/dnevnik.class.php';

Sesija::pokreniSesiju();

if (Sesija::postojiSesija()) {
    $korisnicko_ime = Sesija::dohvati(Sesija::KORISNIK);
    Dnevnik::zapisi(Dnevnik::ODJAVA, "Korisnik se odjavio: " . $korisnicko_ime);
    
    // Obriši sesiju
    Sesija::obrisiSesiju();
    
    // Obriši i "zapamti me" kolačić za svaki slučaj
    if (isset($_COOKIE['zapamti_me'])) {
        setcookie('zapamti_me', '', time() - 3600, "/");
    }
}

// Preusmjeri na početnu stranicu
header("Location: index.php");
exit();

?>
