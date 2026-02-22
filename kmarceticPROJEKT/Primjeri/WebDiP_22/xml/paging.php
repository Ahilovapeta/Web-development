<!DOCTYPE html>
<html>
<body>
<?php
require("class.recnav.php"); 
require("XMLConfig.php"); 

$conf_dat = "config.xml";
$config = new XMLconfig($conf_dat);
$config->loadConfig();

$serverBP = $config->getElement('serverBP');
$korisnikBP = $config->getElement('korisnikBP');
$lozinkaBP = $config->getElement('lozinkaBP');
$nazivBP = $config->getElement('nazivBP');

$page = 1;

if(isset($_GET["page"])) {
	$page = $_GET["page"]; 
}

$s = mysql_connect($serverBP, $korisnikBP, $lozinkaBP); 
$d = mysql_select_db($nazivBP, $s); 

$r = new RecNav($s, "SELECT name, continent from country", "", "", "", 0); 

echo $r->ShowRecs($page); 
?> 
</body> 
</html>
