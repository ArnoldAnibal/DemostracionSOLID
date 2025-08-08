<?php
require_once "InterfaceRepositorio.php"; // haremos uso de la interfaz para poder usar el sistema

class PedidoRepositorioMemoria implements InterfaceRepositorio { // implementamos la interfaz
    private $almacen = [];  // creamos nuestro array llamado almacen

    public function guardar(Pedido $pedido) { // aca cumplimos con el contrato que debemos cumplir para usar el sistema, tambien recibimos el objeto pedido de la clase pedido
        $this->almacen[$pedido->obtenerId()] = $pedido->obtenerProductos();  // en base a la id, guardamos el array de productos
        echo "Pedido guardado en memoria.\n";
    }

    public function obtenerPedidos() {
        return $this->almacen;
    }
}
