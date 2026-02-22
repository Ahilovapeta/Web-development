<!DOCTYPE html>
<html>
    <head>
        <title>PHP - Primjer 25</title>
        <meta charset="utf-8">
    </head>
    <body>
        <?php

        function foo() {
            echo "foo()<br>\n";
        }

        function bar($arg) {
            echo "bar(); argument je '$arg'.<br>\n";
        }

        $func = 'foo';
        $func();
        $func = 'bar';
        $func('test');
        ?>

    </body>
</html>