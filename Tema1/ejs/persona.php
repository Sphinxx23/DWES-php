<?php
include_once "address.php";
 class Persona{

    public $nombre;
    public $telefono;
    public $email;
    public Address $direccion;

    public function __construct( $nombre, $telefono, $email, $direccion) {
        $this->nombre = $nombre;
        $this->telefono = $telefono;
        $this->email = $email;
        $this->direccion= $direccion;
    }


    public function hacerCompra($precio){
        echo "Comprando... Hemos gastado: " . $precio  ;

    }
}




?>