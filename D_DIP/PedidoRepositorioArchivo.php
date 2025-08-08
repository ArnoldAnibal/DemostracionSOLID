<?php
require_once "InterfaceRepositorio.php";  // haremos uso de la interfaz para poder usar el sistema

class PedidoRepositorioArchivo implements InterfaceRepositorio {  // implementamos la interfaz
    private $archivo;  // creamos un metodo llamado archivo

    public function __construct($archivo) {  // constructor para settear el objeto archivo
        $this->archivo = $archivo;
    }

    public function guardar(Pedido $pedido) {  // aca cumplimos con el contrato que debemos cumplir par ausar el sistema
        $data = $pedido->obtenerId() . ": " . implode(", ", $pedido->obtenerProductos()) . "\n"; // aca obtenemos el id del pedido y tambien devolvemos un array de los productos. El implode nos esta ayudando a convertir el arrat a string separado por comas
        file_put_contents($this->archivo, $data, FILE_APPEND);  // añade la informacion al archivo sin borrar lo que ya esta
        echo "Pedido guardado en archivo.\n";
    }
}
