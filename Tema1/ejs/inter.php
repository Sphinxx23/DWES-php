<?php

interface Calculos {
    public function Area(): float;
    public function Perimetro(): float;
}

class Circulo implements Calculos {
    public $radio = 5;
    public $PI = 3.14;

    public function Area(): float {
        $resultado = $this->radio * $this->radio * $this->PI;
        return $resultado;
    }

    public function Perimetro(): float {
        $resultado = 2 * $this->radio * $this->PI;
        return $resultado;
    }
}

$circ = new Circulo();
echo "Área: " . $circ->Area() . "<br>";
echo "Perímetro: " . $circ->Perimetro();

?>
