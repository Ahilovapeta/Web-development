<?php
// pomak_vremena.php

$putanja_do_korijena = ".";
$naslov_stranice = "Postavljanje virtualnog vremena";

// Funkcija za dohvaćanje vremena s vanjskog poslužitelja
function dohvatiVrijemeSPosluzitelja() {
    // URL poslužitelja za vrijeme
    $url = "http://barka.foi.hr/WebDiP/pomak_vremena/pomak.php?format=json";
    
    // Inicijalizacija cURL sesije
    $ch = curl_init();
    // Postavljanje opcija za cURL
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 5); // Timeout za spajanje
    
    // Izvršavanje cURL zahtjeva
    $json_odgovor = curl_exec($ch);
    
    // Zatvaranje cURL sesije
    curl_close($ch);
    
    if ($json_odgovor) {
        $podaci = json_decode($json_odgovor, true);
        if (isset($podaci['WebDiP']['vrijeme']['pomak']['brojSati'])) {
            return (int)$podaci['WebDiP']['vrijeme']['pomak']['brojSati'];
        }
    }
    // Vrati 0 ako dohvaćanje ne uspije
    return 0;
}

// Provjera je li forma poslana
if (isset($_POST['postavi_vrijeme'])) {
    $pomak_sati = dohvatiVrijemeSPosluzitelja();
    
    // Postavljanje kolačića s pomakom
    // Kolačić vrijedi 1 dan
    setcookie("vrijeme_pomak", $pomak_sati, time() + (86400 * 1), "/"); 
    
    // Preusmjeri na početnu stranicu da se izbjegne ponovno slanje forme
    header("Location: index.php");
    exit();
}

// Uključi zaglavlje
include 'predlosci/zaglavlje.php';
?>

<main>
    <h2>Postavljanje Virtualnog Vremena</h2>
    <p>
        Ova stranica omogućuje postavljanje virtualnog vremena za cijelu aplikaciju.
        Vrijeme se preuzima s vanjskog poslužitelja i sprema u kolačić vašeg preglednika.
    </p>
    <form method="POST" action="pomak_vremena.php">
        <p>Kliknite gumb kako biste preuzeli i postavili trenutni vremenski pomak.</p>
        <button type="submit" name="postavi_vrijeme" class="gumb">Postavi Virtualno Vrijeme</button>
    </form>
    
    <?php
    // Prikaz trenutno postavljenog pomaka, ako postoji
    if (isset($_COOKIE['vrijeme_pomak'])) {
        echo "<p style='margin-top: 20px; font-weight: bold;'>Trenutni pomak je postavljen na: " . htmlspecialchars($_COOKIE['vrijeme_pomak']) . " sati.</p>";
    } else {
        echo "<p style='margin-top: 20px;'>Virtualno vrijeme trenutno nije postavljeno. Koristi se stvarno vrijeme poslužitelja.</p>";
    }
    ?>
</main>

<?php
// Uključi podnožje
include 'predlosci/podnozje.php';
?>
