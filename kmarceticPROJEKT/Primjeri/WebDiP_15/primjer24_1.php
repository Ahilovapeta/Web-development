<!DOCTYPE html>
<html>
    <head>
        <title>PHP - Primjer 24</title>
        <meta charset="utf-8">
    </head>
    <body>
        <?php
//$two = "tu sam";
        list ($zero, $one, $two, $three) = small_numbers();

        /*
          $b = small_numbers();
          $zero = $b[0];
          $one = $b[1];
          $two = $b[2];
          unset($b);
         */
        echo $zero . " " . $one . " " . $two . " " . $three . "<br>";
        echo isset($zero) . " " . isset($one) . " " . isset($two) . " " . isset($three) . "<br>";

        function small_numbers() {
            return array("pero", "mato", "iva");
        }
        ?>
    </body>
</html>
