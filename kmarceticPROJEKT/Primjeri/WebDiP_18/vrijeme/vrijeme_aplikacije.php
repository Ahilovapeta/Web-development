<?php
$url = "http://barka.foi.hr/WebDiP/pomak_vremena/pomak.php?format=xml";

if (!($fp = fopen($url, 'r'))) {
    echo "Problem: nije moguće otvoriti url: " . $url;
    exit;
}

// XML data
$xml_string = fread($fp, 10000);
fclose($fp);

// create a DOM object from the XML data
$domdoc = new DOMDocument;
$domdoc->loadXML($xml_string);

$params = $domdoc->getElementsByTagName('brojSati');
$sati = 0;

if ($params != NULL) {
    $sati = $params->item(0)->nodeValue;
}
?>
<!DOCTYPE html>
<html>
    <head>
        <title>Virtualno vrijeme sustava</title>
        <meta charset="utf-8">
    </head>
    <?php
    $vrijeme_servera = time();
    $vrijeme_sustava = $vrijeme_servera + ($sati * 60 * 60);
    echo "Stvarno vrijeme servera: " . date('d.m.Y H:i:s', $vrijeme_servera) . "<br>";
    echo "Virtualno vrijeme sustava: " . date('d.m.Y H:i:s', $vrijeme_sustava) . "<br>";
    ?>
</body>
</html>