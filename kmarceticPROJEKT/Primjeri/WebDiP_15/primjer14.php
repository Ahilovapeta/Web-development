<!DOCTYPE html>
<html>
    <head>
        <title>PHP - Primjer 14</title>
        <meta charset="utf-8">
    </head>
    <body>
        <?php
        $a = "Hello";
        $$a = "world";   // sadr�aj varijable a je nova varijabla
        echo "$a <br>";   // ispisuje: Hello
        echo "$$a <br>";   // ispisuje: $Hello
        echo "${$a} <br>";   // ispisuje: world
        echo "$Hello <br>";  // ispisuje: world
        echo "$a ${$a} <br>";  // ispisuje: Hello world
        echo "$a $Hello";   // ispisuje: Hello world
        ?>
    </body>
</html>