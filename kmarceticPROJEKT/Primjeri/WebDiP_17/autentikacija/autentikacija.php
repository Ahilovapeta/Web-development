<?php
function autentikacija($user, $pass)
{
	$result = -1;

        require("bazaPodataka.php");
        $dbc = mysqli_connect($server, $korisnik, $lozinka, $baza);
        if (!$dbc) {
            echo "Problem kod povezivanja na bazu podataka!";
            exit;
        }
        
        mysqli_set_charset($dbc, $znakovi);

	$sql = "select prezime, ime, lozinka FROM POLAZNICI where maticni_broj = '$user'";
	$rs = mysqli_query($dbc, $sql);
	if(! $rs) {
		echo "Problem kod upita na bazu podataka!";
		exit;
	}

	$broj = mysqli_num_rows($rs);
	
	if($broj == 1) {
		list($prezime, $ime, $lozinka) = mysqli_fetch_array($rs);
	
		if($lozinka == $pass) {
			$result = 1;
		}
		else {
			$result = 0;
		}		
	}
	else {
		$result = -1;
	}

	mysqli_close($dbc);
	
	return $result;
}
?>
