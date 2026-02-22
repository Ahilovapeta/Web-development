<?php
  $doc = new DOMDocument("1.0");
  $root = $doc->createElement("poruka");
  $root = $doc->appendChild($root);
  $head = $doc->createElement("prezentacije");
  $head = $root->appendChild($head);
  $titl = $doc->createElement("projekata");
  $titl = $head->appendChild($titl);
  $body = $doc->createElement("kolegij");
  $body = $titl->appendChild($body);
  $name = $doc->createAttribute("naziv");
  $name = $body->appendChild($name);
  $text = $doc->createTextNode("WebDiP");
  $attr = $name->appendChild($text);
  $date = $doc->createAttribute("datum");
  $date = $body->appendChild($date);
  $text = $doc->createTextNode(date("y.m.d h:i:s"));
  $text = $date->appendChild($text);
  header("Content-type: text/xml"); 
  echo $doc->saveXML(); 
?>

