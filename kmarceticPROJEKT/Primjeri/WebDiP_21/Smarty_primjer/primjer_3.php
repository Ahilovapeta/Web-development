<?php
require("bazaPodataka.php");
require("funkcije.php");
require 'E:/Servisi/wamp/www/Smarty/libs/Smarty.class.php';
$smarty = new Smarty;

$dbc = mysqli_connect($server, $korisnik, $lozinka, $baza);
if(! $dbc) {
	echo "Problem kod povezivanja na bazu podataka!";
	exit;
}

$smarty->assign("polaznici", izbornik_polaznici($dbc));
$smarty->assign("pica", izbornik_pica($dbc));
$smarty->assign("hrana", izbornik_hrana($dbc));

mysqli_close($dbc);

$smarty->assign("Title", "Pregled polaznika, hrane i pića!");
$smarty->display("primjer_3.tpl");
?>

