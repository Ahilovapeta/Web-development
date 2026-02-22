<?php
  $url = "http://localhost/PHP_Primjeri/xml/xml_3.php";

  if(! ($fp = fopen($url,'r'))) {
    echo "Problem: nije moguæe otvoriti url: " . $url;
    exit;
  }

// XML data
  $xml_string = fread($fp, 10000);
  fclose($fp);

// create a DOM object from the XML data
  $domdoc = new DomDocument;
  $domdoc->loadXML($xml_string);
  header("Content-type: text/xml"); 
  echo $domdoc->saveXML(); 
?>
