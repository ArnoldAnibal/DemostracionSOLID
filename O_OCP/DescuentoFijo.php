<?php
require_once "DescuentoInterface.php";  // usamos la interfaz de descuento

class DescuentoFijo implements DescuentoInterface {
    private $cantidad;  // creamos el objeto con la cantidad

    public function __construct(float $cantidad) {    // constructor para tener una cantidad en decimales
        $this->cantidad = $cantidad;
    }

    public function aplicarDescuento(float $monto): float {
        return max(0, $monto - $this->cantidad);  // hacemos el calculo del monto menos la cantidad de descuento fijo y se retorna en decimales.
    }
}
