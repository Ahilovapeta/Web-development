<?php
// admin/autorizacija.php
// Ova skripta se uključuje na početak svake stranice u /admin direktoriju

// Uključivanje sesije ako već nije
if (session_status() == PHP_SESSION_NONE) {
    // Putanja do sesije mora biti relativna u odnosu na skriptu koja uključuje ovu datoteku
    // Stoga je bolje da je sesija već pokrenuta u zaglavlju.
    // Ali za svaki slučaj, osigurajmo da su klase dostupne.
    require_once __DIR__ . '/../klase/sesija.class.php';
}

Sesija::pokreniSesiju();

// Provjera je li korisnik prijavljen i je li administrator (uloga_id = 4)
if (!Sesija::postojiSesija() || Sesija::dohvati(Sesija::ULOGA) != 4) {
    // Ako nije, preusmjeri ga na početnu stranicu s porukom o grešci (opcionalno)
    $_SESSION['poruka_greske_pristupa'] = "Nemate ovlasti za pristup ovoj stranici.";
    header("Location: ../index.php");
    exit();
}

// Ako je sve u redu, skripta koja je uključila ovu datoteku nastavlja s izvođenjem.
?>
