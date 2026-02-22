<!DOCTYPE html>
<html>
    <head>
        <title>PHP - Primjer 23</title>
        <meta charset="utf-8">
    </head>
    <body>
        <?php
        foo(1, "505", "pero", 2, 3, "IWA");
        foo("FOI");

        function foo() {
            $numargs = func_num_args();
            echo "Broj argumenata: $numargs<br>\n";
            if ($numargs >= 2) {
                echo "2. argument je: " . func_get_arg(1) . "<br>\n";
            }
        }
        ?>

    </body>
</html>
