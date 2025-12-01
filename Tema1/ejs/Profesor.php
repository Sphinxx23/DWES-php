<?php
include_once "persona.php";
class Profesor extends Persona{

    public $instituto;

    public function __construct( $nombre, $telefono, $email, $adress,$instituto) {
        parent::__construct($nombre, $telefono, $email, $adress);
        $this->instituto = $instituto;
    }

    public function clasesImpartidas(){
        echo "Tiene  " . $this->instituto . " institutos impartidos";
    }
    public function hacerCompra($precio){
        
        $precioConDescuento = $precio-($precio*0.15);
        echo "Comprando como profesor... Hemos gastado: " . $precioConDescuento . " Y se manda a la direccion: " . $this->direccion->etiqueta();;
    }
}

?>