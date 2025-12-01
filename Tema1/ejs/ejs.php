<?php

    $num1 = $_POST['num1'];
    $num2 = $_POST['num2'];
    $oper = $_POST['operacion'];
    $res = "";

    switch($oper) {
        case "1": $res = $num1 + $num2; break;
        case "2": $res = $num1 - $num2; break;
        case "3": $res = $num1 * $num2; break;
        case "4": 
            $res = ($num2 == 0) ? "Error: división por 0" : $num1 / $num2;
            break;
        default: $res = "Operación inválida";
    }

    echo "<h2>Resultado: $res</h2>";

?>
