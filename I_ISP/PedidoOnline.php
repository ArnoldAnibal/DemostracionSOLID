<?php

// usaremos la interfaz para pedidos y envios porque un pedido online si lleva pedido
require_once "InterfacePedido.php";
require_once "InterfaceEnvio.php";

class PedidoOnline implements InterfacePedido, InterfaceEnvio { // creamos la clase de pedido online pero tambien implementamos la interfaz de pedidos y la interfaz de envios
    private $direccion;  // creamos la variable privada de direccion

    public function __construct(string $direccion) {  // constructor para setear esta variable
        $this->direccion = $direccion;
    }

    public function procesarPago(float $monto): bool {  // hacemos uso de la clase procesar pago de la interfaz de pedido y esperamos un booleano
        echo "Pago procesado por $monto para pedido online\n";
        return true;
    }

    public function enviar(): string {  // hacemos uso de la clase enviar de la interfaz de envio y esperamos un string con la dirección
        return "Enviado a la dirección {$this->direccion}";
    }
}
