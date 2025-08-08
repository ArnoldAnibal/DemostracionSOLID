<?php
abstract class Pago {  // creamos la clase, es abstract porque otras clases heredaran de ella, usando el extend y no el new
    protected $monto;  // esta propiedad no es publica pero si se puede usar en esta clase y en clases que la hereden

    public function __construct(float $monto) {  // el constructor recibira un parametro con decimales
        $this->monto = $monto;
    }

    abstract public function procesarPago(): bool;  //aca declaramos un metodo abstracto que heredara todas las clases de esta clase, y se retorna un true or false. con esto obligamos que cada tipo de pago defina como se procese el pago
}
