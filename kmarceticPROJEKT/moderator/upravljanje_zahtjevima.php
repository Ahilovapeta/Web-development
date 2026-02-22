<?php
// moderator/upravljanje_zahtjevima.php

$putanja_do_korijena = "..";
$naslov_stranice = "Upravljanje zahtjevima";

// Uključivanje potrebnih datoteka i provjera autorizacije
require_once '../klase/baza.class.php';
require_once '../klase/dnevnik.class.php';

include_once 'autorizacija.php'; // Osigurava da je samo moderator (uloga_id = 3) ili admin (uloga_id = 4)

$baza = new Baza();
$poruka = "";

// --- OBRADA GET ZAHTJEVA (Prihvati, Odbij, Dodaj u termin) ---
if (isset($_GET['akcija']) && isset($_GET['id'])) {
    $zahtjev_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
    $akcija = isset($_GET['akcija']) ? $baza->ocisti($_GET['akcija']) : '';
    $vrijeme_odluke = date('Y-m-d H:i:s');

    if ($akcija === 'prihvati') {
        $novi_status = 'prihvacen';
    } elseif ($akcija === 'odbij') {
        $novi_status = 'odbijen';
    } elseif ($akcija === 'dodajutermin') {
        // Dodavanje pjesme u termin iz prihvaćene želje
        $sql_zahtjev = "SELECT * FROM zahtjev_za_pjesmu WHERE zahtjev_id = $zahtjev_id AND status = 'prihvacen'";
        $rez_zahtjev = $baza->select($sql_zahtjev);
        if ($rez_zahtjev) {
            $z = $rez_zahtjev[0];
            // Provjeri postoji li već ta pjesma u terminu
            $sql_check = "SELECT 1 FROM emitiranjePjesme WHERE fk_terminEmitiranja_terminEmitiranja_id = {$z['emitiranje_id']} AND fk_pjesma_pjesma_id = {$z['pjesma_id']}";
            $vec_postoji = $baza->select($sql_check);
            if (!$vec_postoji) {
                // Odredi redoslijed
                $sql_max = "SELECT MAX(redoslijed) as maxr FROM emitiranjePjesme WHERE fk_terminEmitiranja_terminEmitiranja_id = {$z['emitiranje_id']}";
                $rez_max = $baza->select($sql_max);
                $redoslijed = ($rez_max && $rez_max[0]['maxr']) ? ((int)$rez_max[0]['maxr'] + 1) : 1;
                $sql_insert = "INSERT INTO emitiranjePjesme (fk_terminEmitiranja_terminEmitiranja_id, fk_pjesma_pjesma_id, redoslijed, vrijeme_emitiranja, napomena) VALUES ({$z['emitiranje_id']}, {$z['pjesma_id']}, $redoslijed, NOW(), 'Dodano iz prihvaćene želje')";
                $baza->upit($sql_insert);
                Dnevnik::zapisi(Dnevnik::RAD_S_BAZOM, "Moderator je dodao pjesmu ID {$z['pjesma_id']} u termin {$z['emitiranje_id']} iz prihvaćene želje", $sql_insert);
                $poruka = "Pjesma je dodana u termin.";
            } else {
                $poruka = "Pjesma je već u terminu.";
            }
        }
    }

    if (isset($novi_status)) {
        $sql_update = "UPDATE zahtjev_za_pjesmu SET status = '$novi_status', datum_odluke = '$vrijeme_odluke' WHERE zahtjev_id = $zahtjev_id";
        $baza->upit($sql_update);
        Dnevnik::zapisi(Dnevnik::RAD_S_BAZOM, "Moderator je promijenio status zahtjeva ID: $zahtjev_id u '$novi_status'", $sql_update);
        $poruka = "Status zahtjeva je ažuriran.";
    }
}

// PAGINACIJA

// --- PRETRAŽIVANJE I SORTIRANJE ---
$filter_korisnik = isset($_GET['filter_korisnik']) ? $baza->ocisti($_GET['filter_korisnik']) : '';
$filter_status = isset($_GET['filter_status']) ? $baza->ocisti($_GET['filter_status']) : '';
$sort = isset($_GET['sort']) ? $baza->ocisti($_GET['sort']) : 'datum_vrijeme_zahtjeva';
$smjer = (isset($_GET['smjer']) && strtolower($baza->ocisti($_GET['smjer'])) === 'asc') ? 'ASC' : 'DESC';

$broj_redaka = 7;
$rez_konf = $baza->select("SELECT trajanjeKolacica FROM konfiguracija WHERE konfiguracija_id = 1");
if ($rez_konf && isset($rez_konf[0]['trajanjeKolacica']) && (int)$rez_konf[0]['trajanjeKolacica'] > 0) {
    $broj_redaka = (int)$rez_konf[0]['trajanjeKolacica'];
}
$stranica = isset($_GET['stranica']) ? max(1, (int)$_GET['stranica']) : 1;
$offset = ($stranica - 1) * $broj_redaka;

// Priprema WHERE dijela
$where = 'WHERE 1=1';
if (!empty($filter_korisnik)) {
    $where .= " AND k.korisnicko_ime LIKE '%$filter_korisnik%'";
}
if (!empty($filter_status)) {
    $where .= " AND z.status = '$filter_status'";
}

// Ukupan broj zahtjeva za paginaciju
$sql_count = "SELECT COUNT(*) as ukupno
        FROM zahtjev_za_pjesmu z
        JOIN korisnik k ON z.korisnik_id = k.korisnik_id
        $where";
$rez_count = $baza->select($sql_count);
$ukupno = $rez_count ? (int)$rez_count[0]['ukupno'] : 0;
$ukupno_stranica = ($ukupno > 0) ? ceil($ukupno / $broj_redaka) : 1;

// Dozvoljeni stupci za sortiranje
$dozvoljeni_sort = ['datum_vrijeme_zahtjeva', 'korisnicko_ime', 'status'];
if (!in_array($sort, $dozvoljeni_sort)) $sort = 'datum_vrijeme_zahtjeva';

// Dohvati zahtjeve za trenutnu stranicu
$sql = "SELECT 
            z.zahtjev_id, 
            z.status, 
            z.datum_vrijeme_zahtjeva,
            k.korisnicko_ime,
            p.naziv AS naziv_pjesme,
            p.izvodac,
            e.naziv AS naziv_emitiranja
        FROM zahtjev_za_pjesmu z
        JOIN korisnik k ON z.korisnik_id = k.korisnik_id
        JOIN pjesma p ON z.pjesma_id = p.pjesma_id
        JOIN emitiranje e ON z.emitiranje_id = e.emitiranje_id
        $where
        ORDER BY $sort $smjer
        LIMIT $broj_redaka OFFSET $offset";
$zahtjevi = $baza->select($sql);

include '../predlosci/zaglavlje.php';
?>
    if ($akcija === 'prihvati') {

<main>
    <h2>Upravljanje Korisničkim Zahtjevima za Pjesme</h2>
    <p>Pregledajte zahtjeve korisnika i odobrite ih ili odbijte.</p>

    <?php if (!empty($poruka)) echo "<p class='poruka-uspjeh'>$poruka</p>"; ?>

    <form method="GET" action="upravljanje_zahtjevima.php" style="margin-bottom: 20px;">
        <label for="filter_korisnik">Korisnik:</label>
        <input type="text" name="filter_korisnik" id="filter_korisnik" value="<?php echo htmlspecialchars($filter_korisnik); ?>">
        <label for="filter_status">Status:</label>
        <select name="filter_status" id="filter_status">
            <option value="">Svi</option>
            <option value="cekanje" <?php if ($filter_status=='cekanje') echo 'selected'; ?>>Čekanje</option>
            <option value="prihvacen" <?php if ($filter_status=='prihvacen') echo 'selected'; ?>>Prihvaćen</option>
            <option value="odbijen" <?php if ($filter_status=='odbijen') echo 'selected'; ?>>Odbijen</option>
        </select>
        <button type="submit">Filtriraj</button>
    </form>
    <table>
        <thead>
            <tr>
                <th><a href="?<?php echo http_build_query(array_merge($_GET, ['sort'=>'datum_vrijeme_zahtjeva','smjer'=>($sort=='datum_vrijeme_zahtjeva'&&$smjer=='ASC'?'DESC':'ASC')])); ?>">Datum Zahtjeva<?php if($sort=='datum_vrijeme_zahtjeva'){echo $smjer=='ASC'?' ▲':' ▼';}?></a></th>
                <th><a href="?<?php echo http_build_query(array_merge($_GET, ['sort'=>'korisnicko_ime','smjer'=>($sort=='korisnicko_ime'&&$smjer=='ASC'?'DESC':'ASC')])); ?>">Korisnik<?php if($sort=='korisnicko_ime'){echo $smjer=='ASC'?' ▲':' ▼';}?></a></th>
                <th>Pjesma</th>
                <th>Emitiranje</th>
                <th><a href="?<?php echo http_build_query(array_merge($_GET, ['sort'=>'status','smjer'=>($sort=='status'&&$smjer=='ASC'?'DESC':'ASC')])); ?>">Status<?php if($sort=='status'){echo $smjer=='ASC'?' ▲':' ▼';}?></a></th>
                <th>Akcije</th>
                <th>Odluka</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($zahtjevi): ?>
                <?php foreach ($zahtjevi as $zahtjev): ?>
                    <tr>
                        <td><?php echo date('d.m.Y H:i', strtotime($zahtjev['datum_vrijeme_zahtjeva'])); ?></td>
                        <td><?php echo htmlspecialchars($zahtjev['korisnicko_ime']); ?></td>
                        <td><?php echo htmlspecialchars($zahtjev['izvodac'] . ' - ' . $zahtjev['naziv_pjesme']); ?></td>
                        <td><?php echo htmlspecialchars($zahtjev['naziv_emitiranja']); ?></td>
                        <td><?php echo htmlspecialchars($zahtjev['status']); ?></td>
                        <td>
                            <?php if ($zahtjev['status'] === 'cekanje'): ?>
                                <a href="upravljanje_zahtjevima.php?akcija=prihvati&id=<?php echo $zahtjev['zahtjev_id']; ?>" class="gumb">Prihvati</a>
                                <a href="upravljanje_zahtjevima.php?akcija=odbij&id=<?php echo $zahtjev['zahtjev_id']; ?>" class="gumb">Odbij</a>
                            <?php elseif ($zahtjev['status'] === 'prihvacen'): ?>
                                <a href="upravljanje_zahtjevima.php?akcija=dodajutermin&id=<?php echo $zahtjev['zahtjev_id']; ?>" class="gumb">Dodaj u termin</a>
                            <?php else: ?>
                                <span>Obrađeno</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php 
                            // Prikaz datuma odluke ako postoji
                            $sql_odluka = "SELECT datum_odluke FROM zahtjev_za_pjesmu WHERE zahtjev_id = {$zahtjev['zahtjev_id']}";
                            $rez_odluka = $baza->select($sql_odluka);
                            if ($rez_odluka && $rez_odluka[0]['datum_odluke']) {
                                echo date('d.m.Y H:i', strtotime($rez_odluka[0]['datum_odluke']));
                            } else {
                                echo '-';
                            }
                            ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="7">Trenutno nema novih zahtjeva.</td>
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
include '../predlosci/podnozje.php';
?>
