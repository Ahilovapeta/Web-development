<!DOCTYPE html>
<html>
    <head>
        <title>PHP - Primjer 27_1</title>
        <meta charset="utf-8">
    </head>
    <body>
        <?php
        foo();
        foo();
        foo();

        function foo() {
            static $a=0;
            $a++;
            echo "foo: a=" . $a . "<br>";
        }
        ?>
    </body>
</html>