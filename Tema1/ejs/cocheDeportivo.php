<?php
include "coche.php";
class CocheDeportivo extends Coche{

    public $velMax;

    public function __construct( $marca, $modelo, $ano, $velMax) {
        parent::__construct($marca, $modelo, $ano);
        $this->velMax = $velMax;       
    }


    public function acelerar(){
        echo "Acelerando brrrrrrruuuuuuuuummmm ";
    }
}


    $nuevoCoche = new CocheDeportivo("porsche", "911", 2010, 220);
    $nuevoCoche->arrancar();
    echo "</br>";
    $nuevoCoche->acelerar();

?>