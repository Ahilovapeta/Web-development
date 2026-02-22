<?php
// moderator/upravljanje_zahtjevima_json.php
header('Content-Type: application/json');
require_once '../klase/baza.class.php';
require_once '../klase/dnevnik.class.php';
include_once 'autorizacija.php';

$baza = new Baza();

// Filtri i parametri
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

$where = 'WHERE 1=1';
if (!empty($filter_korisnik)) {
    $where .= " AND k.korisnicko_ime LIKE '%$filter_korisnik%'";
}
if (!empty($filter_status)) {
    $where .= " AND z.status = '$filter_status'";
}

// Ukupan broj zahtjeva
$sql_count = "SELECT COUNT(*) as ukupno FROM zahtjev_za_pjesmu z JOIN korisnik k ON z.korisnik_id = k.korisnik_id $where";
$rez_count = $baza->select($sql_count);
$ukupno = $rez_count ? (int)$rez_count[0]['ukupno'] : 0;
$ukupno_stranica = ($ukupno > 0) ? ceil($ukupno / $broj_redaka) : 1;

$dozvoljeni_sort = ['datum_vrijeme_zahtjeva', 'korisnicko_ime', 'status'];
if (!in_array($sort, $dozvoljeni_sort)) $sort = 'datum_vrijeme_zahtjeva';

$sql = "SELECT z.zahtjev_id, z.status, z.datum_vrijeme_zahtjeva, z.datum_odluke, k.korisnicko_ime, p.naziv AS naziv_pjesme, p.izvodac, e.naziv AS naziv_emitiranja FROM zahtjev_za_pjesmu z JOIN korisnik k ON z.korisnik_id = k.korisnik_id JOIN pjesma p ON z.pjesma_id = p.pjesma_id JOIN emitiranje e ON z.emitiranje_id = e.emitiranje_id $where ORDER BY $sort $smjer LIMIT $broj_redaka OFFSET $offset";
$zahtjevi = $baza->select($sql);

// Formatiraj podatke
$podaci = [];
if ($zahtjevi) {
    foreach ($zahtjevi as $z) {
        $podaci[] = [
            'zahtjev_id' => (int)$z['zahtjev_id'],
            'status' => $z['status'],
            'datum_vrijeme_zahtjeva' => $z['datum_vrijeme_zahtjeva'],
            'datum_odluke' => $z['datum_odluke'],
            'korisnicko_ime' => $z['korisnicko_ime'],
            'naziv_pjesme' => $z['naziv_pjesme'],
            'izvodac' => $z['izvodac'],
            'naziv_emitiranja' => $z['naziv_emitiranja']
        ];
    }
}

// Odgovor
$response = [
    'zahtjevi' => $podaci,
    'ukupno' => $ukupno,
    'ukupno_stranica' => $ukupno_stranica,
    'stranica' => $stranica,
    'broj_redaka' => $broj_redaka
];
echo json_encode($response);
