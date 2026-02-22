<?php
// moderator/upravljanje_pjesmama.php

$putanja_do_korijena = "..";
$naslov_stranice = "Upravljanje pjesmama";

// Uključivanje potrebnih datoteka i provjera autorizacije
require_once '../klase/baza.class.php';
require_once '../klase/dnevnik.class.php';

include_once 'autorizacija.php'; // Osigurava da je samo moderator (uloga_id = 3) ili admin (uloga_id = 4)

$poruka = "";
$pjesma_za_uredivanje = null;

// --- OBRADA POST ZAHTJEVA (Kreiranje, Ažuriranje) ---

// Kreiranje nove pjesme
if (isset($_POST['dodaj_pjesmu'])) {
    $naziv = isset($_POST['naziv']) ? $baza->ocisti($_POST['naziv']) : '';
    $izvodac = isset($_POST['izvodac']) ? $baza->ocisti($_POST['izvodac']) : '';
    $trajanje = isset($_POST['trajanje']) ? (int)$_POST['trajanje'] : 0;
    // Pretpostavljamo default status i kategoriju (1, 1)
    $status_id = 1;
    $kategorija_id = 1;
    $opis = '';
    $zvuk_url = '';
    if (!empty($naziv) && !empty($izvodac) && $trajanje > 0) {
        $sql_insert = "INSERT INTO pjesma (fk_pjesmaStatus_id, fk_kategorijaPjesme_id, naziv, izvodac, opis, trajanje, zvuk_url) VALUES ($status_id, $kategorija_id, '$naziv', '$izvodac', '$opis', $trajanje, '$zvuk_url')";
        $baza->upit($sql_insert);
        Dnevnik::zapisi(Dnevnik::RAD_S_BAZOM, "Moderator je dodao novu pjesmu: $naziv", $sql_insert);
        $poruka = "Pjesma uspješno dodana.";
    } else {
        $poruka = "Sva polja su obavezna i trajanje mora biti veće od 0.";
    }
}

// Ažuriranje postojeće pjesme
if (isset($_POST['azuriraj_pjesmu'])) {
    $pjesma_id = isset($_POST['pjesma_id']) ? (int)$_POST['pjesma_id'] : 0;
    $naziv = isset($_POST['naziv']) ? $baza->ocisti($_POST['naziv']) : '';
    $izvodac = isset($_POST['izvodac']) ? $baza->ocisti($_POST['izvodac']) : '';
    $trajanje = isset($_POST['trajanje']) ? (int)$_POST['trajanje'] : 0;
    if (!empty($naziv) && !empty($izvodac) && $trajanje > 0) {
        $sql_update = "UPDATE pjesma SET naziv = '$naziv', izvodac = '$izvodac', trajanje = $trajanje WHERE pjesma_id = $pjesma_id";
        $baza->upit($sql_update);
        Dnevnik::zapisi(Dnevnik::RAD_S_BAZOM, "Moderator je ažurirao pjesmu ID: $pjesma_id", $sql_update);
        $poruka = "Pjesma uspješno ažurirana.";
    } else {
        $poruka = "Sva polja su obavezna i trajanje mora biti veće od 0.";
    }
}

// --- OBRADA GET ZAHTJEVA (Uređivanje, Brisanje) ---

// Priprema za uređivanje pjesme
if (isset($_GET['akcija']) && $_GET['akcija'] === 'uredi' && isset($_GET['id'])) {
    $pjesma_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
    $sql_select_pjesma = "SELECT * FROM pjesma WHERE pjesma_id = $pjesma_id";
    $rezultat = $baza->select($sql_select_pjesma);
    if ($rezultat) {
        $pjesma_za_uredivanje = $rezultat[0];
    }
}

// Brisanje pjesme
if (isset($_GET['akcija']) && $_GET['akcija'] === 'brisi' && isset($_GET['id'])) {
    $pjesma_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
    // Ovdje bi trebala ići provjera je li pjesma vezana za neko emitiranje ili zahtjev
    // Za sada, omogućujemo brisanje.
    $sql_delete = "DELETE FROM pjesma WHERE pjesma_id = $pjesma_id";
    $baza->upit($sql_delete);
    Dnevnik::zapisi(Dnevnik::RAD_S_BAZOM, "Moderator je obrisao pjesmu ID: $pjesma_id", $sql_delete);
    header("Location: upravljanje_pjesmama.php");
    exit();
}


// PAGINACIJA

// --- PRETRAŽIVANJE I SORTIRANJE ---
$filter_naziv = isset($_GET['filter_naziv']) ? $baza->ocisti($_GET['filter_naziv']) : '';
$filter_izvodac = isset($_GET['filter_izvodac']) ? $baza->ocisti($_GET['filter_izvodac']) : '';
$sort = isset($_GET['sort']) ? $baza->ocisti($_GET['sort']) : 'izvodac';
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
if (!empty($filter_naziv)) {
    $where .= " AND naziv LIKE '%$filter_naziv%'";
}
if (!empty($filter_izvodac)) {
    $where .= " AND izvodac LIKE '%$filter_izvodac%'";
}

// Ukupan broj pjesama za paginaciju
$sql_count = "SELECT COUNT(*) as ukupno FROM pjesma $where";
$rez_count = $baza->select($sql_count);
$ukupno = $rez_count ? (int)$rez_count[0]['ukupno'] : 0;
$ukupno_stranica = ($ukupno > 0) ? ceil($ukupno / $broj_redaka) : 1;

// Dozvoljeni stupci za sortiranje
$dozvoljeni_sort = ['naziv', 'izvodac', 'trajanje'];
if (!in_array($sort, $dozvoljeni_sort)) $sort = 'izvodac';

// Dohvati pjesme za trenutnu stranicu
$sve_pjesme = $baza->select("SELECT * FROM pjesma $where ORDER BY $sort $smjer LIMIT $broj_redaka OFFSET $offset");

// Uključivanje zaglavlja
include '../predlosci/zaglavlje.php';
?>

<main>
    <h2>Upravljanje Pjesmama</h2>
    <p>Ovdje možete dodavati nove pjesme u bazu i uređivati postojeće.</p>

    <?php if (!empty($poruka)) echo "<p class='poruka-uspjeh'>$poruka</p>"; ?>

    <hr>
    <!-- Forma za dodavanje ili ažuriranje -->
    <h3><?php echo $pjesma_za_uredivanje ? 'Uredi pjesmu' : 'Dodaj novu pjesmu'; ?></h3>
    <form id="forma-pjesma" method="POST" action="upravljanje_pjesmama.php">
        <?php if ($pjesma_za_uredivanje): ?>
            <input type="hidden" name="pjesma_id" value="<?php echo $pjesma_za_uredivanje['pjesma_id']; ?>">
        <?php endif; ?>

        <label for="naziv">Naziv pjesme:</label>
    <input type="text" id="naziv" name="naziv" value="<?php echo isset($pjesma_za_uredivanje['naziv']) ? htmlspecialchars($pjesma_za_uredivanje['naziv']) : ''; ?>" required>
        
    <label for="izvodac">Izvođač:</label>
    <input type="text" id="izvodac" name="izvodac" value="<?php echo isset($pjesma_za_uredivanje['izvodac']) ? htmlspecialchars($pjesma_za_uredivanje['izvodac']) : ''; ?>" required>
        
    <label for="trajanje">Trajanje (u sekundama):</label>
    <input type="number" id="trajanje" name="trajanje" value="<?php echo isset($pjesma_za_uredivanje['trajanje']) ? (int)$pjesma_za_uredivanje['trajanje'] : ''; ?>" required>
        
        <?php if ($pjesma_za_uredivanje): ?>
            <button type="submit" name="azuriraj_pjesmu" class="gumb">Spremi promjene</button>
            <a href="upravljanje_pjesmama.php" class="gumb">Odustani od uređivanja</a>
        <?php else: ?>
            <button type="submit" name="dodaj_pjesmu" class="gumb">Dodaj pjesmu</button>
        <?php endif; ?>
    </form>
    <hr>

    <h3>Popis svih pjesama</h3>
    <form method="GET" action="upravljanje_pjesmama.php" style="margin-bottom: 20px;">
        <label for="filter_naziv">Naziv:</label>
        <input type="text" name="filter_naziv" id="filter_naziv" value="<?php echo htmlspecialchars($filter_naziv); ?>">
        <label for="filter_izvodac">Izvođač:</label>
        <input type="text" name="filter_izvodac" id="filter_izvodac" value="<?php echo htmlspecialchars($filter_izvodac); ?>">
        <button type="submit">Filtriraj</button>
    </form>
    <table>
        <thead>
            <tr>
                <th><a href="?<?php echo http_build_query(array_merge($_GET, ['sort'=>'naziv','smjer'=>($sort=='naziv'&&$smjer=='ASC'?'DESC':'ASC')])); ?>">Naziv<?php if($sort=='naziv'){echo $smjer=='ASC'?' ▲':' ▼';}?></a></th>
                <th><a href="?<?php echo http_build_query(array_merge($_GET, ['sort'=>'izvodac','smjer'=>($sort=='izvodac'&&$smjer=='ASC'?'DESC':'ASC')])); ?>">Izvođač<?php if($sort=='izvodac'){echo $smjer=='ASC'?' ▲':' ▼';}?></a></th>
                <th><a href="?<?php echo http_build_query(array_merge($_GET, ['sort'=>'trajanje','smjer'=>($sort=='trajanje'&&$smjer=='ASC'?'DESC':'ASC')])); ?>">Trajanje (s)<?php if($sort=='trajanje'){echo $smjer=='ASC'?' ▲':' ▼';}?></a></th>
                <th>Akcije</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($sve_pjesme): ?>
                <?php foreach ($sve_pjesme as $pjesma): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($pjesma['naziv']); ?></td>
                        <td><?php echo htmlspecialchars($pjesma['izvodac']); ?></td>
                        <td><?php echo $pjesma['trajanje']; ?></td>
                        <td>
                            <a href="upravljanje_pjesmama.php?akcija=uredi&id=<?php echo $pjesma['pjesma_id']; ?>" class="gumb">Uredi</a>
                            <a href="upravljanje_pjesmama.php?akcija=brisi&id=<?php echo $pjesma['pjesma_id']; ?>" class="gumb" onclick="return confirm('Jeste li sigurni da želite obrisati ovu pjesmu?');">Briši</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="4">Nema unesenih pjesama u bazi.</td>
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
    </div
</main>

<?php
// Uključivanje podnožja
include '../predlosci/podnozje.php';
?>
