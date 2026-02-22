<!DOCTYPE html>
<html>
    <head>
        <title>PHP - Primjer 23</title>
        <meta charset="utf-8">
    </head>
    <body>
        <?php
        foo("WebDiP", "FOI", 2007);

        function foo() {
            $numargs = func_num_args();
            echo "Broj argumenata: $numargs<br>\n";
            for ($i = 0; $i < $numargs; $i++) {
                echo "$i. argument je: " . func_get_arg($i) . "<br>\n";
            }
        }
        ?>

    </body>
</html>
