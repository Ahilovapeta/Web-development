<!DOCTYPE html>
<html>
<head>
<title>PHP - Primjer 42</title>
<meta charset="utf-8">
</head>
<body>
<?php
$dbc = pg_connect("host=localhost port=5432 dbname=PzaWebb user=PzaWeb2002 password=FOI");
if(! $dbc) {
	echo "Problem kod povezivanja na bazu podataka!";
	exit;
}

$sql = "select prezime, ime, maticni_broj FROM POLAZNICI " .
	"order by prezime, ime";
$rs = pg_query($dbc, $sql);
if(! $rs) {
	echo "Problem kod upita na bazu podataka!";
	exit;
}

print "<TABLE><TR><TD>Prezime<TD>Ime<TD>Maticni_broj\n";

while( list($prezime, $ime, $maticni_broj) = pg_fetch_array($rs)) {
	print "<TR><TD>$prezime<TD>$ime<TD>$maticni_broj\n";
}

pg_close($dbc);
?>
</table>
</body>
</html>
