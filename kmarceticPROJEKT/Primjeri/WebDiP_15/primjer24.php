<!DOCTYPE html>
<html>
    <head>
        <title>PHP - Primjer 24</title>
        <meta charset="utf-8">
    </head>
    <body>
        <?php
        $a = 4;
        $b = 3;
        echo "a=" . $a . " $a**2=" . square($a) . "<br>";
        echo "a=" . $a . " $a*$b=" . potenc($a, $b) . "<br>";

        $b = small_numbers();
        foreach ($b as $i) {
            echo $i . "<br>";
        }

        function square($num) {
            return $num * $num;
        }

        function potenc($num, $pot) {
            return $num * $pot;
        }

        function small_numbers() {
            return array(0, 1, 2, 3, 4, 5, 6);
        }
        ?>
    </body>
</html>
