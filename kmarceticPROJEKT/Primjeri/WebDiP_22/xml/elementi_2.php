<?php
$xml = new DomDocument; 
$xml->load('elementi.xml');

$xsl = new DomDocument;

$xsl_file = 'elementi_2.xsl';

if(isset($_GET['xsl'])) {
  $xsl_file = $_GET['xsl'];
}

$xsl->load($xsl_file) or die("Problem kod uèitavanja xsl datoteke");

$proc = new xsltprocessor;
$proc->importStyleSheet($xsl); 
echo $proc->transformToXML($xml); 
?> 
