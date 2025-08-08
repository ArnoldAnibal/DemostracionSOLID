<?php
// haremos uso de la clase de pedido y la conexión por la interfaz
// es un tipo de intermediario entre la logica del negocio y como guardamos los datos
require_once "Pedido.php";
require_once "InterfaceRepositorio.php";

class PedidoServicio {
    private $repositorio;  // aca declaramos una propiedad privada que sera un objeto enviado por la interfaz

    public function __construct(InterfaceRepositorio $repositorio) {
        $this->repositorio = $repositorio;  // aca estamos haciendo una inyeccion de dependdencias que estamos usando clases enviadas por la interfaz
    }

    public function procesarPedido(Pedido $pedido) {  // metodo para procesar un pedido
        $this->repositorio->guardar($pedido);
    }
}
