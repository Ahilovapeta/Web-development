<?php
include('../autentikacija.php');

$f_user = $_POST["f_user"];
$f_pass = $_POST["f_pass"];

$status = autentikacija($f_user, $f_pass);
if ($status == 1) {
	$PzaWeb = "PzaWeb";
	$PzaWeb_korisnik = $f_user;
	session_start();
	$_SESSION["PzaWeb"] = "PzaWeb";
	$_SESSION["PzaWeb_korisnik"] = $PzaWeb_korisnik;
	header("Location: aplikacija.php");
	exit();
}
else {
	header("Location: error.php?e=$status");
	exit();
}
?>