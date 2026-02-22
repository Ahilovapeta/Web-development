    <?php
    // popis_emitiranja.php

    $putanja_do_korijena = ".";
    $naslov_stranice = "Popis emitiranja";

    // Uključivanje potrebnih datoteka
    require_once 'klase/baza.class.php';
    require_once 'klase/dnevnik.class.php';
    include 'predlosci/zaglavlje.php';

    $baza = new Baza();

        // Pretraga i sortiranje
    $pojam = isset($_GET['pojam']) ? $baza->ocisti($_GET['pojam']) : '';
    $sort = isset($_GET['sort']) ? $baza->ocisti($_GET['sort']) : 'datum_pocetka';
    $smjer = (isset($_GET['smjer']) && $baza->ocisti($_GET['smjer']) === 'desc') ? 'desc' : 'asc';
    $dozvoljeni_sort = ['nazivTermina', 'moderator', 'datum_pocetka'];
    if (!in_array($sort, $dozvoljeni_sort)) $sort = 'datum_pocetka';
    if ($smjer !== 'desc') $smjer = 'asc';

    // PAGINACIJA
    $broj_redaka = 7;
    $rez_konf = $baza->select("SELECT trajanjeKolacica FROM konfiguracija WHERE konfiguracija_id = 1");
    if ($rez_konf && isset($rez_konf[0]['trajanjeKolacica']) && (int)$rez_konf[0]['trajanjeKolacica'] > 0) {
        $broj_redaka = (int)$rez_konf[0]['trajanjeKolacica'];
    }
    $stranica = isset($_GET['stranica']) ? max(1, (int)$_GET['stranica']) : 1;
    $offset = ($stranica - 1) * $broj_redaka;

    // Ukupan broj emitiranja (filtrirano)
    $sql_count = "SELECT COUNT(*) as ukupno FROM terminEmitiranja t JOIN korisnik k ON t.fk_korisnik_id = k.korisnik_id WHERE 1=1";
    if (!empty($pojam)) {
        $sql_count .= " AND (t.nazivTermina LIKE '%$pojam%' OR k.korisnicko_ime LIKE '%$pojam%')";
    }
    $rez_count = $baza->select($sql_count);
    $ukupno = $rez_count ? (int)$rez_count[0]['ukupno'] : 0;
    $ukupno_stranica = ($ukupno > 0) ? ceil($ukupno / $broj_redaka) : 1;

    // Dohvaćanje emitiranja s LIMIT/OFFSET (filtrirano i sortirano)
    $sql = "SELECT 
                t.terminEmitiranja_id,
                t.nazivTermina,
                t.datum_pocetka,
                t.datum_zavrsetka,
                k.korisnicko_ime AS moderator
            FROM terminEmitiranja t
            JOIN korisnik k ON t.fk_korisnik_id = k.korisnik_id
            WHERE 1=1";
    if (!empty($pojam)) {
        $sql .= " AND (t.nazivTermina LIKE '%$pojam%' OR k.korisnicko_ime LIKE '%$pojam%')";
    }
    $sql .= " ORDER BY $sort $smjer LIMIT $broj_redaka OFFSET $offset";

    $emitiranja = $baza->select($sql);
    $sada = Dnevnik::dohvatiVirtualnoVrijeme();
    ?>

    <main>
        <h2>Popis Svih Emitiranja</h2>
        <p>Ovdje možete vidjeti raspored nadolazećih i arhivu prošlih emitiranja.</p>

        <form method="GET" action="popis_emitiranja.php" style="margin-bottom: 20px;">
            <label for="pojam">Pretraži po nazivu ili moderatoru:</label>
            <input type="text" name="pojam" id="pojam" value="<?php echo htmlspecialchars($pojam); ?>">
            <button type="submit">Filtriraj</button>
        </form>

        <h3>Nadolazeća emitiranja</h3>
        <table>
            <thead>
                <tr>
                    <th><a href="?pojam=<?php echo urlencode($pojam); ?>&sort=nazivTermina&smjer=<?php echo ($sort=='nazivTermina'&&$smjer=='asc')?'desc':'asc'; ?>">Naziv<?php if($sort=='nazivTermina') echo $smjer=='asc'?' ▲':' ▼'; ?></a></th>
                    <th>Opis</th>
                    <th><a href="?pojam=<?php echo urlencode($pojam); ?>&sort=moderator&smjer=<?php echo ($sort=='moderator'&&$smjer=='asc')?'desc':'asc'; ?>">Moderator<?php if($sort=='moderator') echo $smjer=='asc'?' ▲':' ▼'; ?></a></th>
                    <th><a href="?pojam=<?php echo urlencode($pojam); ?>&sort=datum_pocetka&smjer=<?php echo ($sort=='datum_pocetka'&&$smjer=='asc')?'desc':'asc'; ?>">Datum i vrijeme početka<?php if($sort=='datum_pocetka') echo $smjer=='asc'?' ▲':' ▼'; ?></a></th>
                    <th>Detalji</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $ima_nadolazecih = false;
                if ($emitiranja) {
                    foreach ($emitiranja as $emitiranje) {
                        $vrijeme_emitiranja = new DateTime($emitiranje['datum_pocetka']);
                        if ($vrijeme_emitiranja >= $sada) {
                            $ima_nadolazecih = true;
                            echo "<tr>";
                            echo "<td>" . htmlspecialchars($emitiranje['nazivTermina']) . "</td>";
                            echo "<td>" . htmlspecialchars('N/A') . "</td>";
                            echo "<td>" . htmlspecialchars($emitiranje['moderator']) . "</td>";
                            echo "<td>" . date('d.m.Y H:i', $vrijeme_emitiranja->getTimestamp()) . "</td>";
                            echo "<td><a href='emitiranje_detalji.php?id=" . $emitiranje['terminEmitiranja_id'] . "' class='gumb'>Pogledaj</a></td>";
                            echo "</tr>";
                        }
                    }
                }
                if (!$ima_nadolazecih) {
                    echo "<tr><td colspan='5'>Trenutno nema nadolazećih emitiranja.</td></tr>";
                }
                ?>
            </tbody>
        </table>
        
        <hr style="margin: 40px 0;">

        <h3>Prošla emitiranja</h3>
        <table>
            <thead>
                <tr>
                    <th><a href="?pojam=<?php echo urlencode($pojam); ?>&sort=nazivTermina&smjer=<?php echo ($sort=='nazivTermina'&&$smjer=='asc')?'desc':'asc'; ?>">Naziv<?php if($sort=='nazivTermina') echo $smjer=='asc'?' ▲':' ▼'; ?></a></th>
                    <th>Opis</th>
                    <th><a href="?pojam=<?php echo urlencode($pojam); ?>&sort=moderator&smjer=<?php echo ($sort=='moderator'&&$smjer=='asc')?'desc':'asc'; ?>">Moderator<?php if($sort=='moderator') echo $smjer=='asc'?' ▲':' ▼'; ?></a></th>
                    <th><a href="?pojam=<?php echo urlencode($pojam); ?>&sort=datum_pocetka&smjer=<?php echo ($sort=='datum_pocetka'&&$smjer=='asc')?'desc':'asc'; ?>">Datum i vrijeme početka<?php if($sort=='datum_pocetka') echo $smjer=='asc'?' ▲':' ▼'; ?></a></th>
                    <th>Detalji</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $ima_proslih = false;
                if ($emitiranja) {
                    foreach ($emitiranja as $emitiranje) {
                        $vrijeme_emitiranja = new DateTime($emitiranje['datum_pocetka']);
                        if ($vrijeme_emitiranja < $sada) {
                            $ima_proslih = true;
                            echo "<tr>";
                            echo "<td>" . htmlspecialchars($emitiranje['nazivTermina']) . "</td>";
                            echo "<td>" . htmlspecialchars('N/A') . "</td>";
                            echo "<td>" . htmlspecialchars($emitiranje['moderator']) . "</td>";
                            echo "<td>" . date('d.m.Y H:i', $vrijeme_emitiranja->getTimestamp()) . "</td>";
                            echo "<td><a href='emitiranje_detalji.php?id=" . $emitiranje['terminEmitiranja_id'] . "' class='gumb'>Pogledaj</a></td>";
                            echo "</tr>";
                        }
                    }
                }
                if (!$ima_proslih) {
                    echo "<tr><td colspan='5'>Nema prošlih emitiranja u arhivi.</td></tr>";
                }
                ?>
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
