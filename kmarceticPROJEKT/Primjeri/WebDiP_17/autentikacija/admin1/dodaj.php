<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
    </head>
    <body>
        <?php
        $f_user = $_POST["f_user"];
        $f_pass = $_POST["f_pass"];

        $sname = $_SERVER["SCRIPT_FILENAME"];
        $pos = strrpos($sname, "/");
        $dir = substr($sname, 0, $pos + 1);
        $dat = $dir . "korisnici.txt";

        $rez = exec("E:/Servisi/xampp/apache/bin/htpasswd -b $dat $f_user $f_pass 2>&1", $rem);

        echo "<h1>Upis korisnika u datoteku autentikacije</h1>";

        if ($rez != 0) {
            echo "<pre>$rez</pre>";
        } else {
            echo "Uspješan upis korisnika <b>$f_user</b>";
        }
        ?>
    </body>
</html>