<!DOCTYPE html>
<html>
    <head>
        <title>PHP - Primjer 09</title>
        <meta charset="utf-8">
    </head>
    <body>
        <?php
        $foo = 1 + "10.5"; // $foo is double (11.5)
        print $foo . "<br>";
        $foo = 1 + "-1.3e3"; // $foo is double (-1299)
        print $foo . "<br>";
        $foo = 1 + "bob-1.3e3"; // $foo is integer (1)
        print $foo . "<br>";
        $foo = 1 + "bob3"; // $foo is integer (1)
        print $foo . "<br>";
        $foo = 1 + "10 Small Pigs"; // $foo is integer (11)
        print $foo . "<br>";
        $foo = 1 + "10 Little Piggies"; // $foo is integer (11)
        print $foo . "<br>";
        $foo = 1 + "10.7 Small Pigs"; // $foo is double (11.7)
        print $foo . "<br>";
        $foo = 1 + "10.7 Little Piggies"; // $foo is double (11.7)
        print $foo . "<br>";
        $foo = "10.7 pigs " + 1; // $foo is double (11.7)
        print $foo . "<br>";
        $foo = "10.7 pigs " + 1.0; // $foo is double (11.7)
        print $foo . "<br>";
        ?>
    </body>
</html>