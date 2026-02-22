<?php
function izbornik_polaznici($dbc) {
	$sql = "select prezime, ime, maticni_broj FROM POLAZNICI order by prezime, ime";
	$rs = mysqli_query($dbc, $sql);
	if(! $rs) {
		echo "Problem kod upita na bazu podataka! " . mysqli_error($dbc);
		exit;
	}
	while( list($prezime, $ime, $kor_ime) = mysqli_fetch_array($rs)) {
		$polaznici[$kor_ime] = $prezime . "  " . $ime;
	}
	return $polaznici;
}

function izbornik_hrana($dbc) {
	$sql = "select id, name FROM city order by name";
	$rs = mysqli_query($dbc, $sql);
	if(! $rs) {
		echo "Problem kod upita na bazu podataka!";
		exit;
	}
	while( list($hrana_id, $naziv) = mysqli_fetch_array($rs)) {
		$hrana[$hrana_id] = $naziv;
	}
	return $hrana;
}

function izbornik_pica($dbc) {
	$sql = "select sifra, naziv FROM KOLEGIJI order by naziv";
	$rs = mysqli_query($dbc, $sql);
	if(! $rs) {
		echo "Problem kod upita na bazu podataka!";
		exit;
	}
	while( list($pice_id, $naziv) = mysqli_fetch_array($rs)) {
		$pica[$pice_id] = $naziv;
	}
	return $pica;
}

function tablica_polaznici($dbc) {
	$sql = "select prezime, ime, maticni_broj FROM POLAZNICI order by prezime, ime";
	$rs = mysqli_query($dbc, $sql);
	if(! $rs) {
		echo "Problem kod upita na bazu podataka!";
		exit;
	}
	$i = 0;
	while( list($prezime, $ime, $kor_ime) = mysqli_fetch_array($rs)) {
		$polaznici[$i++] = $kor_ime;
		$polaznici[$i++] = $prezime;
		$polaznici[$i++] = $ime;
	}
	return $polaznici;
}

?>