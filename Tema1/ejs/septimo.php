<!DOCTYPE html>
<html>
<head>
    <title>Hola PHP</title>
</head>
<body>
    <?php 
        $nums = array();
        for ($i = 0; $i < 1000; $i++) {
            $nums[$i] = rand(0,9);           
        }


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

        $numeroBuscar1 = 3;
        $numeroBuscar2 = 5;
        $numeroBuscar3 = 7;
        $formaDeDevolucion =9; //1 para primera coincidencia, 2 para ultima coincidencia 3 para todas ellas
        $coincidenci = devolverCoincidenciaSecuencia($nums, $numeroBuscar1,$numeroBuscar2,$numeroBuscar3,$formaDeDevolucion);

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
</body>
</html>
