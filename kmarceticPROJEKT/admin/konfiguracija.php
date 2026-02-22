<?php

$putanja_do_korijena = "..";
$naslov_stranice = "Konfiguracija Sustava";

// Uključivanje potrebnih datoteka i provjera autorizacije
require_once '../klase/baza.class.php';
require_once '../klase/dnevnik.class.php';

include_once 'autorizacija.php'; // Osigurava da je samo admin (uloga_id = 4)

$baza = new Baza();
$poruka_uspjeha = "";

// Provjera je li forma poslana
if (isset($_POST['spremi_konfiguraciju'])) {
    // Validacija i čišćenje ulaza
    $trajanjeSesije = (int)$_POST['trajanjeSesije'];
    $trajanjeKolacica = (int)$_POST['trajanjeKolacica'];
    $trajanjeAktivacijskogKoda = (int)$_POST['trajanjeAktivacijskogKoda'];

    // SQL upit za ažuriranje
    $sql_update = "UPDATE konfiguracija SET 
        trajanjeSesije = $trajanjeSesije,
        trajanjeKolacica = $trajanjeKolacica,
        trajanjeAktivacijskogKoda = $trajanjeAktivacijskogKoda
        WHERE konfiguracija_id = 1";
    
    $baza->upit($sql_update);
    Dnevnik::zapisi(Dnevnik::RAD_S_BAZOM, "Administrator je ažurirao konfiguraciju sustava.", $sql_update);
    $poruka_uspjeha = "Konfiguracija je uspješno spremljena!";
}

// Dohvaćanje trenutne konfiguracije za prikaz u formi
$sql_konfiguracija = "SELECT * FROM konfiguracija WHERE konfiguracija_id = 1";
$konfiguracija = $baza->select($sql_konfiguracija)[0]; // Očekujemo samo jedan redak

// Uključivanje zaglavlja
include '../predlosci/zaglavlje.php';
?>

<main>
    <h2>Upravljanje Konfiguracijom Sustava</h2>

    <?php if (!empty($poruka_uspjeha)) echo "<p class='poruka-uspjeh'>$poruka_uspjeha</p>"; ?>

    <form id="forma-konfiguracija" method="POST" action="konfiguracija.php">
        <p>Ovdje možete promijeniti globalne postavke aplikacije.</p>

        <label for="trajanje_sesije">Trajanje sesije (u satima):</label>
        <input type="number" id="trajanje_sesije" name="trajanje_sesije" value="<?php echo $konfiguracija['trajanje_sesije']; ?>" required>
        
        <label for="trajanjeKolacica">Trajanje "Zapamti me" kolačića (u danima):</label>
        <input type="number" id="trajanjeKolacica" name="trajanjeKolacica" value="<?php echo $konfiguracija['trajanjeKolacica']; ?>" required>
        

        
        <label for="trajanjeAktivacijskogKoda">Trajanje aktivacijskog linka (u satima):</label>
        <input type="number" id="trajanjeAktivacijskogKoda" name="trajanjeAktivacijskogKoda" value="<?php echo $konfiguracija['trajanjeAktivacijskogKoda']; ?>" required>
        
        <button type="submit" name="spremi_konfiguraciju" class="gumb">Spremi Konfiguraciju</button>
    </form>
</main>

<?php
// Uključivanje podnožja
include '../predlosci/podnozje.php';
?>
