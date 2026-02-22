<?php
  include "class.bargraph.php";

  srand((float) microtime() * 10000000); 
  $x = array('Sij', 'Vel', 'Ozu', 'Tra', 'Svi', 'Lip', 'Srp', 'Kol');
  $data = array();
  for ($i = 0; $i < 8; $i++) {
    $data[$x[$i]] = rand(1, 200);
  }
  $g = new BarGraph();
  $g->SetGraphAreaHeight(150);
  $g->SetGraphPadding(20, 30, 20, 15);
  $g->SetBarData($data);
  $g->SetGraphTitle("PzaWeb test grafike");

  $g->DrawGraph();
?>
