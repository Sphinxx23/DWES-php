<?php 
       

        echo "<h2> explode( separador , cadena , limite ) : return Array</h2> <br><br>";

      
       $cadena = "1,2,3,4,5,6,7,8,9";


        $arrayNuevoPositivo = explode(",", $cadena ,5);
        $arrayNuevoNegativo = explode(",", $cadena ,-2);


        echo "<h1>Ejemplo de explode() para convertir una cadena String en un array de substrings</h1>";
        echo "<h2>Cadena original:</h2>";
        echo $cadena . "<br><br>";
        echo "<h2>Array con limite positivo (5):</h2>";
        echo "[" . implode(" - ", $arrayNuevoPositivo) . "]<br><br>";
        echo "<h2>Array con limite negativo (-2):</h2>";
        echo "[" . implode(" - ", $arrayNuevoNegativo) . "]<br><br>";

        echo "<h3>Explicación:</h3>";
        echo "El limite positivo hace que se dividan correctamente los limite elementos, mientras que el resto de la cadena queda igual <br>";
        echo "El limite negativo hace que se muestren todos los elementos excepto los limite ultimos elementos ";


?>

