<?php
class Pedido {  // clase Pedido para llevar la logica del pedido
    private $id;
    private $productos = [];

    public function __construct($id) {  // el constructor para setear el id
        $this->id = $id;
    }

    public function agregarProducto(string $producto) {  // agrego el string que reciba como parametro al array llamado productos
        $this->productos[] = $producto;
    }

    public function obtenerId() {  // metodo para obtener el id
        return $this->id;
    }

    public function obtenerProductos() {  // metodo para obtener los productos
        return $this->productos;
    }
}
