<?php

include('../autentikacija.php');

$f_user = $_POST["f_user"];
$f_pass = $_POST["f_pass"];

$status = autentikacija($f_user, $f_pass);
if ($status == 1) {
    $PzaWeb = "PzaWeb";
    $PzaWeb_korisnik = $f_user;
    setcookie("PzaWeb", "PzaWeb", time() + 60 * 60 * 2);
    setcookie("PzaWeb_korisnik", $PzaWeb_korisnik, time() + 60 * 60 * 2);
    header("Location: aplikacija.php");
    exit();
} else {
    header("Location: error.php?e=$status");
    exit();
}
?>