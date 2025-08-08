<?php

// clase que muestra un pedido y tiene la logica basica

class Pedido {
    // estas son las propiedades del pedido
    private $id;
    private $productos = [];
    private $total = 0;

    // este es un constructor que recibe el id
    public function __contruct($id){
        $this->id = $id;  // guardamos el id que viene del pedido
    }

    // agregamos un producto al pedido
    public function agregarproducto($producto, $precio){
        $this->productos[] = $producto; // guardamos el nombre de cada producto
        $this->total += $precio; // aca sumamos el precio al total
    }

    // obtener el total del pedido
    public function obtenerTotal(){
        return $this->total; // retornamos el total obtenido
    }

    // obtenemos el ID del pedido
    public function obtenerId(){
        return $this->id;  // retornamos el id
    }

}