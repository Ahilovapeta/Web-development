<?php
// aktivacija.php

$putanja_do_korijena = ".";
$naslov_stranice = "Aktivacija računa";

require_once 'klase/baza.class.php';
require_once 'klase/dnevnik.class.php';

$poruka = "";

if (isset($_GET['kod'])) {
    $aktivacijski_kod = $_GET['kod'];
    
    $baza = new Baza();
    $kod_sql = $baza->ocisti($aktivacijski_kod);
    
    // Prvo dohvati konfiguraciju za trajanje linka
    $sql_konf = "SELECT trajanje_aktivacijskog_linka FROM konfiguracija WHERE konfiguracija_id = 1";
    $rez_konf = $baza->select($sql_konf);
    $sati_trajanja = $rez_konf[0]['trajanje_aktivacijskog_linka'];

    // Pronađi korisnika s danim kodom
    $sql = "SELECT korisnik_id, vrijeme_registracije, status FROM korisnik WHERE aktivacijski_kod = '$kod_sql'";
    $rezultat = $baza->select($sql);
    
    if ($rezultat && count($rezultat) > 0) {
        $korisnik = $rezultat[0];
        
        if ($korisnik['status'] === 'aktivan') {
            $poruka = "Vaš račun je već aktiviran.";
        } else {
            $vrijeme_registracije = new DateTime($korisnik['vrijeme_registracije']);
            $vrijeme_isteka = $vrijeme_registracije->modify("+$sati_trajanja hours");
            $sada = Dnevnik::dohvatiVirtualnoVrijeme();

            if ($sada > $vrijeme_isteka) {
                $poruka = "Aktivacijski link je istekao.";
                Dnevnik::zapisi(Dnevnik::OSTALO, "Neuspješna aktivacija (istekao link) za kod: $kod_sql");
            } else {
                // Aktiviraj korisnika
                $sql_update = "UPDATE korisnik SET status = 'aktivan', aktivacijski_kod = NULL WHERE korisnik_id = {$korisnik['korisnik_id']}";
                $baza->upit($sql_update);
                
                $poruka = "Vaš račun je uspješno aktiviran! Sada se možete <a href='obrasci/prijava.php'>prijaviti</a>.";
                Dnevnik::zapisi(Dnevnik::OSTALO, "Uspješna aktivacija za korisnika ID: {$korisnik['korisnik_id']}", $sql_update);
            }
        }
    } else {
        $poruka = "Aktivacijski kod nije ispravan.";
        Dnevnik::zapisi(Dnevnik::OSTALO, "Neuspješna aktivacija (krivi kod): $kod_sql");
    }
} else {
    $poruka = "Nije priložen aktivacijski kod.";
}

include 'predlosci/zaglavlje.php';
?>

<main>
    <h2>Status Aktivacije</h2>
    <p class="<?php echo (strpos($poruka, 'uspješno') !== false) ? 'poruka-uspjeh' : 'poruka-greska'; ?>">
        <?php echo $poruka; ?>
    </p>
</main>

<?php
include 'predlosci/podnozje.php';
?>
