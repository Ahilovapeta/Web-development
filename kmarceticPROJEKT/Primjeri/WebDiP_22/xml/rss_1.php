<?php
  $url = "rss_1.xml";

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

  echo $domdoc->saveXML(); 
?>
