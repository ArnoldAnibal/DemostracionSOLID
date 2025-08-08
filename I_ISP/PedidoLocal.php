<?php
require_once "InterfacePedido.php";  // usaremos la interfaz para pedidos

class PedidoLocal implements InterfacePedido { // creamos la clase de pedido locales pero tambien implementamos la interfaz de pedidos 
    public function procesarPago(float $monto): bool {  // hacemos uso del metodo para procesar el pago y retorna un booleano, esto está en la interfaz de pedido
        echo "Pago procesado por $monto para pedido local\n";
        return true;
    }
}
