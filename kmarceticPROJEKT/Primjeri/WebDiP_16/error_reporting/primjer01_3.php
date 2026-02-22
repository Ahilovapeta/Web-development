<!DOCTYPE html>
<html>
    <head>
        <title>PHP - Primjer 1_3</title>
        <meta charset="utf-8">
    </head>
    <body>
        <h1>Odabir razine izvještavanja o pogreškama</h1>
        <form method="POST" action="primjer01_4.php">
            Odaberi elemente:<br>
            <input type="checkbox" name="E_ALL" value="1">E_ALL<br>
            <input type="checkbox" name="E_ERROR" value="1">E_ERROR<br>
            <input type="checkbox" name="E_WARNING" value="1">E_WARNING<br>
            <input type="checkbox" name="E_PARSE" value="1">E_PARSE<br>
            <input type="checkbox" name="E_NOTICE" value="1">E_NOTICE<br>
            <input type="submit" value=" Pošalji ">
        </form>
    </body>
</html>
