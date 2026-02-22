<?php
error_reporting(E_ALL);
require("bazaPodataka.php");
require("funkcije.php");
require 'E:/Servisi/wamp/www/Smarty/libs/Smarty.class.php';
$smarty = new Smarty;

$dbc = mysqli_connect($server, $korisnik, $lozinka, $baza);
if(! $dbc) {
	echo "Problem kod povezivanja na bazu podataka!";
	exit;
}
mysqli_set_charset($dbc, $znakovi);
        
$smarty->assign("polaznici", tablica_polaznici($dbc));

mysqli_close($dbc);

$smarty->assign("Title", "Tablica polaznika!");
$smarty->display("primjer_4.tpl");
?>

