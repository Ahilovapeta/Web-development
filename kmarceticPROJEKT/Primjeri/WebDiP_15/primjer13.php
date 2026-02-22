<!DOCTYPE html>
<html>
    <head>
        <title>PHP - Primjer 12</title>
        <meta charset="utf-8">
    </head>
    <body>
        <?php
        $foo = 'Bob';    // Pridru�ujemo vrijednost 'Bob'
        echo $foo . "<br>";
        $bar = &$foo;     // Referenciramo $foo preko $bar.
        $bar = "Pero";     // Mijenjamo $bar i $foo je promijenjen.
        echo $foo . "<br>";   // 'Pero'
        echo $bar . "<br>";   // 'Pero'
        $bar = "Moje ime je $bar";  // Mijenjamo $bar i $foo je promijenjen.
        echo $foo . "<br>";   // 'Moje ime je Pero'
        ?>
    </body>
</html>