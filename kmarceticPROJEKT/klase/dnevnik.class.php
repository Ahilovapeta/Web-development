<?php

// klase/dnevnik.class.php

require_once 'baza.class.php';
require_once 'sesija.class.php';

class Dnevnik {

    // Tipovi radnje (ID-evi iz baze)
    const PRIJAVA = 1;
    const ODJAVA = 2;
    const RAD_S_BAZOM = 3;
    const OSTALO = 4;

    /**
     * Zapisuje događaj u dnevnik.
     *
     * @param int $tip_radnje_id ID tipa radnje (koristiti konstante klase).
     * @param string $radnja Opis radnje koja se dogodila.
     * @param string|null $upit SQL upit ako je rad s bazom.
     */
    public static function zapisi($tip_radnje_id, $radnja, $upit = '') {
    $baza = new Baza();

    // Dohvati ID korisnika iz sesije, ako postoji
    $korisnik_id = Sesija::dohvati(Sesija::KORISNIK_ID);
    $korisnik_id_sql = $korisnik_id ? $baza->ocisti($korisnik_id) : "NULL";

    $tip_radnje_id_sql = $baza->ocisti($tip_radnje_id);
    $radnja_sql = $baza->ocisti($radnja);
    // upit ne smije biti NULL, uvijek šalji string (može biti prazan)
    $upit_sql = "'" . $baza->ocisti((string)$upit) . "'";

    // Koristimo virtualno vrijeme
    $vrijeme = self::dohvatiVirtualnoVrijeme();
    $datum_vrijeme_sql = $vrijeme->format('Y-m-d H:i:s');

    $sql = "INSERT INTO dnevnik (fk_korisnik_korisnik_id, fk_tip_tip_id, radnja, upit, datum_vrijeme) VALUES " .
        "($korisnik_id_sql, $tip_radnje_id_sql, '$radnja_sql', $upit_sql, '$datum_vrijeme_sql')";

    $baza->upit($sql);
    // Greška se logira unutar Baza klase, ovdje ne moramo dodatno provjeravati
    }

    /**
     * Dohvaća virtualno vrijeme aplikacije.
     * Ako je postavljen pomak u kolačiću, dodaje ga na trenutno stvarno vrijeme.
     * @return DateTime Objekt s virtualnim vremenom.
     */
    public static function dohvatiVirtualnoVrijeme() {
        if (isset($_COOKIE['vrijeme_pomak'])) {
            $pomak = (int) $_COOKIE['vrijeme_pomak'];
            $vrijeme = new DateTime();
            $vrijeme->modify("$pomak hours");
            return $vrijeme;
        } else {
            return new DateTime(); // Vraća stvarno vrijeme ako pomak nije postavljen
        }
    }
}

?>
