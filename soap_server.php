<?php
/**
 * Servidor SOAP en PHP (Modo non-WSDL)
 */

// Habilitar visualización de errores para depuración
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Capturamos el XML de la petición
$xml_post = file_get_contents("php://input");

if (empty($xml_post)) {
    die("Servidor SOAP activo. Esperando peticiones XML...");
}

// Procesamos el XML manualmente
$clean_xml = str_ireplace(['SOAP-ENV:', 'SOAP:'], '', $xml_post);
$xml = simplexml_load_string($clean_xml);

// Identificar la función solicitada (sumar o saludar)
$body = $xml->Body;
$metodo = "";
$resultado = "";

if (isset($body->sumar)) {
    $a = (float)$body->sumar->a;
    $b = (float)$body->sumar->b;
    $resultado = $a + $b;
    $metodo = "sumarResponse";
} elseif (isset($body->saludar)) {
    $nombre = (string)$body->saludar->nombre;
    $resultado = "Hola $nombre, este es un mensaje desde el servidor SOAP (Modo Manual).";
    $metodo = "saludarResponse";
}

// Generar la respuesta en formato SOAP Envelope
header("Content-Type: text/xml; charset=utf-8");
$response_xml = '<?xml version="1.0" encoding="UTF-8"?>
<SOAP-ENV:Envelope xmlns:SOAP-ENV="http://schemas.xmlsoap.org/soap/envelope/">
  <SOAP-ENV:Body>
    <' . $metodo . '>
      <return>' . $resultado . '</return>
    </' . $metodo . '>
  </SOAP-ENV:Body>
</SOAP-ENV:Envelope>';

echo $response_xml;
