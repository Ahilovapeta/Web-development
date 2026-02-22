<!DOCTYPE html>
<html>
    <head>
        <title>PHP - Primjer 25_1</title>
        <meta charset="utf-8">
    </head>
    <body>
        <?php

        function foo() {
            echo "foo()<br>\n";
        }

        function bar($arg = '123') {
            echo "bar(); argument je '$arg'.<br>\n";
        }

        $func = 'foo';
        $func();
        $func = 'bar';
        $func();
        ?>

    </body>
</html>