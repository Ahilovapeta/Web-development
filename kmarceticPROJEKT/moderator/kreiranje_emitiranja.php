<?php


// -------------------------------------------------------------------------
// Provjera sesije i ovlasti (moderator ili administrator)
// -------------------------------------------------------------------------
session_start(); // Pokretanje sesije
// Uključivanje potrebnih klasa
require_once '../klase/sesija.class.php';
require_once '../klase/baza.class.php';
require_once '../klase/dnevnik.class.php';

// Provjera je li korisnik prijavljen i ima li odgovarajuću ulogu (3=moderator, 4=admin)
if (!isset($_SESSION['uloga']) || ($_SESSION['uloga'] != 3 && $_SESSION['uloga'] != 4)) {
    // Ako nema ovlasti, preusmjeri na početnu stranicu
    header('Location: ../index.php');
    exit();
}

$putanja_do_korijena = "..";
$naslov_stranice = "Kreiranje Emitiranja";
include_once 'autorizacija.php'; // Osigurava da je samo moderator (uloga_id = 3) ili admin (uloga_id = 4)

$baza = new Baza();
$poruka = "";
$moderator_id = Sesija::dohvati(Sesija::KORISNIK_ID);

// --- OBRADA POST ZAHTJEVA ---
if (isset($_POST['kreiraj_emitiranje'])) {
    $naziv = $baza->ocisti($_POST['naziv']);
    $opis = $baza->ocisti($_POST['opis']);
    $datum_pocetka = $baza->ocisti($_POST['datum_pocetka']);
    $vrijeme_pocetka = $baza->ocisti($_POST['vrijeme_pocetka']);
    // Pretpostavljamo trajanje 2 sata za završetak (ili korisnik može unijeti)
    $datum_zavrsetka = date('Y-m-d H:i:s', strtotime($datum_pocetka . ' ' . $vrijeme_pocetka) + 2*60*60);
    $datum_pocetka_full = $datum_pocetka . ' ' . $vrijeme_pocetka;

    if (!empty($naziv) && !empty($datum_pocetka) && !empty($vrijeme_pocetka)) {
        $sql_insert = "INSERT INTO terminEmitiranja (fk_korisnik_id, nazivTermina, datum_pocetka, datum_zavrsetka) 
                       VALUES ($moderator_id, '$naziv', '$datum_pocetka_full', '$datum_zavrsetka')";
        $novo_termin_id = $baza->upit($sql_insert);

        if ($novo_termin_id) {
            Dnevnik::zapisi(Dnevnik::RAD_S_BAZOM, "Moderator je kreirao novi termin emitiranja: $naziv", $sql_insert);
            // Dodavanje odabranih pjesama u emitiranjePjesme
            if (!empty($_POST['pjesme'])) {
                $redoslijed = 1;
                foreach ($_POST['pjesme'] as $pjesma_id) {
                    $pjesma_id_sql = (int)$pjesma_id;
                    $sql_popis = "INSERT INTO emitiranjePjesme (fk_terminEmitiranja_terminEmitiranja_id, fk_pjesma_pjesma_id, redoslijed, vrijeme_emitiranja, napomena) 
                                  VALUES ($novo_termin_id, $pjesma_id_sql, $redoslijed, '$datum_pocetka_full', '')";
                    $baza->upit($sql_popis);
                    $redoslijed++;
                }
            }
            $poruka = "Novi termin emitiranja je uspješno kreiran s popisom pjesama!";
        } else {
            $poruka = "Došlo je do greške pri kreiranju termina emitiranja.";
        }
    } else {
        $poruka = "Naziv, datum i vrijeme početka su obavezni.";
    }
}

// Dohvaćanje svih pjesama za odabir
$sve_pjesme = $baza->select("SELECT pjesma_id, naziv, izvodac FROM pjesma ORDER BY izvodac, naziv");

include '../predlosci/zaglavlje.php';
?>

<main>
    <h2>Kreiranje Novog Emitiranja</h2>
    <p>Ispunite obrazac kako biste kreirali novo emitiranje i dodijelili mu popis pjesama.</p>

    <?php if (!empty($poruka)) echo "<p class='poruka-uspjeh'>$poruka</p>"; ?>

    <form id="forma-emitiranje" method="POST" action="kreiranje_emitiranja.php">
        <label for="naziv">Naziv emitiranja:</label>
        <input type="text" id="naziv" name="naziv" required>
        
        <label for="opis">Kratki opis:</label>
        <textarea id="opis" name="opis" rows="4"></textarea>
        
        <label for="datum_pocetka">Datum početka:</label>
        <input type="date" id="datum_pocetka" name="datum_pocetka" required>
        
        <label for="vrijeme_pocetka">Vrijeme početka:</label>
        <input type="time" id="vrijeme_pocetka" name="vrijeme_pocetka" required>
        
        <hr style="margin: 30px 0;">
        
        <h3>Odabir pjesama za emitiranje</h3>
        <p>Držite CTRL (ili Command na Macu) za odabir više pjesama.</p>
        <label for="pjesme">Dostupne pjesme:</label>
        <select id="pjesme" name="pjesme[]" multiple size="15" style="height: 300px;">
            <?php if ($sve_pjesme): ?>
                <?php foreach ($sve_pjesme as $pjesma): ?>
                    <option value="<?php echo $pjesma['pjesma_id']; ?>">
                        <?php echo htmlspecialchars($pjesma['izvodac'] . ' - ' . $pjesma['naziv']); ?>
                    </option>
                <?php endforeach; ?>
            <?php else: ?>
                <option disabled>Nema dostupnih pjesama. Dodajte ih u sekciji "Upravljanje pjesmama".</option>
            <?php endif; ?>
        </select>

        <button type="submit" name="kreiraj_emitiranje" class="gumb" style="margin-top: 20px;">Kreiraj Emitiranje</button>
    </form>
</main>

<?php
include '../predlosci/podnozje.php';
?>
