<?php
// predlosci/zaglavlje.php

// Uključivanje potrebnih klasa
if (file_exists($putanja_do_korijena . '/klase/sesija.class.php')) {
    require_once($putanja_do_korijena . '/klase/sesija.class.php');
} else {
    // Fallback za dublje strukture
    require_once($putanja_do_korijena . '../klase/sesija.class.php');
}


// Pokretanje sesije
Sesija::pokreniSesiju();

// Definiranje uloga (1=neregistrirani, 2=registrirani, 3=moderator, 4=administrator)
define('NEREGISTRIRANI_KORISNIK', 1);
define('REGISTRIRANI_KORISNIK', 2);
define('MODERATOR', 3);
define('ADMINISTRATOR', 4);

// Dohvaćanje uloge trenutnog korisnika
$uloga = Sesija::dohvati(Sesija::ULOGA) ?? NEREGISTRIRANI_KORISNIK;
$korisnik_prijavljen = Sesija::postojiSesija();
$korisnicko_ime = Sesija::dohvati(Sesija::KORISNIK);

?>
<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="author" content="Kristijan Marcetic">
    <meta name="description" content="Projekt iz WebDiP-a, Glazbeno Emitiranje">
    <title><?php echo $naslov_stranice; ?> - Glazbeno Emitiranje</title>
    <!-- Povezivanje s glavnom CSS datotekom -->
    <link rel="stylesheet" href="<?php echo $putanja_do_korijena; ?>/css/kmarcetic.css">
    <!-- Povezivanje s jQuery bibliotekom -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <!-- Povezivanje s prilagođenom JS datotekom -->
    <script src="<?php echo $putanja_do_korijena; ?>/js/kmarcetic_jquery.js"></script>
</head>
<body>
    <?php
    // Prikaz bannera za prihvaćanje uvjeta korištenja neregistriranim korisnicima
    $prikazi_uvjete = false;
    if (!$korisnik_prijavljen) {
        $uvjeti_cookie = isset($_COOKIE['uvjeti_prihvaceni']) ? $_COOKIE['uvjeti_prihvaceni'] : null;
        if ($uvjeti_cookie !== '1') {
            $prikazi_uvjete = true;
        }
    }
    ?>
    <?php if ($prikazi_uvjete): ?>
        <div id="uvjeti-banner" style="position:fixed;bottom:0;left:0;width:100%;background:#222;color:#fff;padding:20px 10px;z-index:9999;text-align:center;">
            <span>Ova stranica koristi kolačiće za ispravno funkcioniranje. Korištenjem stranice prihvaćate <a href="dokumentacija.html" target="_blank" style="color:#ffd700;">uvjete korištenja</a>.</span>
            <button id="prihvati-uvjete" style="margin-left:20px;padding:8px 18px;background:#ffd700;color:#222;border:none;border-radius:4px;cursor:pointer;font-weight:bold;">Prihvaćam</button>
        </div>
        <script>
        document.addEventListener('DOMContentLoaded', function() {
            var btn = document.getElementById('prihvati-uvjete');
            if (btn) {
                btn.addEventListener('click', function() {
                    var d = new Date();
                    d.setFullYear(d.getFullYear() + 1);
                    document.cookie = "uvjeti_prihvaceni=1; path=/; expires=" + d.toUTCString() + "; SameSite=Lax";
                    var banner = document.getElementById('uvjeti-banner');
                    if (banner) banner.style.display = 'none';
                });
            }
        });
        </script>
    <?php endif; ?>
    <header>
        <h1>Glazbeno Emitiranje</h1>
        <p>Dobrodošli na stranicu za emitiranje glazbe!</p>
        <div class="status-korisnika">
            <?php 
                if ($korisnik_prijavljen) {
                    echo "Prijavljeni ste kao: <strong>" . htmlspecialchars($korisnicko_ime) . "</strong>";
                } else {
                    echo "Niste prijavljeni.";
                }
            ?>
        </div>
    </header>
    <nav>
        <ul>

            <li><a href="<?php echo $putanja_do_korijena; ?>/index.php">Početna</a></li>
            <li><a href="<?php echo $putanja_do_korijena; ?>/o_autoru.html">O autoru</a></li>
            <li><a href="<?php echo $putanja_do_korijena; ?>/popis_emitiranja.php">Popis emitiranja</a></li>
            <li><a href="<?php echo $putanja_do_korijena; ?>/pjesme.php">Pjesme</a></li>

            <?php if (!$korisnik_prijavljen): ?>
                <li><a href="<?php echo $putanja_do_korijena; ?>/obrasci/prijava.php">Prijava</a></li>
                <li><a href="<?php echo $putanja_do_korijena; ?>/obrasci/registracija.php">Registracija</a></li>
            <?php endif; ?>

            <?php if ($uloga == REGISTRIRANI_KORISNIK): ?>
                <li><a href="<?php echo $putanja_do_korijena; ?>/zahtjevi.php">Moji zahtjevi</a></li>
            <?php endif; ?>

            <?php if ($uloga == MODERATOR): ?>
                <li><a href="<?php echo $putanja_do_korijena; ?>/moderator/upravljanje_pjesmama.php">Upravljanje pjesmama</a></li>
                <li><a href="<?php echo $putanja_do_korijena; ?>/moderator/upravljanje_zahtjevima.php">Upravljanje zahtjevima</a></li>
                <li><a href="<?php echo $putanja_do_korijena; ?>/moderator/kreiranje_emitiranja.php">Kreiraj emitiranje</a></li>
            <?php endif; ?>

            <?php if ($uloga == ADMINISTRATOR): ?>
                 <li><a href="<?php echo $putanja_do_korijena; ?>/admin/upravljanje_korisnicima.php">Upravljanje korisnicima</a></li>
                 <li><a href="<?php echo $putanja_do_korijena; ?>/admin/dnevnik.php">Dnevnik rada</a></li>
                 <li><a href="<?php echo $putanja_do_korijena; ?>/admin/konfiguracija.php">Konfiguracija</a></li>
            <?php endif; ?>

            <?php if ($korisnik_prijavljen): ?>
                <li><a href="<?php echo $putanja_do_korijena; ?>/odjava.php">Odjava</a></li>
            <?php endif; ?>
        </ul>
    </nav>
