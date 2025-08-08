<?php
// esta clase que representa un pedido básico
class Pedido {

    // estas son las propiedades del pedido
    private $id;
    private $productos = [];
    private $total = 0;

     // este es un constructor que recibe el id
    public function __construct($id) {
        $this->id = $id;
    }

    // agregamos un producto al array u objeto productos   
    public function agregarProducto($producto, $precio) {
        $this->productos[] = $producto; // guardamos el nombre de cada producto
        $this->total += $precio; // aca sumamos el precio al total
    }

     // obtener el total del pedido
    public function obtenerTotal() {
        return $this->total;
    }

        // obtenemos el ID del pedido
    public function obtenerId() {
        return $this->id;  // retornamos el id
    }
}
