<!DOCTYPE html>
<html>
    <head>
        <title>Pregled direktorija</title>
        <meta charset="utf-8">
    </head>
    <body>
        <?php
        if (!isset($_GET["dir"]) || $_GET["dir"] == "" || strpos($_GET["dir"], '..')) {
            header("Location: izbor.php");
            exit();
        }
        $sname = $_SERVER["SCRIPT_FILENAME"];
        $pos = strrpos($sname, "/");
        $dir = substr($sname, 0, $pos + 1) . $_GET["dir"] . "/";
        echo "Pregled galerije: " . $_GET["dir"];
        if ($dh = opendir($dir)) {
            while (($file = readdir($dh)) !== false) {
                if (is_file($dir . $file) && ($file != '.' && $file != '..')) {
                    $dat[$file] = fileperms($dir . $file);
                }
            }
            closedir($dh);
            if (isset($dat)) {
                ksort($dat);
                foreach ($dat as $file => $perms) {
                    $put = $_GET["dir"] . "/" . $file;
                    echo "<img src='$put'><br>";
                }
            }
        }
        ?>               
    </table>
</body>
</html>

