<!DOCTYPE html>
<html>
    <head>
        <title>PHP - Primjer 26_1</title>
        <meta charset="utf-8">
    </head>
    <body>
        <?php
        $a = 1;
        echo "a=" . $a . "<br>";
        foo();

        function foo() {
            echo "foo: a=" . $a . "<br>"; // varijaba a nije definirana
            $a = 2;
            echo "foo: a=" . $a . "<br>";
        }

        echo "a=" . $a . "<br>";
        ?>
    </body>
</html>