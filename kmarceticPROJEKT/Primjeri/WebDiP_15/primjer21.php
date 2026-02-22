<!DOCTYPE html>
<html>
    <head>
        <title>PHP - Primjer 21</title>
        <meta charset="utf-8">
    </head>
    <body>
        <?php
        $arr = array('jedan', 'dva', 'tri', 'cetiri', 'pet');
        foreach ($arr as $i) {
            echo "$i<br>\n";
        }

        foreach ($arr as $j => $i) {
            echo "$j. $i<br>\n";
        }


        for ($i = 0; $i < sizeof($arr); $i++) {
            echo "$i.element = " . $arr[$i] . "<br>";
        }

        /*
          for($i=0;$i < count($arr);$i++) {
          echo $arr[$i] . "<br>";
          }
         */
        ?>

    </body>
</html>
