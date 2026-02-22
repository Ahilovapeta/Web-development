<!DOCTYPE html>
<html>
    <head>
        <title>PHP - Primjer 24</title>
        <meta charset="utf-8">
    </head>
    <body>
        <?php
        $a = 10;
        echo "a=" . $a . " 4**2=" . square(4) . "<br>";

        $b = small_numbers();
        foreach ($b as $i) {
            echo $i . "<br>";
        }

        $aref = returns_reference();
        $aref++;
        echo "a=" . $a . " aref=" . $aref;

        function square($num) {
            return $num * $num;
        }

        function small_numbers() {
            return array(0, 1, 2);
        }

        function &returns_reference() {
            global $a;
            $a++;
            return $a;
        }
        ?>
    </body>
</html>
