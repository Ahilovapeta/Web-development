<!DOCTYPE html>
<html>
    <head>
        <title>PHP - Primjer 36_1</title>
        <meta charset="utf-8">
    </head>
    <body>
        <form id=form1 method=post name="form1" action="primjer35.php">
            <label for="email">E-mail adresa: </label>
            <select name="email">
                <?php
                $fn = "podaci/ADRESAR_EMAIL.TXT";
                $fcontents = file($fn);
                foreach($fcontents as $line_num => $line) {
                    $value = htmlspecialchars(trim($line));
                    print "<option value=\"$value\">$value</option>\n";
                }
                ?>
            </select><br>
            <label for="subjekt">Subjekt: </label>
            <input name="subjekt"><br>
            <label for="tekst">Tekst: </label>
            <textarea rows="4" cols="50" name="tekst"></textarea>><br>
            <input id=submit1 name=submit1 type=submit value=Šalji>
            <input id=reset1 name=reset1 type=reset value=Obriši>
        </form>
    </body>
</html>