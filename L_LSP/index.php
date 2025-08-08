<?php

// en este ejemplo podriamos agregar mas metodos de pago para que la clase de pago lo maneje sin problema
require_once "PagoConTarjeta.php";
require_once "PagoConPayPal.php";
require_once "ProcesadorPago.php";

header('Content-Type: application/json');

$action = $_GET['action'] ?? '';

if ($action === 'pagar' && $_SERVER['REQUEST_METHOD'] === 'POST') { // si la peticion es post y el endpoint es pagar
    $data = json_decode(file_get_contents('php://input'), true); // descriframos el json

    if (!isset($data['monto']) || !isset($data['metodo'])) { // si falta algun termino como el monto, o el metodo
        http_response_code(400);  // codigo de postman como error
        echo json_encode(["error" => "Faltan campos monto o metodo"]);
        exit;
    }

    $monto = (float)$data['monto'];  // obtenemos el campo monto del objeto, esto es con decimales
    $metodo = $data['metodo'];  // obtenemos el campo metodo del objeto

    $procesador = new ProcesadorPago();  // hacemos instancia a la clase procesador pago

    if ($metodo === 'tarjeta') {  // si pagaran con tarjeta
        if (!isset($data['numeroTarjeta'])) {  // si no existe el numero de tarjeta
            http_response_code(400);
            echo json_encode(["error" => "Falta numeroTarjeta"]);
            exit;
        }
        $pago = new PagoConTarjeta($monto, $data['numeroTarjeta']);  // si si existe, enviaremos el monto y el numero de tarjeta a la clase pago con tarjeta
    } elseif ($metodo === 'paypal') {  // si pgan con paypal
        if (!isset($data['email'])) {  // si no existe el email
            http_response_code(400);
            echo json_encode(["error" => "Falta email"]);
            exit;
        }
        $pago = new PagoConPayPal($monto, $data['email']);   // si si existe, enviaremos el monto y el email a la clase pago con paypal para procesar el pago
    } else {
        http_response_code(400);
        echo json_encode(["error" => "Metodo de pago no soportado"]);
        exit;
    }

    $resultado = $procesador->procesar($pago);

    echo json_encode([
        "exito" => $resultado,
        "mensaje" => "Pago procesado con éxito usando {$metodo}"
    ]);
    exit;
}

http_response_code(404);
echo json_encode(["error" => "Accion no encontrada"]);
