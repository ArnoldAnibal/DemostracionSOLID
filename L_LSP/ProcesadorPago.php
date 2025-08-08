<?php
class ProcesadorPago {  // este es un tipo interfaz que usa la clase Pago en base al tipo de pago que usemos, es un intermediario o corrdinador que delega el procesamiento real al obejto pago
    public function procesar(Pago $pago) {
        return $pago->procesarPago();
    }
}
