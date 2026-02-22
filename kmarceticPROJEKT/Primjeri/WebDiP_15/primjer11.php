<!DOCTYPE html>
<html>
    <head>
        <title>PHP - Primjer 11</title>
        <meta charset="utf-8">
    </head>
    <body>
        <?php
        $str = "Ovo je string";
        $str = $str . " sa jo� malo nadodanog teksta.";
        $str .= " I jo� malo teksta \n";
        print $str . "<br>";
        $num = 9;
        $str = "Broj: $num<br>";   // 'Broj: 9<br>'
        print $str;
        $num = 9;
        $str = 'Broj: $num<br>';   //  'Number: $num<br>'
        print $str;
        $str = 'Ovo je test.';
        print $str . "<br>";
        $first = $str[0];      // Uzimanje prvog
        $last = $str[strlen($str) - 1];  // i zadnjeg znaka
        print $first . " " . $last;
        ?>
    </body>
</html>