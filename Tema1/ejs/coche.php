<?php

 class Coche{

    public $marca;
    public $modelo;
    public $ano;

    public function __construct( $marca, $modelo, $ano) {
        $this->marca = $marca;
        $this->modelo = $modelo;
        $this->ano = $ano;
    }


    public function arrancar(){
        echo "Arrancando motor";
    }
}


    $nuevoCoche = new Coche("ford", "focus", 2000);
    $nuevoCoche->arrancar();


?>