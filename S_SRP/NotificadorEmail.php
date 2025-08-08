<?php

// esta clase es encargada solo de enviar notificaciones

class NotificadorEmail {
    public function enviarConfirmacion(Pedido $pedido){
        // aca simulamos el envio de correo
        echo "Correo enviado para el pedido con ID {$pedido->obtenerId()}. Confirmado!. \n";
    }
}