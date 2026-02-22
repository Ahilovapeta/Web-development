<!DOCTYPE html>
<html>
    <head>
        <title>PHP - Primjer 40</title>
        <meta charset="utf-8">
    </head>
    <body>
        <?php
        include('Red_1.php');

        $red = new Red;
        $red->dodaj("Jedan");
        $red->dodaj("Dva");
        $red->dodaj("Tri");
        $red->dodaj("Pet");
        brojElemenata($red->broj());
        ispisiElemente($red->elementi());
        $elem = $red->uzmi();
        print "Uzet element: $elem <br>";
        brojElemenata($broj = $red->broj());
        ispisiElemente($red->elementi());

        function brojElemenata($broj) {
            print "Ukupno elemenata: $broj<br>";
        }

        function ispisiElemente($lista) {
            foreach ($lista as $i) {
                print $i . "<br>";
            }
        }
        ?>
    </body>
</html>