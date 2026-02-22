<!DOCTYPE html>
<html>
    <head>
        <title>PHP - Primjer 10_2</title>
        <meta charset="utf-8">
    </head>
    <body>
        <?php
//$boo = 0;
        $foo = $boo + 4;
        $foo = 10.5;
        echo "postoji? " . isset($foo) . "<br>";
        echo "prazna? " . empty($foo) . "<br>";
        echo "Brisanje varijable<br>";
        unset($foo);
        echo "postoji? " . isset($foo) . "<br>";
        echo "prazna? " . empty($foo) . "<br>";
        $pero = "2";
        echo "pero: prazna? " . empty($pero) . "<br>";
        $pero = false;
        echo "pero: postoji? " . isset($pero) . "<br>";
        echo "pero: prazna? " . empty($pero) . "<br>";
        $kol;
        echo "kol: postoji? " . isset($kol) . "<br>";
        echo "kol: prazna? " . empty($kol) . "<br>";
        $kol = 1;
        echo "kol: postoji? " . isset($kol) . "<br>";
        ?>
    </body>
</html>