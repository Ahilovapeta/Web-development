<?php
  include "piegraph.class.php";

  srand((float) microtime() * 10000000); 
  $legend = array('Sij', 'Vel', 'Ozu', 'Tra', 'Svi', 'Lip', 'Srp', 'Kol');
  $color = array('#ff0000', '#ff8800', '#0022ff', '#33ff33', '#e0e0e0', '#f080a0', '#80ff40', '#70a0f0');
  $data = array();
  for ($i = 0; $i < 8; $i++) {
    $data[$i] = rand(1, 200);
  }
  $pie = new PieGraph(200, 100, $data);
  $pie->setColors($color);
  $pie->setLegends($legend);
  $pie->set3dHeight(15);
  header("Content-type: image/png");   
  $pie->display();
?>
