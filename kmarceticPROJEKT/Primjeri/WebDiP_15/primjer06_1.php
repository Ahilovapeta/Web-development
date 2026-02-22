<!DOCTYPE html>
<html>
    <head>
        <title>PHP - Primjer 06</title>
        <meta charset="utf-8">
    </head>
    <body>
        <?php
        $a = array(
            "more" => array("boja" => "plava", "okus" => "slano"),
            "jezero" => array("boja" => "zelena", "okus" => "slatko"),
            "bara" => array("boja" => "smeda", "okus" => "bljutavo"));

        echo $a["more"]["boja"] . '<br>';
        echo '<pre>';
        print_r($a);
        echo '</pre>';
        ?>
    </body>
</html>