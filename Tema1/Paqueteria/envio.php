<?php
abstract class Envio {
    private  $remitente;
    private  $destinatario;
    private  $peso;
    private  $destino;
    private  $seguro;
    private  $zona;

    public function __construct(
         $remitente,
         $destinatario,
         $peso,
         $destino,
         $seguro = false,
         $zona = null
    ) {
        $this->remitente = $remitente;
        $this->destinatario = $destinatario;
        $this->peso = $peso;
        $this->destino = $destino;
        $this->seguro = $seguro;
        $this->zona = $zona;
    }


     public function setRemitente($remitente) {
        $this->remitente = $remitente;
    }

    public function setDestinatario($destinatario) {
         $this->destinatario = $destinatario;
    }

    public function setPeso($peso) {
         $this->peso = $peso;
    }

    public function setDestino($destino) {
         $this->destino=$destino;
    }

    public function setSeguro($seguro) {
         $this->seguro=$seguro;
    }

    public function setZona($zona) {
      $this->zona=$zona;
    }


    public function getRemitente() {
        return $this->remitente;
    }

    public function getDestinatario() {
        return $this->destinatario;
    }

    public function getPeso() {
        return $this->peso;
    }

    public function getDestino() {
        return $this->destino;
    }

    public function tieneSeguro() {
        return $this->seguro;
    }

    public function getZona() {
        return $this->zona;
    }

    abstract public function calcularCosto(): float;
}
?>
