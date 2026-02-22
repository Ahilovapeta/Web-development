<?php
// klase/baza.class.php

// Uključivanje konfiguracijske datoteke
require_once(__DIR__ . '/../privatno/baza_konfiguracija.php');

class Baza {
    private $veza;
    private $posljednjaGreska;

    // Konstruktor se spaja na bazu
    function __construct() {
        global $bp_konfiguracija;
        $this->veza = new mysqli(
            $bp_konfiguracija['server'],
            $bp_konfiguracija['korisnik'],
            $bp_konfiguracija['lozinka'],
            $bp_konfiguracija['baza']
        );

        if ($this->veza->connect_errno) {
            $this->posljednjaGreska = "Greška pri spajanju na bazu: " . $this->veza->connect_error;
            error_log($this->posljednjaGreska);
            // U produkciji, ovdje bi trebalo preusmjeriti na stranicu s greškom
        } else {
            $this->veza->set_charset("utf8");
        }
    }

    // Destruktor zatvara vezu
    function __destruct() {
        if ($this->veza) {
            $this->veza->close();
        }
    }

    /**
     * Izvršava SELECT upit i vraća rezultat.
     * @param string $sql SQL upit za izvršavanje.
     * @param bool $asocijativno Vraća asocijativno polje ako je true, inače objekt.
     * @return array|null Polje rezultata ili null ako nema rezultata ili je greška.
     */
    
public function select($sql, $asocijativno = true) {
    try {
        $rezultat = $this->veza->query($sql);
        if ($rezultat === false) {
            $this->posljednjaGreska = "Greška u SELECT upitu: " . $this->veza->error . " | Upit: " . $sql;
            
        }
        if ($rezultat->num_rows === 0) {
            return [];
        }
        if ($asocijativno) {
            return $rezultat->fetch_all(MYSQLI_ASSOC);
        } else {
            return $rezultat->fetch_all();
        }
    } catch (mysqli_sql_exception $e) {
      
    }
}
    
    /**
     * Izvršava INSERT, UPDATE, DELETE ili druge upite koji ne vraćaju skup rezultata.
     * @param string $sql SQL upit za izvršavanje.
     * @return bool|int True za uspjeh, false za neuspjeh. Za INSERT vraća ID novog retka.
     */
    public function upit($sql) {
        if ($this->veza->query($sql)) {
            // Ako je bio INSERT upit, vrati ID novog retka
            if ($this->veza->insert_id) {
                return $this->veza->insert_id;
            }
            return true;
        } else {
            $this->posljednjaGreska = "Greška u UPIT-u: " . $this->veza->error . " | Upit: " . $sql;
            error_log($this->posljednjaGreska);
            return false;
        }
    }

    /**
     * Vraća posljednju zabilježenu grešku.
     * @return string Posljednja greška.
     */
    public function getGreska() {
        return $this->posljednjaGreska;
    }

    /**
     * "Čisti" ulazne podatke kako bi se spriječio SQL injection.
     * @param string $vrijednost Vrijednost za čišćenje.
     * @return string Očišćena vrijednost.
     */
    public function ocisti($vrijednost) {
        return $this->veza->real_escape_string($vrijednost);
    }
}
?>
