<?php
// emitiranje_detalji.php

$putanja_do_korijena = ".";
$naslov_stranice = "Detalji emitiranja";

// Uključivanje potrebnih datoteka
require_once 'klase/baza.class.php';
include 'predlosci/zaglavlje.php';


$baza = new Baza();
$emitiranje = null;
$popis_pjesama = null;

// Dohvati korisnika iz sesije
require_once 'klase/sesija.class.php';
$korisnik_id = Sesija::dohvati(Sesija::KORISNIK_ID);
$uloga = Sesija::dohvati(Sesija::ULOGA);

// Obrada glasovanja
if (isset($_POST['glasaj']) && $korisnik_id && isset($_POST['pjesma_id']) && isset($_POST['glas_gore']) && isset($_GET['id'])) {
    $termin_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
    $pjesma_id = isset($_POST['pjesma_id']) ? (int)$_POST['pjesma_id'] : 0;
    $glas_gore = (isset($_POST['glas_gore']) && $_POST['glas_gore'] == '1') ? 1 : 0;
    // Provjeri je li korisnik već glasao za tu pjesmu u tom terminu
    $sql_check = "SELECT 1 FROM glasovanje WHERE terminEmitiranja_terminEmitiranja_id = $termin_id AND fk_korisnik_korisnik_id = $korisnik_id AND fk_pjesma_pjesma_id = $pjesma_id";
    $vec_glasao = $baza->select($sql_check);
    if (!$vec_glasao) {
        $sql_insert = "INSERT INTO glasovanje (terminEmitiranja_terminEmitiranja_id, fk_korisnik_korisnik_id, fk_pjesma_pjesma_id, datum_glasanja, glas_gore) VALUES ($termin_id, $korisnik_id, $pjesma_id, NOW(), $glas_gore)";
        $baza->upit($sql_insert);
        require_once 'klase/dnevnik.class.php';
        Dnevnik::zapisi(Dnevnik::RAD_S_BAZOM, "Korisnik je glasao za pjesmu ID $pjesma_id u terminu $termin_id (".($glas_gore?'like':'dislike').")", $sql_insert);
    }
}

if (isset($_GET['id'])) {
    $termin_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

    // Dohvati detalje o terminu emitiranja
    $sql_emitiranje = "SELECT t.nazivTermina, t.datum_pocetka, t.datum_zavrsetka, k.korisnicko_ime AS moderator
                       FROM terminEmitiranja t
                       JOIN korisnik k ON t.fk_korisnik_id = k.korisnik_id
                       WHERE t.terminEmitiranja_id = $termin_id";
    $rez_emitiranje = $baza->select($sql_emitiranje);
    if ($rez_emitiranje) {
        $emitiranje = $rez_emitiranje[0];
    }

    // Dohvati popis pjesama za taj termin, sortirano po broju LIKE glasova
    $sql_popis = "SELECT p.pjesma_id, p.naziv, p.izvodac, p.trajanje,
        (SELECT COUNT(*) FROM glasovanje g WHERE g.terminEmitiranja_terminEmitiranja_id = $termin_id AND g.fk_pjesma_pjesma_id = p.pjesma_id AND g.glas_gore = 1) AS broj_like
        FROM emitiranjePjesme ep
        JOIN pjesma p ON ep.fk_pjesma_pjesma_id = p.pjesma_id
        WHERE ep.fk_terminEmitiranja_terminEmitiranja_id = $termin_id
        ORDER BY broj_like DESC, ep.redoslijed ASC";
    $popis_pjesama = $baza->select($sql_popis);
}

?>

<main>
    <?php if ($emitiranje): ?>
        <h2><?php echo htmlspecialchars($emitiranje['nazivTermina']); ?></h2>
        <p><strong>Moderator:</strong> <?php echo htmlspecialchars($emitiranje['moderator']); ?></p>
        <p><strong>Vrijeme:</strong> <?php echo date('d.m.Y H:i', strtotime($emitiranje['datum_pocetka'])) . ' - ' . date('d.m.Y H:i', strtotime($emitiranje['datum_zavrsetka'])); ?></p>

        <hr>

        <h3>Popis pjesama (Playlist)</h3>
        <?php if ($popis_pjesama): ?>
            <table>
                <thead>
                    <tr>
                        <th>Izvođač</th>
                        <th>Naziv pjesme</th>
                        <th>Trajanje (min:sec)</th>
                        <th>LIKE glasova</th>
                        <?php if ($uloga == 2): ?><th>Glasaj</th><?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $ukupno_trajanje = 0;
                    foreach ($popis_pjesama as $pjesma): 
                        $ukupno_trajanje += $pjesma['trajanje'];
                        // Provjeri je li korisnik već glasao za ovu pjesmu u ovom terminu
                        $vec_glasao = false;
                        $glas_gore = null;
                        if ($uloga == 2 && $korisnik_id) {
                            $sql_check = "SELECT glas_gore FROM glasovanje WHERE terminEmitiranja_terminEmitiranja_id = $termin_id AND fk_korisnik_korisnik_id = $korisnik_id AND fk_pjesma_pjesma_id = " . (int)$pjesma['pjesma_id'];
                            $rez_check = $baza->select($sql_check);
                            if ($rez_check && isset($rez_check[0]['glas_gore'])) {
                                $vec_glasao = true;
                                $glas_gore = $rez_check[0]['glas_gore'];
                            }
                        }
                    ?>
                        <tr>
                            <td><?php echo htmlspecialchars($pjesma['izvodac']); ?></td>
                            <td><?php echo htmlspecialchars($pjesma['naziv']); ?></td>
                            <td><?php echo floor($pjesma['trajanje'] / 60) . ':' . str_pad($pjesma['trajanje'] % 60, 2, '0', STR_PAD_LEFT); ?></td>
                            <td><?php echo (int)($pjesma['broj_like'] ?? 0); ?></td>
                            <?php if ($uloga == 2): ?>
                            <td>
                                <?php if ($vec_glasao): ?>
                                    <span style="color:<?php echo $glas_gore ? 'green' : 'red'; ?>;font-weight:bold;">
                                        <?php echo $glas_gore ? 'Glasali ste: LIKE' : 'Glasali ste: DISLIKE'; ?>
                                    </span>
                                <?php else: ?>
                                    <form method="POST" style="display:inline;">
                                        <input type="hidden" name="pjesma_id" value="<?php echo $pjesma['pjesma_id']; ?>">
                                        <button type="submit" name="glasaj" value="1" name="glas_gore" style="color:green;font-weight:bold;">LIKE</button>
                                        <button type="submit" name="glasaj" value="1" name="glas_gore" style="color:red;font-weight:bold;" onclick="this.form.glas_gore.value=0;">DISLIKE</button>
                                        <input type="hidden" name="glas_gore" value="1">
                                    </form>
                                <?php endif; ?>
                            </td>
                            <?php endif; ?>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="2" style="text-align:right;">Ukupno trajanje:</th>
                        <th><?php echo floor($ukupno_trajanje / 60) . ':' . str_pad($ukupno_trajanje % 60, 2, '0', STR_PAD_LEFT); ?></th>
                        <?php if ($uloga == 2): ?><th></th><?php endif; ?>
                    </tr>
                </tfoot>
            </table>
        <?php else: ?>
            <p>Za ovo emitiranje još nije definiran popis pjesama.</p>
        <?php endif; ?>

    <?php else: ?>
        <h2>Greška</h2>
        <p class="poruka-greska">Emitiranje nije pronađeno. Molimo vratite se na <a href="popis_emitiranja.php">popis emitiranja</a>.</p>
    <?php endif; ?>
</main>

<?php
include 'predlosci/podnozje.php';
?>
