<?php
require_once 'envio.php';
require_once 'constants.php';

 class EnvioExpress extends Envio{

     public function calcularCosto(): float {
        $peso = $this->getPeso();
        $base = EXPRESS_PRECIO_BASE_POR_KG * $peso;

        if ($peso > EXPRESS_PESO_LIMITE_RECARGO) {
            $base += EXPRESS_RECARGO_EXTRA_POR_KG * $peso;
        }
        $multiplicador = MULTIPLICADOR_NACIONAL;
        if ($this->getDestino() === 'internacional') {
            switch ($this->getZona()) {
                case 'A': $multiplicador = MULTIPLICADOR_ZONA_A; break;
                case 'B': $multiplicador = MULTIPLICADOR_ZONA_B; break;
                case 'C': $multiplicador = MULTIPLICADOR_ZONA_C; break;
            }
        }

        $subtotal = $base * $multiplicador;
        if ($this->tieneSeguro()) {
            $subtotal *= RECARGO_SEGURO;
        }

        return round($subtotal, 2);
    }
}
?>