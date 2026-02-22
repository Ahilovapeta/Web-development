<?php
// kategorija.php
$putanja_do_korijena = ".";
$naslov_stranice = "Detalji kategorije pjesme";
require_once 'klase/baza.class.php';
include 'predlosci/zaglavlje.php';

$baza = new Baza();
$kategorija_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$kategorija = null;
$pjesme = [];
if ($kategorija_id > 0) {
    $sql = "SELECT * FROM kategorijaPjesme WHERE kategorijaPjesme_id = $kategorija_id";
    $rez = $baza->select($sql);
    if ($rez) $kategorija = $rez[0];
    $sql_pjesme = "SELECT pjesma_id, naziv, izvodac FROM pjesma WHERE fk_kategorijaPjesme_id = $kategorija_id ORDER BY izvodac, naziv";
    $pjesme = $baza->select($sql_pjesme);
}
?>
<main>
<?php if ($kategorija): ?>
    <h2><?php echo htmlspecialchars($kategorija['naziv']); ?></h2>
    <?php if (!empty($kategorija['opis'])): ?><p><strong>Opis:</strong> <?php echo htmlspecialchars($kategorija['opis']); ?></p><?php endif; ?>
    <?php if (!empty($kategorija['prijevod'])): ?><p><strong>Prijevod:</strong> <?php echo htmlspecialchars($kategorija['prijevod']); ?></p><?php endif; ?>
    <h3>Pjesme u ovoj kategoriji:</h3>
    <ul>
        <?php if ($pjesme): foreach ($pjesme as $p): ?>
            <li><a href="pjesma.php?id=<?php echo $p['pjesma_id']; ?>"><?php echo htmlspecialchars($p['izvodac'] . ' - ' . $p['naziv']); ?></a></li>
        <?php endforeach; else: ?>
            <li>Nema pjesama u ovoj kategoriji.</li>
        <?php endif; ?>
    </ul>
<?php else: ?>
    <p>Kategorija nije pronađena.</p>
<?php endif; ?>
</main>
<?php include 'predlosci/podnozje.php'; ?>
