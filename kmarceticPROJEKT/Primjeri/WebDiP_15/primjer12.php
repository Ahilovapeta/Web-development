<!DOCTYPE html>
<html>
    <head>
        <title>PHP - Primjer 12</title>
        <meta charset="utf-8">
    </head>
    <body>
        <?php
        $str = <<<EOD
		iza 3 znaka manje koristimo oznaku 
		kojom oznacavamo
		pocetak i kraj stringa.		
EOD;
        print $str;
        ?>
    </body>
</html>