<?php
require_once "Pago.php";  // vamos a usar la clase pago

class PagoConPayPal extends Pago { // heredamos la clase Pago
    private $email; // creamos la variable email

    public function __construct(float $monto, string $email) { // constructor que setea el monto desde Pago y el email
        parent::__construct($monto);
        $this->email = $email;
    }

    public function procesarPago(): bool { // funcion para que retorne true o false si el pago fue exitoso, acá iria la transaccion como tal
        echo "Procesando pago con PayPal para {$this->email} por $this->monto\n";
        return true;
    }
}
