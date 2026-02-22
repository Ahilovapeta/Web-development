<!DOCTYPE html>
<html>
    <head>
        <title>PHP - Primjer 10_1</title>
        <meta charset="utf-8">
    </head>
    <body>
        <?php
        $foo = 10.5;
        echo "int? " . is_int($foo) . "<br>";
        echo "double? " . is_double($foo) . "<br>";
        echo "string? " . is_string($foo) . "<br>";
        echo "array? " . is_array($foo) . "<br>";
        echo "object? " . is_object($foo) . "<br>";
        ?>
    </body>
</html>