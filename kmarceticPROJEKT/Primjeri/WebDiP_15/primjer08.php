<!DOCTYPE html>
<html>
    <head>
        <title>PHP - Primjer 08</title>
        <meta charset="utf-8">
    </head>
    <body>
        <?php
        $foo = "b"; // $foo je string (ASCII 48)
        print $foo . "<br>";
        $foo++; // $foo je string "1" (ASCII 49)
        print $foo . "<br>";
        $foo += 1; // $foo je integer (2)
        print $foo . "<br>";
        $foo = $foo + 1.3; // $foo sada je double (3.3)
        print $foo . "<br>";
        $foo = 5 + "10 Little Piggies"; // $foo je integer (15)
        print $foo . "<br>";
        $foo = 5 + "10 Small Pigs"; // $foo je integer (15)
        print $foo . "<br>";
        $foo = 5 + "Small Pigs"; // $foo je integer (5)
        print $foo . "<br>";
        $foo = "Small Pigs" + 5; // $foo je integer (5)
        print $foo . "<br>";
        $foo = 5 . "Small Pigs"; // $foo je string ("5Small Pigs")
        print $foo . "<br>";
        $foo = "Small Pigs" . 5; // $foo je string ("Small Pigs5")
        print $foo . "<br>";
        ?>
    </body>
</html>