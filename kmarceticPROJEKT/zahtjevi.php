<?php
// zahtjevi.php

$putanja_do_korijena = ".";
$naslov_stranice = "Moji zahtjevi za pjesme";

// Uključivanje potrebnih datoteka
require_once 'klase/baza.class.php';

require_once 'klase/sesija.class.php';
require_once 'klase/dnevnik.class.php';

// Autorizacija: samo za registrirane korisnike (uloga_id = 2, 3, 4)
Sesija::pokreniSesiju();
$uloga = Sesija::dohvati(Sesija::ULOGA);
if (!Sesija::postojiSesija() || ($uloga != 2 && $uloga != 3 && $uloga != 4)) {
    header("Location: obrasci/prijava.php");
    exit();
}

include 'predlosci/zaglavlje.php';

$baza = new Baza();
$poruka = "";
$korisnik_id = Sesija::dohvati(Sesija::KORISNIK_ID);

// Pretraga i sortiranje
$pojam = isset($_GET['pojam']) ? $baza->ocisti($_GET['pojam']) : '';
$sort = isset($_GET['sort']) ? $baza->ocisti($_GET['sort']) : 'datum_zahtjeva';
$smjer = (isset($_GET['smjer']) && $baza->ocisti($_GET['smjer']) === 'desc') ? 'desc' : 'asc';
$dozvoljeni_sort = ['datum_zahtjeva', 'status', 'naziv_emitiranja'];
if (!in_array($sort, $dozvoljeni_sort)) $sort = 'datum_zahtjeva';
if ($smjer !== 'desc') $smjer = 'asc';

// --- OBRADA POST ZAHTJEVA (Slanje novog zahtjeva) ---
if (isset($_POST['posalji_zahtjev'])) {
    $termin_id = isset($_POST['emitiranje_id']) ? (int)$_POST['emitiranje_id'] : 0;
    $pjesma_id = isset($_POST['pjesma_id']) ? (int)$_POST['pjesma_id'] : 0;
    $vrijeme_zahtjeva = Dnevnik::dohvatiVirtualnoVrijeme()->format('Y-m-d H:i:s');

    // Pretpostavljamo da je status "1" za čekanje (prvi status u pjesmaStatus)
    $status_id = 1;
    if ($termin_id > 0 && $pjesma_id > 0) {
        $sql_insert = "INSERT INTO glazbenaZelja (fk_pjesmaStatus_id, fk_korisnik_id, fk_terminEmitiranja_id, fk_pjesma_pjesma_id, datum_zahtjeva) VALUES ($status_id, $korisnik_id, $termin_id, $pjesma_id, '$vrijeme_zahtjeva')";
        $baza->upit($sql_insert);
        Dnevnik::zapisi(Dnevnik::RAD_S_BAZOM, "Korisnik ID $korisnik_id je poslao zahtjev za pjesmu.", $sql_insert);
        $poruka = "Vaš zahtjev je uspješno poslan!";
    } else {
        $poruka = "Morate odabrati i emitiranje i pjesmu.";
    }
}

// Dohvati nadolazeća emitiranja za dropdown
$sada_sql = Dnevnik::dohvatiVirtualnoVrijeme()->format('Y-m-d H:i:s');
$nadolazeca_emitiranja = $baza->select("SELECT terminEmitiranja_id, nazivTermina FROM terminEmitiranja WHERE datum_pocetka >= '$sada_sql' ORDER BY datum_pocetka");

// Dohvati sve pjesme za dropdown
$sve_pjesme = $baza->select("SELECT pjesma_id, naziv, izvodac FROM pjesma ORDER BY izvodac, naziv");

// PAGINACIJA
$broj_redaka = 7;
$rez_konf = $baza->select("SELECT trajanjeKolacica FROM konfiguracija WHERE konfiguracija_id = 1");
if ($rez_konf && isset($rez_konf[0]['trajanjeKolacica']) && (int)$rez_konf[0]['trajanjeKolacica'] > 0) {
    $broj_redaka = (int)$rez_konf[0]['trajanjeKolacica'];
}
$stranica = isset($_GET['stranica']) ? max(1, (int)$_GET['stranica']) : 1;
$offset = ($stranica - 1) * $broj_redaka;

// Ukupan broj zahtjeva
$sql_count = "SELECT COUNT(*) as ukupno FROM glazbenaZelja z 
    JOIN pjesma p ON z.fk_pjesma_pjesma_id = p.pjesma_id 
    JOIN terminEmitiranja t ON z.fk_terminEmitiranja_id = t.terminEmitiranja_id
    JOIN pjesmaStatus ps ON z.fk_pjesmaStatus_id = ps.pjesmaStatus_id
    WHERE z.fk_korisnik_id = $korisnik_id";
if (!empty($pojam)) {
    $sql_count .= " AND (p.naziv LIKE '%$pojam%' OR t.nazivTermina LIKE '%$pojam%' OR ps.vrstaStatusa LIKE '%$pojam%')";
}
$rez_count = $baza->select($sql_count);
$ukupno = $rez_count ? (int)$rez_count[0]['ukupno'] : 0;
$ukupno_stranica = ($ukupno > 0) ? ceil($ukupno / $broj_redaka) : 1;

// Dohvati zahtjeve za trenutnu stranicu
$sql = "SELECT z.datum_zahtjeva, ps.vrstaStatusa AS status, p.naziv AS naziv_pjesme, t.nazivTermina AS naziv_emitiranja 
    FROM glazbenaZelja z 
    JOIN pjesma p ON z.fk_pjesma_pjesma_id = p.pjesma_id 
    JOIN terminEmitiranja t ON z.fk_terminEmitiranja_id = t.terminEmitiranja_id
    JOIN pjesmaStatus ps ON z.fk_pjesmaStatus_id = ps.pjesmaStatus_id
    WHERE z.fk_korisnik_id = $korisnik_id";
if (!empty($pojam)) {
    $sql .= " AND (p.naziv LIKE '%$pojam%' OR t.nazivTermina LIKE '%$pojam%' OR ps.vrstaStatusa LIKE '%$pojam%')";
}
$sql .= " ORDER BY $sort $smjer LIMIT $broj_redaka OFFSET $offset";
$moji_zahtjevi = $baza->select($sql);
?>

    $termin_id = (int)$_POST['emitiranje_id'];
<main>
    <h2>Moji Zahtjevi</h2>
    <p>Ovdje možete zatražiti pjesmu za neko od nadolazećih emitiranja i pregledati status svojih postojećih zahtjeva.</p>

    <?php if (!empty($poruka)) echo "<p class='poruka-uspjeh'>$poruka</p>"; ?>

    <hr>
    <h3>Pošalji novi zahtjev</h3>
    <form id="forma-zahtjev" method="POST" action="zahtjevi.php">
        <label for="emitiranje_id">Odaberite emitiranje:</label>
        <select name="emitiranje_id" id="emitiranje_id" required>
            <option value="">-- Odaberite --</option>
            <?php if ($nadolazeca_emitiranja) foreach ($nadolazeca_emitiranja as $e): ?>
                <option value="<?php echo $e['emitiranje_id']; ?>"><?php echo htmlspecialchars($e['naziv']); ?></option>
            <?php endforeach; ?>
        </select>

        <label for="pjesma_id">Odaberite pjesmu:</label>
        <select name="pjesma_id" id="pjesma_id" required>
            <option value="">-- Odaberite --</option>
            <?php if ($sve_pjesme) foreach ($sve_pjesme as $p): ?>
                <option value="<?php echo $p['pjesma_id']; ?>"><?php echo htmlspecialchars($p['izvodac'] . ' - ' . $p['naziv']); ?></option>
            <?php endforeach; ?>
        </select>

        <button type="submit" name="posalji_zahtjev" class="gumb">Pošalji zahtjev</button>
    </form>
    <hr>

    <h3>Povijest mojih zahtjeva</h3>
    <form method="GET" action="zahtjevi.php" style="margin-bottom: 20px;">
        <label for="pojam">Pretraži po pjesmi, emitiranju ili statusu:</label>
        <input type="text" name="pojam" id="pojam" value="<?php echo htmlspecialchars($pojam); ?>">
        <button type="submit">Filtriraj</button>
    </form>
    <table>
        <thead>
            <tr>
                <th><a href="?pojam=<?php echo urlencode($pojam); ?>&sort=datum_zahtjeva&smjer=<?php echo ($sort=='datum_zahtjeva'&&$smjer=='asc')?'desc':'asc'; ?>">Datum Zahtjeva<?php if($sort=='datum_zahtjeva') echo $smjer=='asc'?' ▲':' ▼'; ?></a></th>
                <th><a href="?pojam=<?php echo urlencode($pojam); ?>&sort=naziv_emitiranja&smjer=<?php echo ($sort=='naziv_emitiranja'&&$smjer=='asc')?'desc':'asc'; ?>">Emitiranje<?php if($sort=='naziv_emitiranja') echo $smjer=='asc'?' ▲':' ▼'; ?></a></th>
                <th>Pjesma</th>
                <th><a href="?pojam=<?php echo urlencode($pojam); ?>&sort=status&smjer=<?php echo ($sort=='status'&&$smjer=='asc')?'desc':'asc'; ?>">Status<?php if($sort=='status') echo $smjer=='asc'?' ▲':' ▼'; ?></a></th>
            </tr>
        </thead>
        <tbody>
            <?php if ($moji_zahtjevi): ?>
                <?php foreach ($moji_zahtjevi as $zahtjev): ?>
                    <tr>
                        <td><?php echo date('d.m.Y H:i', strtotime($zahtjev['datum_zahtjeva'])); ?></td>
                        <td><?php echo htmlspecialchars($zahtjev['naziv_emitiranja']); ?></td>
                        <td><?php echo htmlspecialchars($zahtjev['naziv_pjesme']); ?></td>
                        <td><?php echo htmlspecialchars($zahtjev['status']); ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="4">Još niste poslali niti jedan zahtjev.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <!-- PAGINACIJA -->
    <div style="margin-top: 20px; text-align: center;">
        <?php if ($ukupno_stranica > 1): ?>
            <?php
            $url = $_SERVER['PHP_SELF'] . '?';
            $params = $_GET;
            for ($i = 1; $i <= $ukupno_stranica; $i++) {
                $params['stranica'] = $i;
                $link = $url . http_build_query($params);
                if ($i == $stranica) {
                    echo "<strong>[$i]</strong> ";
                } else {
                    echo "<a href=\"$link\">$i</a> ";
                }
            }
            ?>
        <?php endif; ?>
    </div>
</main>

<?php
include 'predlosci/podnozje.php';
?>
