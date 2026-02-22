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
<tr><td><b>Zemlja</b></td><td><b>Kontinent</b></td></tr>
<?php
	$rs = mysql_query("select name, population from city");
	while(list($name, $continent) = mysql_fetch_array($rs)) {
		echo "<tr><td>$name</td><td>$continent</td></tr>\n";
	}
		mysql_close($s);
?> 
</table>
</body> 
</html>
