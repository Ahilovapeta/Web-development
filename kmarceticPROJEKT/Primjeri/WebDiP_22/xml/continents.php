<!DOCTYPE html>
<html>
<body>
<?php
require("XMLConfig.php"); 
	
$conf_dat = "config.xml";
$config = new XMLconfig($conf_dat);
$config->loadConfig();

$serverBP = $config->getElement('serverBP');
$korisnikBP = $config->getElement('korisnikBP');
$lozinkaBP = $config->getElement('lozinkaBP');
$nazivBP = $config->getElement('nazivBP');

$s = mysql_connect($serverBP, $korisnikBP, $lozinkaBP); 
$d = mysql_select_db($nazivBP, $s); 

?>
<table border="1">
<tr><td><b>Kontinent</b></td><td><b>Broj zamalja</b></td></tr>
<?php
	$rs = mysql_query("select count(*) as broj, Continent from country group by Continent");
	while(list($broj, $continent) = mysql_fetch_array($rs)) {
		echo "<tr><td>$broj</td><td>$continent</td></tr>\n";
		$podaci[$continent] = $broj;
	}
	mysql_close($s);
?> 
</table>
<a href="continentsBars.php">Statistika</a>
</body> 
</html>
