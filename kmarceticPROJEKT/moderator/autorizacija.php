<?php
// moderator/autorizacija.php
// Ova skripta se uključuje na početak svake stranice u /moderator direktoriju

// Uključivanje sesije
require_once __DIR__ . '/../klase/sesija.class.php';

Sesija::pokreniSesiju();

// Dohvaćanje uloge
$uloga = Sesija::dohvati(Sesija::ULOGA);

// Provjera je li korisnik prijavljen i je li moderator (uloga_id = 2) ili administrator (uloga_id = 4)
if (!Sesija::postojiSesija() || ($uloga != 2 && $uloga != 4)) {
    $_SESSION['poruka_greske_pristupa'] = "Nemate ovlasti za pristup ovoj stranici.";
    header("Location: ../index.php");
    exit();
}

// Ako je sve u redu, skripta koja je uključila ovu datoteku nastavlja s izvođenjem.
?>
