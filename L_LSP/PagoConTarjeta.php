<?php
require_once "Pago.php";  // vamos a usar la clase Pago

class PagoConTarjeta extends Pago {  // heredamos la clase Pago
    private $numeroTarjeta;  // creamos la variable numbero de tarjeta

    public function __construct(float $monto, string $numeroTarjeta) {  // constructor que setea el monto desde Pago y el numero de tarjeta
        parent::__construct($monto);
        $this->numeroTarjeta = $numeroTarjeta;
    }

    public function procesarPago(): bool {  // funcion para que retorne true o false si el pago fue exitoso, acá iria la transaccion como tal
        echo "Procesando pago con tarjeta {$this->numeroTarjeta} por $this->monto\n";
        return true;
    }
}
