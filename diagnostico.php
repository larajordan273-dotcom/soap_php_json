<?php
/**
 * Script de diagnóstico para verificar la configuración de SOAP
 */
echo "<h1>Diagnóstico de Configuración PHP</h1>";
echo "<strong>Estado de la extensión SOAP:</strong> " . (extension_loaded('soap') ? "<span style='color:green'>ACTIVA ✅</span>" : "<span style='color:red'>INACTIVA ❌</span>") . "<br>";
echo "<strong>Ruta del php.ini cargado:</strong> " . php_ini_loaded_file() . "<br>";
echo "<strong>Estado de OpenSSL (Requerido por SOAP):</strong> " . (extension_loaded('openssl') ? "<span style='color:green'>ACTIVA ✅</span>" : "<span style='color:red'>INACTIVA ❌</span>") . "<br>";

echo "<h2>Verificación de Rutas</h2>";
$extDir = ini_get('extension_dir');
echo "<strong>Directorio de extensiones (extension_dir):</strong> <code>$extDir</code><br>";

// Verificar si el archivo físico existe en el disco
$dllPath = $extDir . DIRECTORY_SEPARATOR . 'php_soap.dll';
echo "<strong>Archivo php_soap.dll:</strong> " . (file_exists($dllPath) ? "<span style='color:green'>ENCONTRADO en la carpeta ext ✅</span>" : "<span style='color:red'>NO ENCONTRADO ❌ (Revisa tu instalación de XAMPP)</span>") . "<br>";

echo "<h2>Dependencias de Sistema</h2>";
$phpDir = realpath(dirname(php_ini_loaded_file()));
$cryptoDll = glob($phpDir . DIRECTORY_SEPARATOR . "libcrypto-*.dll");
$sslDll = glob($phpDir . DIRECTORY_SEPARATOR . "libssl-*.dll");

echo "<strong>Librerías de soporte (OpenSSL):</strong> " . 
    (!empty($cryptoDll) && !empty($sslDll) ? "<span style='color:green'>PRESENTES ✅</span>" : "<span style='color:red'>FALTANTES ❌</span>") . "<br>";

echo "<hr>";
echo "<h3>Pasos a seguir:</h3>";
echo "1. <strong>VERIFICACIÓN MANUAL:</strong> Abre <code>C:\xampp\php\php.ini</code> y confirma que estas dos líneas NO tengan punto y coma:<br>";
echo "<pre>extension=openssl\nextension=soap</pre>";
echo "2. <strong>RUTAS ABSOLUTAS:</strong> Si sigue fallando, prueba usar la ruta completa en el php.ini:<br>";
echo "<code>extension=\"C:\xampp\php\ext\php_soap.dll\"</code><br>";
echo "3. <strong>LOG DE ERRORES:</strong> En XAMPP, haz clic en el botón <strong>Logs</strong> de Apache y abre <strong>error.log</strong>. Busca líneas que digan <i>'Unable to load dynamic library'</i>. Si no ves nada, es que el archivo que editaste no es el que Apache está usando.<br>";
echo "4. <strong>PERMISOS:</strong> Si instalaste XAMPP en Archivos de Programa, muévelo a <code>C:\xampp</code> para evitar bloqueos de Windows.<br><br>";
echo "<a href='index.html'>Volver a la consola de pruebas</a>";
?>