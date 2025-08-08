<?php
// aqui hacemos un manejo simple de rutas con el endpoint ?action=
// en este ejemplo podriamos agregar mas acciones al añadir un pedido como enviar un mensaje por sms que seria otro archivo o
require_once "Pedido.php";
require_once "PedidoRepository.php";
require_once "NotificadorEmail.php";

header('Content-Type: application/json');

$action = $_GET['action'] ?? '';

if ($action === 'crear_pedido' && $_SERVER['REQUEST_METHOD'] === 'POST') {  // si la peticion es post y el endpoint es crear pedido
    $data = json_decode(file_get_contents('php://input'), true);  // descriframos el json
    if (!isset($data['id']) || !isset($data['productos'])) {  // si falta algun termino com el id o los productos
        http_response_code(400);  // codigo de postman como error
        echo json_encode(["error" => "Faltan campos id o productos"]);  // mensaje
        exit;
    }
    $pedido = new Pedido($data['id']);  // declaramos la variable pedido como el id que venga en el json data
    foreach ($data['productos'] as $prod) {  // ciclo que agrega cada grupo de productos que tengan sus valores nombre y precio
        $pedido->agregarProducto($prod['nombre'], $prod['precio']);
    }

    $repo = new PedidoRepository();  // hacemos instancia al repositorio
    $repo->guardar($pedido);  //  hacemos uso de la clase guardar y le enviamos el objeto pedido

    $notificador = new NotificadorEmail();  // hacemos instancia a la clase notificador
    $notificador->enviarConfirmacion($pedido); // hacemos uso de la clase enviar confirmacion y se le envia el objeto pedido

    echo json_encode([  // aca mostramos un menjaje en json
        "mensaje" => "Pedido procesado",
        "total" => $pedido->obtenerTotal()  // hacemos uso o instanciamos la clase pedido y usamos la clase obtenertotal
    ]);
    exit;
}else{

http_response_code(404);  // codigo de error por si mandan algo que no sea crear pedido
echo json_encode(["error" => "Accion no encontrada"]);

}