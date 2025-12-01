<!DOCTYPE html>
<html>
<head>
    <title>Hola PHP</title>
</head>
<body>
    <?php 
        $nums = array();
        for ($i = 0; $i < 100; $i++) {
            $nums[$i] = rand(1, 50);           
        }

        function devolverCoincidencias($array, $numeroBuscar,$formato) {
            $arrayCoincidencias = array();
            $cont=0;
            for ($i = 0; $i < count($array); $i++) {
                if ($array[$i] == $numeroBuscar) {
                    $arrayCoincidencias[$cont] = $i;
                    $cont++;                              
                }
            }

            if ($formato == 1 && count($arrayCoincidencias) > 0) {
                return array($arrayCoincidencias[0]);
            } elseif ($formato == 2 && count($arrayCoincidencias) > 0) {
                return array($arrayCoincidencias[count($arrayCoincidencias) - 1]);
            } elseif ($formato == 3) {
                return $arrayCoincidencias;
            }
        }

        $numeroBuscar = 50;
        $formaDeDevolucion =3; //1 para primera coincidencia, 2 para ultima coincidencia 3 para todas ellas
        $coincidenci = devolverCoincidencias($nums, $numeroBuscar,$formaDeDevolucion);

        
        if($coincidenci == null){
            echo "No se han encontrado coincidencias.<br>";
        }else{
            foreach ($coincidenci as $num) {
            echo "Coincidencia en índice: " . $num . "<br>";
            }
        }
        
    ?>
</body>
</html>
