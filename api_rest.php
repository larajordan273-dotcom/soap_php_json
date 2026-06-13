<?php
/**
 * Web Service RESTful simple con PHP y JSON
 */

// Habilitar visualización de errores para depuración durante la tarea
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Establecer encabezados para permitir acceso y definir el tipo de contenido
// Capturamos el método de la petición
$method = $_SERVER['REQUEST_METHOD'];

// Lógica para manejar la petición
$response = [];
$status_code = 200;

switch ($method) {
    case 'POST':
        // Leer el cuerpo de la petición (stream)
        $input = json_decode(file_get_contents("php://input"), true);

        if (!empty($input['usuario']) && !empty($input['accion'])) {
            $response = [
                "status" => "success",
                "mensaje" => "Procesando " . $input['accion'] . " para el usuario " . $input['usuario'],
                "timestamp" => date("Y-m-d H:i:s")
            ];
            $status_code = 200;
        } else {
            $response = ["status" => "error", "mensaje" => "Datos insuficientes"];
            $status_code = 400;
        }
        break;

    case 'GET':
        $response = [
            "status" => "online",
            "servicio" => "API PHP-JSON",
            "version" => "1.0.0"
        ];
        break;

    default:
        $response = ["status" => "error", "mensaje" => "Método no soportado"];
        $status_code = 405;
        break;
}

// Retornar la respuesta en formato JSON
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST, GET");
http_response_code($status_code);

echo json_encode($response, JSON_PRETTY_PRINT);
exit;
