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
        echo "a=" . $a . " $a**$b=" . potenc($a, $b) . "<br>";

        $b = small_numbers();
        foreach ($b as $i) {
            echo $i . "<br>";
        }

        $aref = &returns_reference();
        $aref++;
        echo "a=" . $a . " aref=" . $aref;

        function square($num) {
            return $num * $num;
        }

        function potenc($num, $pot) {
            return $num * $pot;
        }

        function small_numbers() {
            return array("pero", "mato", "ivo", "barica");
        }

        function &returns_reference() {
            global $a;
            $a++;
            return $a;
        }
        ?>
    </body>
</html>
