<?php
// index.php

//PRIVREMENO
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Definiranje putanje do korijena i naslova stranice
$putanja_do_korijena = ".";
$naslov_stranice = "Početna stranica";

// Uključivanje zaglavlja
include 'predlosci/zaglavlje.php';
?>

<main>
    <h2>Dobrodošli na portal Glazbeno Emitiranje!</h2>
    <p>
        Ovo je mjesto gdje možete pratiti najave glazbenih emitiranja, slušati ih uživo (simulirano) i
        čak zatražiti svoje omiljene pjesme.
    </p>
    
    <section>
        <h3>Kako koristiti stranicu?</h3>
        <ul>
            <li><strong>Neregistrirani korisnici:</strong> Mogu pregledavati popis javnih emitiranja.</li>
            <li><strong>Registrirani korisnici:</strong> Mogu slati zahtjeve za pjesme koje žele čuti u određenom emitiranju.</li>
            <li><strong>Moderatori:</strong> Upravljaju popisom dostupnih pjesama, odobravaju ili odbijaju zahtjeve korisnika i kreiraju nova emitiranja.</li>
            <li><strong>Administratori:</strong> Upravljaju korisničkim računima, konfiguracijom sustava i imaju pregled nad svim aktivnostima.</li>
        </ul>
        <p>
            Za početak, <a href="<?php echo $putanja_do_korijena; ?>/obrasci/registracija.php">registrirajte se</a> ili
            <a href="<?php echo $putanja_do_korijena; ?>/obrasci/prijava.php">prijavite</a> ako već imate račun.
        </p>
    </section>

    <section>
        <h3>Popis javnih emitiranja</h3>
        <p>
            Ovdje će biti prikazana tablica s emitiranjima koja su javno dostupna svim posjetiteljima.
            Funkcionalnost će biti dodana uskoro. Posjetite stranicu <a href="popis_emitiranja.php">Popis emitiranja</a>.
        </p>
        <!-- Ovdje će doći PHP kod za dohvat i prikaz javnih emitiranja -->
    </section>
</main>

<?php
// Uključivanje podnožja
include 'predlosci/podnozje.php';
?>
