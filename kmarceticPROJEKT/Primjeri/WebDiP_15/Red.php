<?php
class Red
{
	public $broj = 0;
	public $elementi = array();
	
	function Red() {
		$this->broj = 0;
		$this->elementi = array();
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
