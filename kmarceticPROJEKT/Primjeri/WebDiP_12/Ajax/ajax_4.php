<?php
$dbc = mysqli_connect("localhost", "WebDiP2013", "FOI", "PzaWeb");
if (!$dbc) {
    echo "Problem kod povezivanja na bazu podataka!";
    exit;
}

mysqli_set_charset($dbc, "utf-8");

$output = '<?xml version="1.0" encoding="utf-8" standalone="yes"?>' . "\n";
$output .= '<kolegiji>' . "\n";

$query = 'SELECT studij, sifra, katedra, naziv ' .
        'FROM kolegiji ORDER BY studij, naziv';

$result = mysqli_query($dbc, $query);
if (mysqli_num_rows($result)) {
    ob_start();
    header("Content-Type: text/xml");
    print $output;

    while ($row = mysqli_fetch_row($result)) {
        $output = '<name studij="' . $row[0] . '" sifra="' . $row[1] . '">' . $row[3] . '</name>' . "\n";
        print $output;
    }
    $output = '</kolegiji>';
    print $output;
}
mysqli_close($dbc);
?>
