<?php

// en este ejemplo haremos que cada tipo de pedido tenga su propia interfaz
require_once "PedidoOnline.php";
require_once "PedidoLocal.php";

header('Content-Type: application/json');

$action = $_GET['action'] ?? '';

if ($action === 'pedido_online' && $_SERVER['REQUEST_METHOD'] === 'POST') {// si la peticion es post y el endpoint es pedido online
    $data = json_decode(file_get_contents('php://input'), true); // descriframos el json
    if (!isset($data['monto']) || !isset($data['direccion'])) { // si falta algun termino como el monto, o la direccion
        http_response_code(400); // codigo de postman como error
        echo json_encode(["error" => "Faltan monto o direccion"]);
        exit;
    }
    $pedido = new PedidoOnline($data['direccion']);  // hacemos instancia a la interfaz para pedidos online y se le envia la dirección que esta dentro del objeto data
    $pago = $pedido->procesarPago($data['monto']);  // enviamos el monto del objeto data a la clase procesarPago dentro de la interfaz pedido online
    $envio = $pedido->enviar(); // hacemos uso de la clase enviar en la interfaz pedidos online

    echo json_encode([  // armamos la respuesta en json con los resuldatos de las clases de arriba
        "pago" => $pago,
        "envio" => $envio
    ]);
    exit;
}

if ($action === 'pedido_local' && $_SERVER['REQUEST_METHOD'] === 'POST') { // si la peticion es post y el endpoint es pedido local
    $data = json_decode(file_get_contents('php://input'), true); // descriframos el json
    if (!isset($data['monto'])) { // si falta el campo monto 
        http_response_code(400); // codigo de postman como error
        echo json_encode(["error" => "Falta monto"]);
        exit;
    }
    $pedido = new PedidoLocal(); // hacemos instancia a la interfaz para pedidos locales
    $pago = $pedido->procesarPago($data['monto']); // enviamos el monto del objeto data a la clase procesarPago dentro de la interfaz pedido online

    echo json_encode([ // armamos la respuesta en json con los resuldatos de las clases de arriba
        "pago" => $pago,
        "mensaje" => "Pedido local no requiere envío"
    ]);
    exit;
}

http_response_code(404);
echo json_encode(["error" => "Accion no encontrada"]);
