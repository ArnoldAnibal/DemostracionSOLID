<?php
require_once "DescuentoInterface.php";   // usamos la interfaz de descuento

class DescuentoPorcentaje implements DescuentoInterface {
    private $porcentaje;   // creamos el objeto con el porcentaje

    public function __construct(float $porcentaje) {   // constructor para tener un porcentaje
        $this->porcentaje = $porcentaje;
    }

    public function aplicarDescuento(float $monto): float {
        return $monto - ($monto * $this->porcentaje / 100); // hacemos el calculo del monto por el porcentaje dividijo en 100
    }
}