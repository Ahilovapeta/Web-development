<?php

// XML data
  $xml_string = "<?xml version='1.0'?>
<root>
	<sentence>What a wonderful profusion of colors and smells in the market -
      <vegetable color='green'>cabbages</vegetable>,
      <vegetable color='red'>tomatoes</vegetable>,
      <fruit color='green'>apples</fruit>,
      <vegetable color='purple'>aubergines</vegetable>,
      <fruit color='yellow'>bananas</fruit>
</sentence>
<sentence>That a wonderful profusion of colors and smells in the market -
      <povrce color='green'>mrkve</povrce>,
      <povrce color='red'>paradajzi</povrce>,
      <voce color='green'>jabuke</voce>,
      <povrce color='purple'>patlidjan</povrce>,
      <voce color='yellow'>banane</voce>
</sentence>
</root>";

// create a DOM object from the XML data
  $domdoc = new DOMDocument;
  $domdoc->loadXML($xml_string);

  $params = $domdoc->getElementsByTagName('povrce');

  foreach ($params as $param) {
    echo "<b>" . $param->nodeName . "</b> ";
    if($param->hasChildNodes()) {
      foreach ($param->childNodes as $child) {
        if($child->nodeName == "#text") {
          echo $child->nodeValue . " ";
        }
        else {
          echo $child->nodeName . " ";
        }
      }
    }
    echo "<br>";
  }
?>
