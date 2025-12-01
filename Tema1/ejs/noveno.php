<?php 
       
        function crearArrayAleatorio($longitud, $min, $max) {
            $array = array();
            for ($i = 0; $i < $longitud; $i++) {
                $array[$i] = rand($min, $max);
            }
            return $array;}



         function devolverCoincidenciaSecuencia($array, $num1, $num2, $num3, $formato) {
            $arrayCoincidencias = array();
            $cont=0;

            if($formato==3 || $formato==1){
                for ($i = 0; $i < count($array); $i++) {
                    if ($array[$i] == $num1) {
                        if($i+2 < count($array)){ 
                            if($array[$i+1] == $num2 && $array[$i+2] == $num3){
                                if( $formato==1){
                                    return $i;
                                }else{
                                    $arrayCoincidencias[$cont] = $i;
                                    $cont++;
                                }
                                                      
                            }
                        }                                                                                
                    }
                }
            return $arrayCoincidencias;
            }

            if($formato==2){
                for ($i = count($array)-1; $i >= 0  ; $i--) {
                    if ($array[$i] == $num3) {
                        if($i-2 >=0){ 
                            if($array[$i-1] == $num2 && $array[$i-2] == $num1){
                                return $i-2;
                            }}                                                                                
                    }
                 }
            } 
            return "a"; 
         }


        $nums = crearArrayAleatorio(2000, 1, 10);
        $numeroBuscar1 = $_POST["number1"];
        $numeroBuscar2 = $_POST["number2"];
        $numeroBuscar3 = $_POST["number3"];
        $formaDeDevolucion =$_POST["number4"]; //1 para primera coincidencia, 2 para ultima coincidencia 3 para todas ellas
        $coincidenci = devolverCoincidenciaSecuencia($nums, $numeroBuscar1,$numeroBuscar2,$numeroBuscar3,$formaDeDevolucion);


         echo "<h1>Array generado:</h1><br>";
         echo "[" . implode(" - ", $nums) . "]<br><br>";

         echo "<h1> Resultados de la búsqueda:</h1>";

        if($coincidenci == null){
                 echo "No se han encontrado coincidencias.<br>";
        }elseif($coincidenci=="a"){
            echo "Error de formato.<br>";
        }else{
            if($formaDeDevolucion==1){
            echo "Primera coincidencia en índice: " . $coincidenci . "<br>";
            }elseif($formaDeDevolucion==2){
                echo "Última coincidencia en índice: " . $coincidenci . "<br>"; 
            }elseif($formaDeDevolucion==3){
            
                foreach ($coincidenci as $num) {
                echo "Coincidencia en índice: " . $num . "<br>";          
                }
            }
     }

    ?>