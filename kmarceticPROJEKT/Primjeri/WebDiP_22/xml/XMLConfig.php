<?php 

class XMLconfig {

	private $domdoc;
	private $root;
	private $conf_dat;
	
	function XMLconfig($dat = "") {
		if($dat == "") {
			$this->domdoc = new DOMDocument("1.0");
			$this->root = $this->domdoc->createElement("config");
			$this->root = $this->domdoc->appendChild($this->root);
		} else {
			$this->domdoc = new DOMDocument;
			$this->conf_dat = $dat;
		}
	}
	
	function loadConfig() {
	  if(! ($fp = fopen($this->conf_dat,'r'))) {
			echo "Problem: nije moguæe èitati datoteku: " . $this->conf_dat;
			exit;
		}

		$xml_string = fread($fp, filesize($this->conf_dat));
		fclose($fp);

		$this->domdoc->loadXML($xml_string);
	}
	
	function saveConfig($conf_dat) {
		if(! ($fp = fopen($conf_dat,'w'))) {
			echo "Problem: nije moguæe pisati u datoteku: " . $conf_dat;
			exit;
		}
	
		fwrite($fp, $this->domdoc->saveXML()); 
		fclose($fp);
	}
	
	function getElement($element) {
		return $this->domdoc->getElementsByTagName($element)->item(0)->nodeValue;
	}

	function addElement($kljuc, $vrijednost) {
		$_kljuc = $this->domdoc->createElement($kljuc);
		$_kljuc = $this->root->appendChild($_kljuc);
		$text = $this->domdoc->createTextNode($vrijednost);
		$text = $_kljuc->appendChild($text);
	}
}
?>	
