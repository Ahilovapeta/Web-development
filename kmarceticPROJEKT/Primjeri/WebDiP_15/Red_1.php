<?php
class Red
{
	public $broj = 0;
	public $elementi = array();
	
	function __construct() {
		$this->broj = 0;
		$this->elementi = array();
	}
	
	function __destruct() {
		print "<br><b>Brišem elemente reda!</b><br>";
		while ($this->broj != 0) {
			print $this->uzmi() . "<br>";
		}
	}
	
	function broj() {
		return $this->broj;		
	}

	function dodaj($noviElement) {
		$this->elementi[] = $noviElement;
		$this->broj++;
	}
	
	function uzmi() {
		if($this->broj == 0) {
			return null;
		}
		$odlazi = array_shift($this->elementi);
		$this->broj--;
		return $odlazi;		
	}	

	function elementi() {
		return $this->elementi;
	}	
}
?>
