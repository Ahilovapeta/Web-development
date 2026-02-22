<?php
// pjesme.php

$putanja_do_korijena = ".";
$naslov_stranice = "Pretraživanje pjesama";

require_once 'klase/baza.class.php';
include 'predlosci/zaglavlje.php';

$baza = new Baza();

// Dohvati sve kategorije za filter
$kategorije = $baza->select("SELECT kategorijaPjesme_id, naziv FROM kategorijaPjesme ORDER BY naziv");

// Priprema filtera
$kategorija_id = isset($_GET['kategorija_id']) ? (int)$_GET['kategorija_id'] : 0;
$pojam = isset($_GET['pojam']) ? $baza->ocisti($_GET['pojam']) : '';
// Sortiranje
$sort = isset($_GET['sort']) ? $_GET['sort'] : 'izvodac';
$smjer = (isset($_GET['smjer']) && $_GET['smjer'] === 'desc') ? 'desc' : 'asc';
$dozvoljeni_sort = ['naziv', 'izvodac', 'trajanje'];
if (!in_array($sort, $dozvoljeni_sort)) $sort = 'izvodac';
if ($smjer !== 'desc') $smjer = 'asc';

// PAGINACIJA
// Dohvati broj redaka po stranici iz konfiguracije (ili koristi default 7)
$broj_redaka = 7;
$rez_konf = $baza->select("SELECT trajanjeKolacica FROM konfiguracija WHERE konfiguracija_id = 1");
if ($rez_konf && isset($rez_konf[0]['trajanjeKolacica']) && (int)$rez_konf[0]['trajanjeKolacica'] > 0) {
    $broj_redaka = (int)$rez_konf[0]['trajanjeKolacica'];
}
$stranica = isset($_GET['stranica']) ? max(1, (int)$_GET['stranica']) : 1;
$offset = ($stranica - 1) * $broj_redaka;

// Prvo dohvati ukupan broj rezultata za paginaciju
$sql_count = "SELECT COUNT(*) as ukupno
        FROM pjesma p
        JOIN kategorijaPjesme k ON p.fk_kategorijaPjesme_id = k.kategorijaPjesme_id
        WHERE 1=1";
if ($kategorija_id > 0) {
    $sql_count .= " AND p.fk_kategorijaPjesme_id = $kategorija_id";
}
if (!empty($pojam)) {
    $sql_count .= " AND (p.naziv LIKE '%$pojam%' OR p.izvodac LIKE '%$pojam%')";
}
$rez_count = $baza->select($sql_count);
$ukupno = $rez_count ? (int)$rez_count[0]['ukupno'] : 0;
$ukupno_stranica = ($ukupno > 0) ? ceil($ukupno / $broj_redaka) : 1;

// Priprema SQL upita s LIMIT/OFFSET
$sql = "SELECT p.pjesma_id, p.naziv, p.izvodac, p.trajanje, p.zvuk_url, k.naziv AS kategorija, k.kategorijaPjesme_id
        FROM pjesma p
        JOIN kategorijaPjesme k ON p.fk_kategorijaPjesme_id = k.kategorijaPjesme_id
        WHERE 1=1";
if ($kategorija_id > 0) {
    $sql .= " AND p.fk_kategorijaPjesme_id = $kategorija_id";
}
if (!empty($pojam)) {
    $sql .= " AND (p.naziv LIKE '%$pojam%' OR p.izvodac LIKE '%$pojam%')";
}
$sql .= " ORDER BY p.izvodac, p.naziv LIMIT $broj_redaka OFFSET $offset";
$sql .= " ORDER BY p.$sort $smjer LIMIT $broj_redaka OFFSET $offset";

$pjesme = $baza->select($sql);
?>
<main>
    <h2>Pretraživanje pjesama</h2>
    <form method="GET" action="pjesme.php" style="margin-bottom: 20px;">
        <label for="pojam">Pretraži po nazivu ili izvođaču:</label>
        <input type="text" name="pojam" id="pojam" value="<?php echo htmlspecialchars($pojam); ?>">
        <label for="kategorija_id">Kategorija:</label>
        <select name="kategorija_id" id="kategorija_id">
            <option value="0">Sve kategorije</option>
            <?php foreach ($kategorije as $kat): ?>
                <option value="<?php echo $kat['kategorijaPjesme_id']; ?>" <?php if ($kategorija_id == $kat['kategorijaPjesme_id']) echo 'selected'; ?>>
                    <?php echo htmlspecialchars($kat['naziv']); ?>
                </option>
            <?php endforeach; ?>
        </select>
        <button type="submit">Filtriraj</button>
    </form>
    <table>
        <thead>
            <tr>
                    <th><a href="?pojam=<?php echo urlencode($pojam); ?>&kategorija_id=<?php echo $kategorija_id; ?>&sort=naziv&smjer=<?php echo ($sort=='naziv'&&$smjer=='asc')?'desc':'asc'; ?>">Naziv<?php if($sort=='naziv') echo $smjer=='asc'?' ▲':' ▼'; ?></a></th>
                    <th><a href="?pojam=<?php echo urlencode($pojam); ?>&kategorija_id=<?php echo $kategorija_id; ?>&sort=izvodac&smjer=<?php echo ($sort=='izvodac'&&$smjer=='asc')?'desc':'asc'; ?>">Izvođač<?php if($sort=='izvodac') echo $smjer=='asc'?' ▲':' ▼'; ?></a></th>
                    <th>Kategorija</th>
                    <th><a href="?pojam=<?php echo urlencode($pojam); ?>&kategorija_id=<?php echo $kategorija_id; ?>&sort=trajanje&smjer=<?php echo ($sort=='trajanje'&&$smjer=='asc')?'desc':'asc'; ?>">Trajanje<?php if($sort=='trajanje') echo $smjer=='asc'?' ▲':' ▼'; ?></a></th>
                    <th>Detalji</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($pjesme): foreach ($pjesme as $p): ?>
                <tr>
                    <td><a href="pjesma.php?id=<?php echo $p['pjesma_id']; ?>"><?php echo htmlspecialchars($p['naziv']); ?></a></td>
                    <td><?php echo htmlspecialchars($p['izvodac']); ?></td>
                    <td><a href="kategorija.php?id=<?php echo $p['kategorijaPjesme_id']; ?>"><?php echo htmlspecialchars($p['kategorija']); ?></a></td>
                    <td><?php echo floor($p['trajanje']/60) . ':' . str_pad($p['trajanje']%60, 2, '0', STR_PAD_LEFT); ?></td>
                    <td><a href="pjesma.php?id=<?php echo $p['pjesma_id']; ?>">Detalji</a></td>
                </tr>
            <?php endforeach; else: ?>
                <tr><td colspan="5">Nema rezultata.</td></tr>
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
<?php include 'predlosci/podnozje.php'; ?>
