<?php
  $url = "http://localhost/PHP_Primjeri/xml/xml_4.php";

  if(! ($fp = fopen($url,'r'))) {
    echo "Problem: nije moguæe otvoriti url: " . $url;
    exit;
  }

// XML data
  $xml_string = fread($fp, 10000);
  fclose($fp);

// create a DOM object from the XML data
  $domdoc = new DOMDocument;
  $domdoc->loadXML($xml_string);

  $params = $domdoc->getElementsByTagName('poruka');
?>
<table border="1">
<tr><td>Br</td><td>Vijest</td><td>Aktivnost</td><td>Podruèje</td>
<td>Vrsta</td><td>Kolegij</td><td>Datum</td></tr>
<?php
  $i = 0;
  foreach ($params as $param) {
    $i++;
    echo "<tr><td>$i</td><td>$param->nodeName</td>";
    foreach ($param->childNodes as $child) {
      echo "<td>$child->nodeName</td>";
      foreach ($child->childNodes as $gchild) {
        echo "<td>$gchild->nodeName</td>";
        foreach ($gchild->childNodes as $ggchild) {
          echo "<td>$ggchild->nodeName</td>";
          $attributes = $ggchild->attributes;
          foreach ($attributes as $index => $domobj) {
            echo "<td>$domobj->value</td>";
          }
        }
      }
    }
    echo "</td></tr>";
  }
?>
</table>
