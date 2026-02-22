<?php
session_start();

if (!isset($_SESSION["PzaWeb"]) || !isset($_SESSION["PzaWeb_korisnik"])) {
    header("Location: error.php?e=2");
    exit();
}
?>
<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
    </head>
    <body>
    <center>
        Pozdrav korisniku: <b>
            <?php echo $_SESSION["PzaWeb_korisnik"]; ?>
        </b></center>
    <p style="text-align: right"><a href="logout.php">Odjava</a></p>
    </body>
</html>