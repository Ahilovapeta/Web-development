<?php
$url = "http://localhost/PHP_Primjeri/xml/elementi_4.php";

if(! ($fp = fopen($url,'r'))) {
  echo "Problem: nije moguæe otvoriti url: " . $url;
  exit;
}

// XML data
$xml_string = fread($fp, 10000);
fclose($fp);
$xml_proc = new DomDocument;
$xml_proc->loadXML($xml_string);

$xsl = new DomDocument;
$xsl->load('elementi_5.xsl') or die('Problem kod otvaranja xsl datoteke');
$proc = new xsltprocessor;
$proc->importStyleSheet($xsl);
echo $proc->transformToXML($xml_proc);
?> 
