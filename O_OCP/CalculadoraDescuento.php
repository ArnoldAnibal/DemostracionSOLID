<?php

class CalculadoraDescuento {
    private $descuento;  // creamos la variable descuento

    public function __construct(DescuentoInterface $descuento) {  // tenemos el constructor para preparar el objeto
        $this->descuento = $descuento;
    }

    public function calcular(float $monto): float {  // funcion para tomar un monto con decimales y retornar lo mismo
        return $this->descuento->aplicarDescuento($monto);
    }
}
