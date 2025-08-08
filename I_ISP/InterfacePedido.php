<?php
// esta interfaz actuaria como intermediario para manejar la logica de pedido
interface InterfacePedido {
    public function procesarPago(float $monto): bool;
}
