<?php
$naziv = "WebDiP";
$id = "dkermek";
$vrijedi_do = time() + 60;
setcookie($naziv, $id, $vrijedi_do);
?>
<!DOCTYPE html>
<html>
    <head>
        <title>PHP - Primjer 37_1</title>
        <meta charset="utf-8">
    </head>
    <body>
        <?php
        print "<b>Cookie:</b> $naziv <b>vrijedi do:</b> $vrijedi_do.\n";
        ?>
    </body>
</html>
