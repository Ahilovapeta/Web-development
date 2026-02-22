<?php
$vrijeme = date("d.m.Y H:i:s");

$dbc = mysql_connect("localhost", "PzaWeb2002", "FOI") or die('Ne mogu uspostaviti vezu na bazu.');
$baza = 'PzaWeb';
$db = mysql_select_db($baza, $dbc) or die("Nemam dozvolu pristupa bazi $baza.");
$rs = mysql_query("select maticni_broj, prezime, ime, email_adresa FROM POLAZNICI ORDER BY prezime, ime");

if(! $rs) {
	echo "Problem kod SQL upita " . mysql_error();
	exit;
}

$p = PDF_new();

/*  open new PDF file; insert a file name to create the PDF on disk */
if (PDF_begin_document($p, "", "") == 0) {
    die("Error: " . PDF_get_errmsg($p));
}

PDF_set_info($p, "Creator", "pdf_1.php");
PDF_set_info($p, "Author", "Rainer Schaaf");
PDF_set_info($p, "Title", "Hello world (PHP)!");

PDF_begin_page_ext($p, 595, 842, "");

$font = PDF_load_font($p, "Helvetica-Bold", "winansi", "");
PDF_setfont($p, $font, 20.0);
PDF_set_text_pos($p, 50, 800);
PDF_show($p, "Web dizajn i programiranje - " . $vrijeme);

$pozicija = 720;
$broj = 1;
$velicina = 20;
$razmak = 0;
PDF_setfont($p, $font, 14.0);
PDF_set_text_pos($p, 50, $pozicija);

while (list($maticni_broj, $prezime, $ime, $email_adresa) = mysql_fetch_row($rs)) {
  $razmak = (($broj++) * $velicina) + 10;
  PDF_show($p, $prezime . " " . $ime);
  PDF_set_text_pos($p, 50, $pozicija - $razmak);
}

PDF_end_page_ext($p, "");
PDF_end_document($p, "");

$buf = PDF_get_buffer($p);
$len = strlen($buf);

header("Content-type: application/pdf");
header("Content-Length: $len");
header("Content-Disposition: inline; filename=pdf_1.pdf");
print $buf;

PDF_delete($p);
?>
