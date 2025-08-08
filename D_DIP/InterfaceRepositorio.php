<?php

// esta interfaz nos ayuda a definir un tipo contrato que cualquier repositorio debe cumplir para poder ser usado por el sistema

interface InterfaceRepositorio {
    public function guardar(Pedido $pedido);  // aca obligamos que cualquier clase que lo implemente tiene que tener un metodo que se llame guardar, tiene que ser publico y llevar un parametro de la clase Pedido llamado pedido
}
