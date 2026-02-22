<!DOCTYPE html>
<html>
    <head>
        <title>PHP - Primjer 24_0</title>
        <meta charset="utf-8">
    </head>
    <body>
        <?php
        $ocjene = ocjene();
        foreach ($ocjene as $p => $o) {
            echo "$p = $o<br>";
        }

        echo "Prosjek ocjena = " . prosjek($ocjene);

        function prosjek($ocjene) {
            $zboj = 0;
            $broj = 0;
            foreach ($ocjene as $p => $o) {
                $zboj += $o;
                $broj++;
            }

            return $zboj / $broj;
        }

        function ocjene() {
            return array("INF" => 3, "MAT" => 4, "IWA" => 2,
                "MENA" => 3, "ORG" => 4, "POD" => 5, "SIS" => 2);
        }
        ?>
    </body>
</html>
