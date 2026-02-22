<!DOCTYPE html>
<html>
    <head>
        <title>PHP - Primjer 10</title>
        <meta charset="utf-8">
    </head>
    <body>
        <?php
        $foo = 1 + "10.5"; // $foo is double (11.5)
        print $foo . " " . gettype($foo) . "<br>";
        settype($foo, "string");
        print $foo . " " . gettype($foo) . "<br>";
        settype($foo, "int");
        print $foo . " " . gettype($foo) . "<br>";
        ?>
    </body>
</html>
