<?php
$xml_file = "elementi.xml";
$xslt_file = "elementi.xsl";

$xsltproc = xslt_create();
$html = xslt_process($xsltproc, $xslt_file, $xslt_file);

if (empty($html)) {
    die('XSLT processing error: '. xslt_error($xsltproc));
}

xslt_free($xsltproc);
echo $html;
?> 
