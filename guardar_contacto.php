<?php
require 'data/conexion.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: contacto.php?error=1');
    exit;
}

$nombre = trim($_POST['nombre'] ?? '');
$correo = trim($_POST['correo'] ?? '');
$asunto = trim($_POST['asunto'] ?? '');
$fecha = trim($_POST['fecha'] ?? '');
$comentario = trim($_POST['comentario'] ?? '');

// Validar rápido
if (strlen($nombre) < 3 || 
    !filter_var($correo, FILTER_VALIDATE_EMAIL) ||
    strlen($asunto) < 3 ||
    strlen($comentario) < 3 ||
    empty($fecha)) {

    header('Location: contacto.php?error=1');
    exit;
}

try {
    $db = new DBGestionLibreria();
    $reflection = new ReflectionClass($db);
    $method = $reflection->getMethod('getConexion');
    $method->setAccessible(true); 
    $pdo = $method->invoke($db);

    $sql = "INSERT INTO contacto (nombre, correo, asunto, fecha, comentario)
        VALUES (:nombre, :correo, :asunto, :fecha, :comentario)";
        
    $stmt = $pdo->prepare($sql);
    
    $result = $stmt->execute([
    ':nombre'     => $nombre,
    ':correo'     => $correo,
    ':asunto'     => $asunto,
    ':fecha'      => $fecha . " 00:00:00", // DATETIME válido
    ':comentario' => $comentario]);


    if ($result) {
        header('Location: contacto.php?exito=1');
        exit;
    } else {
        header('Location: contacto.php?error=1');
        exit;
    }

} catch (Exception $e) {
    header('Location: contacto.php?error=1');
    exit;
}
