<?php
require 'E:/Servisi/wamp/www/Smarty/libs/Smarty.class.php';
$smarty = new Smarty;

$smarty->assign("pj_voli_output", array("QBasic", "C", "C++", "C#", "ASP", "PHP", "Java", "Fortran"));

$smarty->assign("pj_voli_values", array("1", "2", "3", "4", "5", "6", "7", "8"));

$smarty->assign("Title", "Početna stranica!");
$smarty->display("primjer_1.tpl");
?>
