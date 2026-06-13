<?php
/**
 * Cliente para consumir el servicio SOAP anterior
 */

// Habilitar visualización de errores para depuración
ini_set('display_errors', 1);
error_reporting(E_ALL);

function callSoapManual($xml_request) {
    $url = "http://localhost/soap_php_json/soap_server.php";
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $xml_request);
    curl_setopt($ch, CURLOPT_HTTPHEADER, ["Content-Type: text/xml"]);
    $response = curl_exec($ch);
    curl_close($ch);
    
    // Extraer el valor de <return>
    preg_match('/<return>(.*)<\/return>/', $response, $matches);
    return $matches[1] ?? "Error en respuesta";
}

// 1. Probar Suma
$request_suma = '<?xml version="1.0" encoding="UTF-8"?>
<SOAP-ENV:Envelope xmlns:SOAP-ENV="http://schemas.xmlsoap.org/soap/envelope/">
  <SOAP-ENV:Body>
    <sumar>
      <a>15</a>
      <b>25</b>
    </sumar>
  </SOAP-ENV:Body>
</SOAP-ENV:Envelope>';

$resultadoSuma = callSoapManual($request_suma);
echo "<strong>Resultado de la suma (15 + 25):</strong> " . $resultadoSuma . "<br>";

// 2. Probar Saludo
$request_saludo = '<?xml version="1.0" encoding="UTF-8"?>
<SOAP-ENV:Envelope xmlns:SOAP-ENV="http://schemas.xmlsoap.org/soap/envelope/">
  <SOAP-ENV:Body>
    <saludar>
      <nombre>Ingeniero</nombre>
    </saludar>
  </SOAP-ENV:Body>
</SOAP-ENV:Envelope>';

$saludo = callSoapManual($request_saludo);
echo "<strong>Respuesta del servidor:</strong> " . $saludo;
echo "<br><br><small>(Nota: Ejecutado en modo compatibilidad sin extensión SOAP)</small>";
