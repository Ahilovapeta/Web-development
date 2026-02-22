<?php
$xml = new DomDocument; 
$xml->load('elementi.xml') or die('Problem kod otvaranja xml datoteke');

$xml_proc = new DomDocument;
$xml_root = $xml_proc->createElement('teski_atomi');
$xml_root = $xml_proc->appendChild($xml_root);
$atoms = $xml->getElementsByTagName('ATOM');

foreach ($atoms as $atom) {
  $weightNode = $atom->getElementsByTagName('ATOMIC_WEIGHT');
  $weight = $weightNode->item(0)->nodeValue;
  if($weight > 200) {
    $name = $atom->getElementsByTagName('NAME')->item(0)->nodeValue;
    $symbol = $atom->getElementsByTagName('SYMBOL')->item(0)->nodeValue;
    $xml_elem = $xml_proc->createElement('atom');
    $xml_elem = $xml_root->appendChild($xml_elem);
    $xml_elem->setAttribute('name', $name);
    $xml_elem->setAttribute('symbol', $symbol);
    $xml_elem->setAttribute('atomic_weight', $weight);
  }
}
header("Content-type: text/xml"); 
echo $xml_proc->saveXML(); 
?> 
