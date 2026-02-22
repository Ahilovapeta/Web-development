<?php
$dbc = mysqli_connect("localhost", "WebDiP2013", "FOI", "PzaWeb");
if (!$dbc) {
    echo "Problem kod povezivanja na bazu podataka!";
    exit;
}

mysqli_set_charset($dbc, "utf-8");

$query = 'SELECT studij, sifra, katedra, naziv ' .
        'FROM kolegiji ORDER BY studij, naziv';

$odgovor = array();
$result = mysqli_query($dbc, $query);
if (mysqli_num_rows($result)) {
    while ($row = mysqli_fetch_row($result)) {
        $redak["studij"] = $row[0];
        $redak["sifra"] = $row[1];
        $redak["naziv"] = $row[3];
        $odgovor[] = $redak;
    }
}
mysqli_close($dbc);
header("Content-Type: application/json");
print json_encode($odgovor);
?>