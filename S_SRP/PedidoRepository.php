<?php

// clase que se encarga solo de guardar o recuperar pedidos

class PedidoRepository{
    // guardamos los pedidos en la base de datos, pero aca no lo hacemos porque no hay conexion a base de datos
    
    public function guardar(Pedido $pedido){
        // en esta funcion hariamos la parte de mysql para guardar el registro
        echo "Pedido con ID {$pedido->obtenerId()} guardado con exito. \n";
    }
}