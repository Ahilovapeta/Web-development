<!DOCTYPE html>
<html>
    <head>
        <title>PHP - Primjer 35</title>
        <meta charset="utf-8">
    </head>
    <body>
        <?php
        foreach ($_POST as $k => $vr) {
            echo "$k=$vr<br>\n";
        }

        $mail_to = $_POST["email"];
        $mail_from = "From: trump@whitehouese.gov";
        $mail_subject = $_POST["subjekt"];
        $mail_body = $_POST["tekst"];

        if (mail($mail_to, $mail_subject, $mail_body, $mail_from)) {
            echo("Poslana poruka za: '$mail_to'!");
        } else {
            echo("Problem kod poruke za: '$mail_to'!");
        }
        ?>
    </body>
</html>
