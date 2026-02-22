<?php
// Prisilni HTTPS redirect prema FOI/Primjeri
if (!isset($_SERVER["HTTPS"]) || strtolower($_SERVER["HTTPS"]) != "on") {
    $adresa = 'https://' . $_SERVER["SERVER_NAME"] . $_SERVER["REQUEST_URI"];
    header("Location: $adresa");
    exit();
}
// obrasci/prijava.php


$putanja_do_korijena = "..";
$naslov_stranice = "Prijava";

// Uključivanje potrebnih datoteka
require_once '../klase/baza.class.php';
require_once '../klase/sesija.class.php';
require_once '../klase/dnevnik.class.php';

$poruka_greske = "";

// Provjera postoji li "zapamti me" kolačić
if (isset($_COOKIE['zapamti_me'])) {
    $baza = new Baza();
    $korisnicko_ime_kolacic = $baza->ocisti($_COOKIE['zapamti_me']);
} else {
    $korisnicko_ime_kolacic = "";
}

// Ako je korisnik već prijavljen, preusmjeri ga na početnu stranicu
if (Sesija::postojiSesija()) {
    header("Location: ../index.php");
    exit();
}

// Provjera je li forma poslana
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['prijava'])) {
    $baza = new Baza();

    // Dohvati konfiguraciju
// Dohvati maksimalan broj neuspješnih prijava
    $sql_konf = "SELECT vrijednost FROM konfiguracija WHERE naziv = 'brojNeuspjesnihPrijava'";
    $rez_konf = $baza->select($sql_konf);
    $max_neuspjesnih = isset($rez_konf[0]['vrijednost']) ? (int) $rez_konf[0]['vrijednost'] : 3; // default 3
// Dohvati trajanje kolačića
    $sql_konf = "SELECT vrijednost FROM konfiguracija WHERE naziv = 'trajanjeKolacica'";
    $rez_konf = $baza->select($sql_konf);
    $trajanje_kolacica_dani = isset($rez_konf[0]['vrijednost']) ? (int) $rez_konf[0]['vrijednost'] : 7; // default 7

    $korisnicko_ime = isset($_POST['korisnicko_ime']) ? $baza->ocisti($_POST['korisnicko_ime']) : '';
    $lozinka = isset($_POST['lozinka']) ? $_POST['lozinka'] : '';

    if (empty($korisnicko_ime) || empty($lozinka)) {
        $poruka_greske = "Korisničko ime i lozinka su obavezni.";
    } else {
        // Pronađi korisnika
        $sql = "SELECT * FROM korisnik WHERE korisnicko_ime = '$korisnicko_ime'";
        
        $rezultat = $baza->select($sql);

        if ($rezultat && count($rezultat) > 0) {
            $korisnik = $rezultat[0];
            $lozinka_sha256 = hash('sha256', $lozinka);

            // Provjera statusa
            if ($korisnik['status'] === 'blokiran') {
                $poruka_greske = "Vaš korisnički račun je blokiran.";
                Dnevnik::zapisi(Dnevnik::PRIJAVA, "Neuspješna prijava (blokiran): $korisnicko_ime");
            } elseif ($korisnik['status'] === 'neaktiviran') {
                $poruka_greske = "Vaš korisnički račun nije aktiviran. Molimo provjerite email.";
                Dnevnik::zapisi(Dnevnik::PRIJAVA, "Neuspješna prijava (neaktiviran): $korisnicko_ime");
            } elseif ($korisnik['lozinka_sha256'] === $lozinka_sha256) {
                // Uspješna prijava
                // Resetiraj broj neuspješnih prijava
                $sql_update = "UPDATE korisnik SET brojNeuspjesnihPrijava = 0 WHERE korisnik_id = {$korisnik['korisnik_id']}";
                $baza->upit($sql_update);

                // Kreiraj sesiju
                Sesija::kreirajSesiju($korisnik);
                Dnevnik::zapisi(Dnevnik::PRIJAVA, "Uspješna prijava za korisnika: $korisnicko_ime");

                // Postavi "zapamti me" kolačić ako je označeno
                if (isset($_POST['zapamti_me'])) {
                    $trajanjeKolacica_sekunde = time() + ($trajanjeKolacica_dani * 24 * 60 * 60);
                    setcookie('zapamti_me', $korisnicko_ime, $trajanjeKolacica_sekunde, "/");
                } else {
                    // Obriši kolačić ako nije označeno
                    setcookie('zapamti_me', '', time() - 3600, "/");
                }

                header("Location: ../index.php");
                exit();
            } else {
                // Neuspješna prijava - kriva lozinka
                $broj_neuspjesnih = $korisnik['brojNeuspjesnihPrijava'] + 1;
                $sql_update = "UPDATE korisnik SET brojNeuspjesnihPrijava = $broj_neuspjesnih WHERE korisnik_id = {$korisnik['korisnik_id']}";
                $baza->upit($sql_update);

                if ($broj_neuspjesnih >= $max_neuspjesnih) {
                    $sql_blokiraj = "UPDATE korisnik SET status = 'blokiran' WHERE korisnik_id = {$korisnik['korisnik_id']}";
                    $baza->upit($sql_blokiraj);
                    $poruka_greske = "Unijeli ste krivu lozinku previše puta. Vaš račun je blokiran.";
                    Dnevnik::zapisi(Dnevnik::PRIJAVA, "Korisnik blokiran zbog neuspješnih prijava: $korisnicko_ime", $sql_blokiraj);
                } else {
                    $preostalo_pokusaja = $max_neuspjesnih - $broj_neuspjesnih;
                    $poruka_greske = "Neispravna lozinka. Preostalo pokušaja: $preostalo_pokusaja.";
                    Dnevnik::zapisi(Dnevnik::PRIJAVA, "Neuspješna prijava (kriva lozinka): $korisnicko_ime");
                }
            }
        } else {
            $poruka_greske = "Korisnik s tim korisničkim imenom ne postoji.";
            Dnevnik::zapisi(Dnevnik::PRIJAVA, "Neuspješna prijava (nepostojeći korisnik): $korisnicko_ime");
        }
    }
}

include '../predlosci/zaglavlje.php';
?>

<main>
    <h2>Prijava u sustav</h2>

<?php
if (!empty($poruka_greske)) {
    echo "<p class='poruka-greska'>$poruka_greske</p>";
}
?>

    <form id="forma-prijava" method="POST" action="prijava.php">
        <label for="korisnicko_ime">Korisničko ime:</label>
        <input type="text" id="korisnicko_ime" name="korisnicko_ime" value="<?php echo htmlspecialchars($korisnicko_ime_kolacic); ?>" required>

        <label for="lozinka">Lozinka:</label>
        <input type="password" id="lozinka" name="lozinka" required>

        <div>
            <input type="checkbox" id="zapamti_me" name="zapamti_me">
            <label for="zapamti_me">Zapamti me</label>
        </div>

        <button type="submit" name="prijava" class="gumb">Prijavi se</button>
    </form>
    <p style="margin-top: 15px;"><a href="#">Zaboravili ste lozinku?</a> (Funkcionalnost nije implementirana)</p>
</main>

<?php
include '../predlosci/podnozje.php';
?>
