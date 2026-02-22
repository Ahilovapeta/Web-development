<html>
<head>
<title>WebDiP test 07</title>
<link rel="stylesheet" type="text/css" href="styles.css"/> 
</head>
<body>
<?
function obradaPogresaka($errno, $errstr, $errfile, $errline, $errcontext) {
  echo "Desila se pogreška kod izvršavanja!<br>";
    echo "Datoteka: $errfile<br>";
      echo "Linija: $errline<br>";
        echo "Opis: $errstr<br>";
	  echo "Kod: $errno<br>";
	    exit;
	    }
	    error_reporting(E_ALL ^ E_NOTICE);
	    set_error_handler(obradaPogresaka);
	    

	require("bazaPodataka.php");
	
    $dbc = mysql_connect($server, $korisnik, $lozinka) or die('Ne mogu uspostaviti vezu na bazu.');
	    
    $db = mysql_select_db($baza, $dbc) or die("Nemam dozvolu pristupa bazi $baza.");
		    
    $sql = "select City.Name as ciname, Country.Name as coname, CountryLanguage.Language as lang " .
    	"from City, Country, CountryLanguage " .
	"where City.CountryCode = Country.Code and CountryLanguage.CountryCode = Country.Code order by City.Name";

    $rs = mysql_query($sql);

    if(! $rs) {
    	echo "Problem kod SQL upita " . mysql_error();
	exit;
    }

    while (list($ciname, $coname, $lang) = mysql_fetch_row($rs)) { 
       echo "$ciname $coname $lang"; ?> <br>
<?
    }
?>

</body>
</html>

