<?php
require_once 'envio.php';
require_once 'constants.php';

 class EnvioFragil extends Envio{

     public function calcularCosto(): float {
        $base = FRAGIL_PRECIO_BASE_POR_KG * $this->getPeso();

        $base += FRAGIL_CARGO_FIJO;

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