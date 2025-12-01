<?php

class Address{

    public $direccion;
    public $ciudad;
    public $pais;

    public function __construct( $direccion, $ciudad, $pais) {
        $this->direccion = $direccion;
        $this->ciudad =$ciudad;
        $this->pais=$pais;
        
    }

    public function validar_dir(){
        if(empty($this->direccion) || empty($this->ciudad) ||empty($this->pais)){
            echo "Direccion invalida";
        }else{
            echo "Direccion validas";
        }
    }

    public function etiqueta(){
        return "Mandado a " . $this->direccion ." " . $this->ciudad ." " . $this->pais;
    
    }

}

?>