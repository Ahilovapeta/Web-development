<?php
$xml = new DomDocument; 
$xml->load('elementi.xml');

$xsl = new DomDocument;
$xsl->load('elementi_1.xsl');

$proc = new xsltprocessor;
$proc->importStyleSheet($xsl); 
echo $proc->transformToXML($xml); 
?> 
