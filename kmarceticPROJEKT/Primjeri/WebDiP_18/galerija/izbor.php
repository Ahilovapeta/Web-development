<!DOCTYPE html>
<html>
    <head>
        <title>Izbor direktorija</title>
        <meta charset="utf-8">
    </head>
    <body>
        <?php
        $sname = $_SERVER["SCRIPT_FILENAME"];
        $pos = strrpos($sname, "/");
        $dir = substr($sname, 0, $pos + 1);

        if ($dh = opendir($dir)) {
            while (($file = readdir($dh)) !== false) {
                if (is_dir($dir . $file) && ($file != '.' && $file != '..')) {
                    $dat[$file] = fileperms($dir . $file);
                }
            }
            closedir($dh);

            ksort($dat);
            ?>
        <table style="border: 1px #000000 solid; background: bisque">
                <tr><td>Direktorij</td><td>Pregled</td></tr>
                <?php
                foreach ($dat as $file => $perms) {
                    echo "<tr><td>$file</td><td><a href='pregled.php?dir=$file'>Otvori</a></td></tr>";
                }
            }
            ?>               
        </table>
    </body>
</html>

