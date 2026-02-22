<?php include('Red.php');
 
class Stog extends Red
{
	function dodaj($noviElement) {
		array_unshift($this->elementi, $noviElement);
		$this->broj++;
	}
	
	function uzmi() {
		if($this->broj == 0) {
			return null;
		}
		$odlazi = array_pop($this->elementi);
		$this->broj--;
		return $odlazi;		
	}	
}
?>