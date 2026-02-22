<!DOCTYPE html>
<html>
    <head>
        <title>PHP - Primjer 27</title>
        <meta charset="utf-8">
    </head>
    <body>
        <?php
        $a = 1;
        echo "a=" . $a . "<br>";
        foo();
        echo "a=" . $a . "<br>";

        function foo() {
            global $a;
            echo "foo: a=" . $a . "<br>";
            $a = 2;
            echo "foo: a=" . $a . "<br>";
        }
        ?>
    </body>
</html>