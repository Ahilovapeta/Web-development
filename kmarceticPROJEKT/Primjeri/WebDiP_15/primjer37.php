<!DOCTYPE html>
<html>
    <head>
        <title>PHP - Primjer 37</title>
        <meta charset="utf-8">
    </head>
    <body>
        <?php
        $naziv = "WebDiP";
        $id = "dkermek";
        $vrijedi_do = time() + 200;

        setcookie($naziv, $id, $vrijedi_do);
        print "<b>Cookie:</b> $naziv <b>vrijedi do:</b> $vrijedi_do.\n";
        ?>
    </body>
</html>
