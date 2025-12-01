<?php
include_once "persona.php";
class Estudiante extends Persona{

    public $ciclo;

    public function __construct( $nombre, $telefono, $email,  $adress, $ciclo) {
        parent::__construct($nombre, $telefono, $email, $adress);
        $this->ciclo = $ciclo;
    }

    public function cursosRealizados(){
        echo "Tiene  " . $this->ciclo . " Ciclos realizados";
    }

    public function hacerCompra($precio){
        
        $precioConDescuento = $precio-($precio*0.1);
        echo "Comprando como estudiante... Hemos gastado: " . $precioConDescuento . " Y se manda a la direccion: " . $this->direccion->etiqueta();
    }
}



?>