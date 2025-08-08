<?php
interface DescuentoInterface {  // interfaz para aplicar un descuento
    public function aplicarDescuento(float $monto): float;
}
