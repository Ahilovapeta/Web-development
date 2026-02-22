<?php
require("XMLConfig.php"); 
include "class.bargraph.php";
	
$conf_dat = "config.xml";
$config = new XMLconfig($conf_dat);
$config->loadConfig();

$serverBP = $config->getElement('serverBP');
$korisnikBP = $config->getElement('korisnikBP');
$lozinkaBP = $config->getElement('lozinkaBP');
$nazivBP = $config->getElement('nazivBP');

$s = mysql_connect($serverBP, $korisnikBP, $lozinkaBP); 
$d = mysql_select_db($nazivBP, $s); 

$rs = mysql_query("select count(*) as broj, Continent from country group by Continent");
while(list($broj, $continent) = mysql_fetch_array($rs)) {
	$podaci[$continent] = $broj;
}
mysql_close($s);
		
$g = new BarGraph();
$g->SetGraphAreaHeight(150);
$g->SetGraphPadding(20, 30, 20, 15);
$g->SetBarData($podaci);
$g->SetGraphTitle("Broj zemalja po kontinentima");

$g->DrawGraph();	
?> 
