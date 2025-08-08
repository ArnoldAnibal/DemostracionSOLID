<?php

// En este ejemplo usaremos distintas interfaces o repositorios abstractos para poder manejar aspectos grandes del codigo sin perjudicar el proyecto en su totalidad
require_once "Pedido.php";
require_once "PedidoRepositorioMemoria.php";
require_once "PedidoRepositorioArchivo.php";
require_once "PedidoServicio.php";

header('Content-Type: application/json');

$action = $_GET['action'] ?? '';

if ($action === 'guardar_pedido' && $_SERVER['REQUEST_METHOD'] === 'POST') { // si la peticion es post y el endpoint es guardar pedido
    $data = json_decode(file_get_contents('php://input'), true); // desciframos el json
    if (!isset($data['id']) || !isset($data['productos'])) { // si falta algun termino como el id, o el producto o lista de productos
        http_response_code(400); // codigo de error de postman
        echo json_encode(["error" => "Faltan campos id o productos"]);
        exit;
    }

    $pedido = new Pedido($data['id']);  // estoy haciendo una instancia de la clase pedido y estoy enviando el id como parametro
    foreach ($data['productos'] as $prod) {  // con un ciclo estamos sacando cada producto del data, se esta nombrando prod y luego estoy usando el metodo agregar producto para procesar cada producto
        $pedido->agregarProducto($prod);
    }

    $tipo = $data['tipo_repositorio'] ?? 'memoria';  // obtenemos el tipo de guardado que quiero hacer pero si es nulo, usare memoria por default

    if ($tipo === 'archivo') {  // si el tipo de repositorio es archivo, voy a hacer una instancia al repositorio archivo y le envio el nombre del archivo como un parametro
        $repositorio = new PedidoRepositorioArchivo("pedidos.txt");
    } else {  // si no, inicio el repositorio de memoria ya que esta por default
        $repositorio = new PedidoRepositorioMemoria();
    }

    $servicio = new PedidoServicio($repositorio);  // hago una instancia a la clase de pedidio servicio y le envio como parametro el result de los repositorios de arriva
    $servicio->procesarPedido($pedido);  // el id del pedido luego lo mando como parametro a la funcion procesar pedido dentro de la clase pedido servicio

    echo json_encode([  // armo la respuesta
        "mensaje" => "Pedido procesado con repositorio $tipo",
        "pedido_id" => $pedido->obtenerId(),
        "productos" => $pedido->obtenerProductos()
    ]);
    exit;
}

http_response_code(404);
echo json_encode(["error" => "Accion no encontrada"]);
