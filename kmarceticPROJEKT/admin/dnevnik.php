<?php
// admin/dnevnik.php

$putanja_do_korijena = "..";
$naslov_stranice = "Dnevnik Rada";

// Uključivanje potrebnih datoteka i provjera autorizacije
require_once '../klase/baza.class.php';

include_once 'autorizacija.php'; // Osigurava da je samo admin (uloga_id = 4)

$baza = new Baza();

// Pretraga i sortiranje
$pojam = isset($_GET['pojam']) ? $baza->ocisti($_GET['pojam']) : '';
$sort = isset($_GET['sort']) ? $_GET['sort'] : 'datum_vrijeme';
$smjer = (isset($_GET['smjer']) && $_GET['smjer'] === 'desc') ? 'desc' : 'asc';
$dozvoljeni_sort = ['datum_vrijeme', 'korisnicko_ime', 'tip_radnje'];
if (!in_array($sort, $dozvoljeni_sort)) $sort = 'datum_vrijeme';
if ($smjer !== 'desc') $smjer = 'asc';

// PAGINACIJA
$broj_redaka = 7;
$rez_konf = $baza->select("SELECT trajanjeKolacica FROM konfiguracija WHERE konfiguracija_id = 1");
if ($rez_konf && isset($rez_konf[0]['trajanjeKolacica']) && (int)$rez_konf[0]['trajanjeKolacica'] > 0) {
    $broj_redaka = (int)$rez_konf[0]['trajanjeKolacica'];
}
$stranica = isset($_GET['stranica']) ? max(1, (int)$_GET['stranica']) : 1;
$offset = ($stranica - 1) * $broj_redaka;

// Ukupan broj zapisa
// Ukupan broj zapisa (filtrirano)
$sql_count = "SELECT COUNT(*) as ukupno FROM dnevnik d 
    JOIN tipRadnje t ON d.fk_tip_tip_id = t.tip_id
    LEFT JOIN korisnik k ON d.fk_korisnik_korisnik_id = k.korisnik_id
    WHERE 1=1";
if (!empty($pojam)) {
    $sql_count .= " AND (k.korisnicko_ime LIKE '%$pojam%' OR t.name LIKE '%$pojam%')";
}
$rez_count = $baza->select($sql_count);
$ukupno = $rez_count ? (int)$rez_count[0]['ukupno'] : 0;
$ukupno_stranica = ($ukupno > 0) ? ceil($ukupno / $broj_redaka) : 1;

// Dohvati zapise za trenutnu stranicu (filtrirano i sortirano)
$sql = "SELECT d.dnevnik_id, d.datum_vrijeme, d.radnja, d.upit, t.name AS tip_radnje, k.korisnicko_ime
    FROM dnevnik d
    JOIN tipRadnje t ON d.fk_tip_tip_id = t.tip_id
    LEFT JOIN korisnik k ON d.fk_korisnik_korisnik_id = k.korisnik_id
    WHERE 1=1";
if (!empty($pojam)) {
    $sql .= " AND (k.korisnicko_ime LIKE '%$pojam%' OR t.name LIKE '%$pojam%')";
}
$sql .= " ORDER BY $sort $smjer LIMIT $broj_redaka OFFSET $offset";
$dnevnik_zapisi = $baza->select($sql);

// Uključivanje zaglavlja
include '../predlosci/zaglavlje.php';
?>

<main>
    <h2>Pregled Dnevnika Rada</h2>
    <p>Ovdje su zabilježene sve važne aktivnosti unutar aplikacije.</p>

    <form method="GET" action="dnevnik.php" style="margin-bottom: 20px;">
        <label for="pojam">Pretraži po korisniku ili tipu radnje:</label>
        <input type="text" name="pojam" id="pojam" value="<?php echo htmlspecialchars($pojam); ?>">
        <button type="submit">Filtriraj</button>
    </form>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th><a href="?pojam=<?php echo urlencode($pojam); ?>&sort=datum_vrijeme&smjer=<?php echo ($sort=='datum_vrijeme'&&$smjer=='asc')?'desc':'asc'; ?>">Datum i Vrijeme<?php if($sort=='datum_vrijeme') echo $smjer=='asc'?' ▲':' ▼'; ?></a></th>
                <th><a href="?pojam=<?php echo urlencode($pojam); ?>&sort=korisnicko_ime&smjer=<?php echo ($sort=='korisnicko_ime'&&$smjer=='asc')?'desc':'asc'; ?>">Korisnik<?php if($sort=='korisnicko_ime') echo $smjer=='asc'?' ▲':' ▼'; ?></a></th>
                <th><a href="?pojam=<?php echo urlencode($pojam); ?>&sort=tip_radnje&smjer=<?php echo ($sort=='tip_radnje'&&$smjer=='asc')?'desc':'asc'; ?>">Tip Radnje<?php if($sort=='tip_radnje') echo $smjer=='asc'?' ▲':' ▼'; ?></a></th>
                <th>Opis Radnje</th>
                <th>SQL Upit</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($dnevnik_zapisi): ?>
                <?php foreach ($dnevnik_zapisi as $zapis): ?>
                    <tr>
                        <td><?php echo $zapis['dnevnik_id']; ?></td>
                        <td><?php echo date('d.m.Y H:i:s', strtotime($zapis['datum_vrijeme'])); ?></td>
                        <td><?php echo htmlspecialchars($zapis['korisnicko_ime'] ?? 'N/A'); ?></td>
                        <td><?php echo htmlspecialchars($zapis['tip_radnje']); ?></td>
                        <td><?php echo htmlspecialchars($zapis['radnja']); ?></td>
                        <td><small><?php echo htmlspecialchars($zapis['upit'] ?? 'Nema upita'); ?></small></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6">Nema zapisa u dnevniku.</td>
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
// Uključivanje podnožja
include '../predlosci/podnozje.php';
?>
