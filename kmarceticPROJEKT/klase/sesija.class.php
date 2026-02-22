<?php
// klase/sesija.class.php

class Sesija {
    const KORISNIK = "korisnik";
    const ULOGA = "uloga";
    const KORISNIK_ID = "korisnik_id";

    /**
     * Pokreće sesiju ako već nije pokrenuta.
     */
    static function pokreniSesiju() {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
    }

    /**
     * Stvara sesiju za korisnika.
     * @param object|array $korisnik Objekt ili asocijativno polje s podacima o korisniku.
     */
    static function kreirajSesiju($korisnik) {
        self::pokreniSesiju();
        // Pretpostavljamo da su podaci iz baze dohvaćeni kao asocijativno polje
        $_SESSION[self::KORISNIK] = $korisnik['korisnicko_ime'];
        $_SESSION[self::ULOGA] = $korisnik['uloga_id'];
        $_SESSION[self::KORISNIK_ID] = $korisnik['korisnik_id'];
    }

    /**
     * Briše sesiju (odjava korisnika).
     */
    static function obrisiSesiju() {
        self::pokreniSesiju();
        session_unset();
        session_destroy();
    }

    /**
     * Provjerava postoji li sesija za korisnika.
     * @return bool True ako sesija postoji, inače false.
     */
    static function postojiSesija() {
        self::pokreniSesiju();
        return isset($_SESSION[self::KORISNIK]);
    }

    /**
     * Vraća vrijednost iz sesije za zadani ključ.
     * @param string $kljuc Ključ čija se vrijednost traži.
     * @return mixed|null Vrijednost iz sesije ili null ako ključ ne postoji.
     */
    static function dohvati($kljuc) {
        self::pokreniSesiju();
        if (isset($_SESSION[$kljuc])) {
            return $_SESSION[$kljuc];
        }
        return null;
    }
}
?>
