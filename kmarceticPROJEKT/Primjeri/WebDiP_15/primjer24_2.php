<!DOCTYPE html>
<html>
    <head>
        <title>PHP - Primjer 24</title>
        <meta charset="utf-8">
    </head>
    <body>
        <?php
        list ($zero, $one, $two) = small_numbers();
        echo $zero . " " . $one . " " . $two . "<br>";

        function small_numbers() {
            return array(0, 1);
        }
        ?>
    </body>
</html>