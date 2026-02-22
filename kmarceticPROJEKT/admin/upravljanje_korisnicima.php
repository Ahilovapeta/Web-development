<?php
// admin/upravljanje_korisnicima.php

$putanja_do_korijena = "..";
$naslov_stranice = "Upravljanje korisnicima";

// Uključivanje potrebnih datoteka i provjera autorizacije
require_once '../klase/baza.class.php';
require_once '../klase/dnevnik.class.php';

include_once 'autorizacija.php'; // Osigurava da je samo admin (uloga_id = 4)

$baza = new Baza();
$poruka = "";

// --- OBRADA POST ZAHTJEVA (Ažuriranje, Kreiranje, Blokiranje) ---

// Ažuriranje postojećeg korisnika
if (isset($_POST['azuriraj_korisnika'])) {
    $korisnik_id = $_POST['korisnik_id'];
    $ime = $baza->ocisti($_POST['ime']);
    $prezime = $baza->ocisti($_POST['prezime']);
    $uloga_id = $baza->ocisti($_POST['uloga_id']);
    
    $sql_update = "UPDATE korisnik SET ime = '$ime', prezime = '$prezime', uloga_id = $uloga_id WHERE korisnik_id = $korisnik_id";
    $baza->upit($sql_update);
    Dnevnik::zapisi(Dnevnik::RAD_S_BAZOM, "Administrator je ažurirao korisnika ID: $korisnik_id", $sql_update);
    $poruka = "Korisnik uspješno ažuriran.";
}

// Blokiranje/Odblokiranje korisnika
if (isset($_GET['akcija']) && isset($_GET['id'])) {
    $korisnik_id = $baza->ocisti($_GET['id']);
    $akcija = $_GET['akcija'];
    $novi_status = ($akcija === 'blokiraj') ? 'blokiran' : 'aktivan';
    
    $sql_status = "UPDATE korisnik SET status = '$novi_status', brojNeuspjesnihPrijava = 0 WHERE korisnik_id = $korisnik_id";
    $baza->upit($sql_status);
    Dnevnik::zapisi(Dnevnik::RAD_S_BAZOM, "Administrator je promijenio status korisnika ID: $korisnik_id u '$novi_status'", $sql_status);
    header("Location: upravljanje_korisnicima.php"); // Preusmjeri da se izbjegne ponavljanje akcije
    exit();
}


// --- DOHVAĆANJE PODATAKA ZA PRIKAZ ---
// PAGINACIJA
$broj_redaka = 7;
$rez_konf = $baza->select("SELECT trajanjeKolacica FROM konfiguracija WHERE konfiguracija_id = 1");
if ($rez_konf && isset($rez_konf[0]['trajanjeKolacica']) && (int)$rez_konf[0]['trajanjeKolacica'] > 0) {
    $broj_redaka = (int)$rez_konf[0]['trajanjeKolacica'];
}
$stranica = isset($_GET['stranica']) ? max(1, (int)$_GET['stranica']) : 1;
$offset = ($stranica - 1) * $broj_redaka;

// Ukupan broj korisnika
$sql_count = "SELECT COUNT(*) as ukupno FROM korisnik";
$rez_count = $baza->select($sql_count);
$ukupno = $rez_count ? (int)$rez_count[0]['ukupno'] : 0;
$ukupno_stranica = ($ukupno > 0) ? ceil($ukupno / $broj_redaka) : 1;

$sql_korisnici = "SELECT k.korisnik_id, k.ime, k.prezime, k.korisnicko_ime, k.email, k.status, u.naziv AS uloga_naziv 
                  FROM korisnik k 
                  JOIN uloga u ON k.uloga_id = u.uloga_id
                  LIMIT $broj_redaka OFFSET $offset";
$korisnici = $baza->select($sql_korisnici);

$sql_uloge = "SELECT * FROM uloga";
$uloge = $baza->select($sql_uloge);


// Uključivanje zaglavlja
include '../predlosci/zaglavlje.php';
?>

<main>
    <h2>Administracija korisnika</h2>
    
    <?php if (!empty($poruka)) echo "<p class='poruka-uspjeh'>$poruka</p>"; ?>

    <h3>Popis svih korisnika</h3>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Ime i Prezime</th>
                <th>Korisničko ime</th>
                <th>Email</th>
                <th>Uloga</th>
                <th>Status</th>
                <th>Akcije</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($korisnici as $korisnik): ?>
                <tr>
                    <td><?php echo $korisnik['korisnik_id']; ?></td>
                    <td><?php echo htmlspecialchars($korisnik['ime'] . ' ' . $korisnik['prezime']); ?></td>
                    <td><?php echo htmlspecialchars($korisnik['korisnicko_ime']); ?></td>
                    <td><?php echo htmlspecialchars($korisnik['email']); ?></td>
                    <td><?php echo htmlspecialchars($korisnik['uloga_naziv']); ?></td>
                    <td><?php echo htmlspecialchars($korisnik['status']); ?></td>
                    <td>
                        <!-- Gumb za uređivanje otvara formu ispod -->
                        <button onclick="urediKorisnika(<?php echo htmlspecialchars(json_encode($korisnik)); ?>)">Uredi</button>
                        
                        <?php if ($korisnik['status'] === 'blokiran'): ?>
                            <a href="upravljanje_korisnicima.php?akcija=odblokiraj&id=<?php echo $korisnik['korisnik_id']; ?>" class="gumb">Odblokiraj</a>
                        <?php else: ?>
                            <a href="upravljanje_korisnicima.php?akcija=blokiraj&id=<?php echo $korisnik['korisnik_id']; ?>" class="gumb">Blokiraj</a>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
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

    <hr style="margin: 40px 0;">

    <div id="forma-container">
        <h3>Uređivanje korisnika</h3>
        <form id="forma-uredi" method="POST" action="upravljanje_korisnicima.php">
            <input type="hidden" id="uredi_korisnik_id" name="korisnik_id">
            
            <label for="uredi_ime">Ime:</label>
            <input type="text" id="uredi_ime" name="ime" required>
            
            <label for="uredi_prezime">Prezime:</label>
            <input type="text" id="uredi_prezime" name="prezime" required>
            
            <label for="uredi_uloga">Uloga:</label>
            <select id="uredi_uloga" name="uloga_id" required>
                <?php foreach ($uloge as $uloga): ?>
                    <option value="<?php echo $uloga['uloga_id']; ?>"><?php echo htmlspecialchars($uloga['naziv']); ?></option>
                <?php endforeach; ?>
            </select>
            
            <p><strong>Korisničko ime i email se ne mogu mijenjati.</strong></p>
            
            <button type="submit" name="azuriraj_korisnika" class="gumb">Spremi promjene</button>
            <button type="button" onclick="sakrijFormu()" class="gumb">Odustani</button>
        </form>
    </div>

</main>

<script>
    const formaContainer = document.getElementById('forma-container');
    formaContainer.style.display = 'none'; // Sakrij formu inicijalno

    function urediKorisnika(korisnik) {
        formaContainer.style.display = 'block';
        document.getElementById('uredi_korisnik_id').value = korisnik.korisnik_id;
        document.getElementById('uredi_ime').value = korisnik.ime;
        document.getElementById('uredi_prezime').value = korisnik.prezime;
        
        // Postavi odabranu ulogu
        const selectUloga = document.getElementById('uredi_uloga');
        for (let i = 0; i < selectUloga.options.length; i++) {
            if (selectUloga.options[i].text === korisnik.uloga_naziv) {
                selectUloga.selectedIndex = i;
                break;
            }
        }
        
        // Pomiče pogled na formu
        formaContainer.scrollIntoView({ behavior: 'smooth' });
    }

    function sakrijFormu() {
        formaContainer.style.display = 'none';
    }
</script>

<?php
// Uključivanje podnožja
include '../predlosci/podnozje.php';
?>
