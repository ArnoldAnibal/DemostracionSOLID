<?php
// en este ejemplo podriamos agregar otro tipo de descuento y aplciarlo al calculo que ya existe
// aqui hacemos un manejo simple de rutas con el endpoint ?action=
require_once "Pedido.php";
require_once "DescuentoPorcentaje.php";
require_once "DescuentoFijo.php";
require_once "CalculadoraDescuento.php";

header('Content-Type: application/json');

$action = $_GET['action'] ?? '';

if ($action === 'descuento' && $_SERVER['REQUEST_METHOD'] === 'POST') {  // si la peticion es post y el endpoint es descuento
    $data = json_decode(file_get_contents('php://input'), true); // descriframos el json
    if (!isset($data['monto']) || !isset($data['tipo']) || !isset($data['valor'])) { // si falta algun termino como el monto, tipo o valor
        http_response_code(400);  // codigo de postman como error
        echo json_encode(["error" => "Faltan campos monto, tipo o valor"]);  // mensaje
        exit;
    }

    $monto = (float)$data['monto'];  // obtenemos el campo monto del objeto, esto es con decimales
    $tipo = $data['tipo']; // obtenemos el campo tipo del objeto
    $valor = (float)$data['valor']; // obtenemos el campo monto del valor, esto es con decimales

    if ($tipo === 'porcentaje') {  // si el endpoint es porcentaje
        $descuento = new DescuentoPorcentaje($valor);  // usaremos una instancia de la clase descuento porcentaje y le enviamos el objeto valor
    } elseif ($tipo === 'fijo') {
        $descuento = new DescuentoFijo($valor); // usaremos una instancia de la clase descuento fijo y le enviamos el objeto valor
    } else {
        http_response_code(400);
        echo json_encode(["error" => "Tipo de descuento no soportado"]);
        exit;
    }

    $calculadora = new CalculadoraDescuento($descuento);  // ya que tenemos seteado que clase usaremos en base al tipo de descuento, el return lo pondermos en la variable calculadora
    $nuevoMonto = $calculadora->calcular($monto); // le envio el monto a la calse calculadora descuento en su funcion calcular

    echo json_encode([  // aca mostramos o armamos la respuesta en  json
        "monto_original" => $monto,
        "monto_con_descuento" => $nuevoMonto
    ]);
    exit;
}

http_response_code(404);
echo json_encode(["error" => "Accion no encontrada"]);
