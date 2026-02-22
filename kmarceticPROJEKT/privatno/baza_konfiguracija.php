<?php
// privatno/baza_konfiguracija.php

// Varijable za spajanje na bazu podataka
// OBAVEZNO: Unesite svoje podatke za pristup bazi.
$server = "localhost";      // Poslužitelj baze podataka (obično localhost)
$korisnik = "root";         // Korisničko ime za bazu
$lozinka = "root1234";              // Lozinka za bazu (u XAMPP-u često prazna)
$baza = "WebDiP2023x007";  // Naziv vaše baze podataka

// Niz koji sadrži konfiguraciju
$bp_konfiguracija = [
    'server' => $server,
    'korisnik' => $korisnik,
    'lozinka' => $lozinka,
    'baza' => $baza
];

?>
