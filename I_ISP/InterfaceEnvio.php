<?php  
// esta interfaz actuaria como intermediario para manejar la logica de envio
interface InterfaceEnvio {
    public function enviar(): string;
}
