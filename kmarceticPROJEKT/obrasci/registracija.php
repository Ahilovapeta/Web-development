<?php
// obrasci/registracija.php

//PRIVREMENO
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$putanja_do_korijena = "..";
$naslov_stranice = "Registracija";

// Uključivanje potrebnih datoteka
require_once '../klase/baza.class.php';
require_once '../klase/dnevnik.class.php';

$poruka_greske = "";
$poruka_uspjeha = "";

// Provjera je li forma poslana
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['registracija'])) {
    // Dohvaćanje podataka iz forme i čišćenje
    $baza = new Baza();
    $ime = isset($_POST['ime']) ? $baza->ocisti($_POST['ime']) : '';
    $prezime = isset($_POST['prezime']) ? $baza->ocisti($_POST['prezime']) : '';
    $korisnicko_ime = isset($_POST['korisnicko_ime']) ? $baza->ocisti($_POST['korisnicko_ime']) : '';
    $email = isset($_POST['email']) ? $baza->ocisti($_POST['email']) : '';
    $lozinka = isset($_POST['lozinka']) ? $_POST['lozinka'] : '';
    $ponovljena_lozinka = isset($_POST['ponovljena_lozinka']) ? $_POST['ponovljena_lozinka'] : '';

    // Validacija na strani poslužitelja
    if (empty($ime) || empty($prezime) || empty($korisnicko_ime) || empty($email) || empty($lozinka) || empty($ponovljena_lozinka)) {
        $poruka_greske = "Sva polja su obavezna!";
    } elseif ($lozinka !== $ponovljena_lozinka) {
        $poruka_greske = "Lozinke se ne podudaraju!";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $poruka_greske = "Email adresa nije ispravnog formata!";
    } else {
        // Provjera postoji li korisničko ime ili email
        $korisnicko_ime_sql = $korisnicko_ime;
        $email_sql = $email;
        $sql = "SELECT * FROM korisnik WHERE korisnicko_ime = '$korisnicko_ime_sql' OR email = '$email_sql'";
        $rezultat = $baza->select($sql);

        if ($rezultat && count($rezultat) > 0) {
            $poruka_greske = "Korisničko ime ili email već postoje u sustavu.";
        } else {
            // Kreiranje korisnika
            $lozinka_sha256 = hash('sha256', $lozinka);
            $aktivacijski_kod = md5(rand());
            $vrijeme_registracije = Dnevnik::dohvatiVirtualnoVrijeme()->format('Y-m-d H:i:s');
            // Uloga 3 = Registrirani korisnik
            $sql_insert = "INSERT INTO korisnik (uloga_id, ime, prezime, korisnicko_ime, email, lozinka, lozinka_sha256, status, aktivacijski_kod, vrijeme_registracije) VALUES " .
                          "(3, '$ime', '$prezime', '$korisnicko_ime', '$email', '{$baza->ocisti($lozinka)}', '$lozinka_sha256', 'neaktiviran', '$aktivacijski_kod', '$vrijeme_registracije')";
            $baza->upit($sql_insert);
            Dnevnik::zapisi(Dnevnik::OSTALO, "Pokušaj registracije za korisnika: $korisnicko_ime", $sql_insert);

            // Generiranje aktivacijskog linka
            // U stvarnoj aplikaciji, ovaj link bi se slao na email
            $aktivacijski_link = "http://" . $_SERVER['HTTP_HOST'] . dirname($_SERVER['PHP_SELF'], 2) . "/aktivacija.php?kod=" . $aktivacijski_kod;
            $poruka_uspjeha = "Registracija uspješna! Molimo aktivirajte svoj račun klikom na sljedeći link (za potrebe projekta, link je prikazan ovdje): <br><a href='$aktivacijski_link'>$aktivacijski_link</a>";
        }
    }
}

include '../predlosci/zaglavlje.php';
?>

<main>
    <h2>Registracija novog korisnika</h2>
    
    <?php
    if (!empty($poruka_greske)) {
        echo "<p class='poruka-greska'>$poruka_greske</p>";
    }
    if (!empty($poruka_uspjeha)) {
        echo "<p class='poruka-uspjeh'>$poruka_uspjeha</p>";
    }
    ?>

    <!-- Sakrij formu ako je registracija uspjela -->
    <?php if (empty($poruka_uspjeha)): ?>
    <form id="forma-registracija" method="POST" action="registracija.php" novalidate>
        <label for="ime">Ime:</label>
        <input type="text" id="ime" name="ime" required>
        
        <label for="prezime">Prezime:</label>
        <input type="text" id="prezime" name="prezime" required>
        
        <label for="korisnicko_ime">Korisničko ime:</label>
        <input type="text" id="korisnicko_ime" name="korisnicko_ime" required>
        <div id="status-korisnickog-imena"></div>
        
        <label for="email">Email:</label>
        <input type="email" id="email" name="email" required>
        
        <label for="lozinka">Lozinka:</label>
        <input type="password" id="lozinka" name="lozinka" required>
        
        <label for="ponovljena_lozinka">Ponovite lozinku:</label>
        <input type="password" id="ponovljena_lozinka" name="ponovljena_lozinka" required>
        
        <button type="submit" name="registracija" class="gumb">Registriraj se</button>
    </form>
    <?php endif; ?>
</main>

<?php
include '../predlosci/podnozje.php';
?>
