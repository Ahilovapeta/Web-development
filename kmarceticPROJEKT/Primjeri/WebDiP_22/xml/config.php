<!DOCTYPE html>
<html>
<body>
<?php 
require("XMLConfig.php"); 

$conf_dat = "config.xml";

if($_SERVER["REQUEST_METHOD"] == "GET") {

  $config = new XMLconfig($conf_dat);
	$config->loadConfig();

	$serverBP = $config->getElement('serverBP');
	$korisnikBP = $config->getElement('korisnikBP');
	$lozinkaBP = $config->getElement('lozinkaBP');
	$nazivBP = $config->getElement('nazivBP');
	$errorRep = $config->getElement('errorRep');
	$nazivApl = $config->getElement('nazivApl');
	$urlApl = $config->getElement('urlApl');
?>
<form action="config.php" method="post">
<table border="0">
<tr><td>Server BP:</td><td><input name="serverBP" size="30" value="<?php echo $serverBP; ?>"></td></tr>
<tr><td>Korisnik BP:</td><td><input name="korisnikBP" size="20" value="<?php echo $korisnikBP; ?>"></td></tr>
<tr><td>Lozinka BP:</td><td><input name="lozinkaBP" size="20" value="<?php echo $lozinkaBP; ?>"></td></tr>
<tr><td>Naziv BP:</td><td><input name="nazivBP" size="20" value="<?php echo $nazivBP; ?>"></td></tr>
<tr><td>Razina pogreške:</td><td><input name="errorRep" size="4" value="<?php echo $errorRep; ?>"></td></tr>
<tr><td>Naslov aplikacije:</td><td><input name="nazivApl" size="30" value="<?php echo $nazivApl; ?>"></td></tr>
<tr><td>URL aplikacije:</td><td><input name="urlApl" size="40" value="<?php echo $urlApl; ?>"></td></tr>
<tr><td><input type="submit" value=" Upiši "></td></tr>
</table>
<?php
	} else {

	$serverBP = $_POST["serverBP"];
	$korisnikBP = $_POST["korisnikBP"];
	$lozinkaBP = $_POST["lozinkaBP"];
	$nazivBP = $_POST["nazivBP"];
	$errorRep = $_POST["errorRep"];
	$nazivApl = $_POST["nazivApl"];
	$urlApl = $_POST["urlApl"];
	
	$config = new XMLconfig;

	$config->addElement("serverBP", $serverBP);
	$config->addElement("korisnikBP", $korisnikBP);
	$config->addElement("lozinkaBP", $lozinkaBP);
	$config->addElement("nazivBP", $nazivBP);
	$config->addElement("errorRep", $errorRep);
	$config->addElement("nazivApl", $nazivApl);
	$config->addElement("urlApl", $urlApl);

  $config->saveConfig($conf_dat); 
?>	
<a href="<?php echo $_SERVER["SCRIPT_NAME"]; ?>">Pregled konfiguracijskih podataka</a>
<?php
	}
?>	
</body>
</html>