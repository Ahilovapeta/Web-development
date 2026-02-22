<?php
// pjesma.php
$putanja_do_korijena = ".";
$naslov_stranice = "Detalji pjesme";
require_once 'klase/baza.class.php';
include 'predlosci/zaglavlje.php';

$baza = new Baza();
$pjesma_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$pjesma = null;
if ($pjesma_id > 0) {
    $sql = "SELECT p.*, k.naziv AS kategorija, k.kategorijaPjesme_id FROM pjesma p JOIN kategorijaPjesme k ON p.fk_kategorijaPjesme_id = k.kategorijaPjesme_id WHERE p.pjesma_id = $pjesma_id";
    $rez = $baza->select($sql);
    if ($rez) $pjesma = $rez[0];
}
?>
<main>
<?php if ($pjesma): ?>
    <h2><?php echo htmlspecialchars($pjesma['naziv']); ?></h2>
    <p><strong>Izvođač:</strong> <?php echo htmlspecialchars($pjesma['izvodac']); ?></p>
    <p><strong>Kategorija:</strong> <a href="kategorija.php?id=<?php echo $pjesma['kategorijaPjesme_id']; ?>"><?php echo htmlspecialchars($pjesma['kategorija']); ?></a></p>
    <p><strong>Trajanje:</strong> <?php echo floor($pjesma['trajanje']/60) . ':' . str_pad($pjesma['trajanje']%60, 2, '0', STR_PAD_LEFT); ?></p>
    <?php if (!empty($pjesma['zvuk_url'])): ?>
        <audio controls src="<?php echo htmlspecialchars($pjesma['zvuk_url']); ?>">Vaš preglednik ne podržava audio element.</audio>
    <?php endif; ?>
    <?php if (!empty($pjesma['opis'])): ?>
        <p><strong>Opis:</strong> <?php echo htmlspecialchars($pjesma['opis']); ?></p>
    <?php endif; ?>
<?php else: ?>
    <p>Pjesma nije pronađena.</p>
<?php endif; ?>
</main>
<?php include 'predlosci/podnozje.php'; ?>
