<html>
<head>
<title>WebDiP test 03</title>
<link rel="stylesheet" type="text/css" href="styles.css"/> 
<script type="text/javascript"  src="jquery.js"/>
</head>
<body>
<?
	require("bazaPodataka.php");
	
    $dbc = mysql_connect($server, $korisnik, $lozinka) or die('Ne mogu uspostaviti vezu na bazu.');
   
    $db = mysql_select_db($baza, $dbc) or die("Nemam dozvolu pristupa bazi $baza.");
		    
    $rs = mysql_query("select maticni_broj, prezime, ime, email_adresa FROM POLAZNICI ORDER BY prezime, ime");

    if(! $rs) {
    	echo "Problem kod SQL upita";
	exit;
    }

    while (list($maticni_broj, $prezime, $ime, $email_adresa) = mysql_fetch_row($rs)) { 
?>
       <?= $email_adresa; ?> <br>
<?
    }
		mysql_close($dbc);    
?>

</body>
</html>

