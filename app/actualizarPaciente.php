<?php
require_once '../conexion/db.php';

// recibir datos por JSON
$request = json_decode(file_get_contents("php://input"), true);

$id = $request['id'] ?? null;
$nombre = $request['nombre'] ?? '';
$correo = $request['correo'] ?? '';
$telefono = $request['telefono'] ?? '';
$fecha_nacimiento = $request['fecha_nacimiento'] ?? '';

if ($id === null) {
    echo json_encode(['error' => 'ID no proporcionado']);
    exit;
}

$consulta = "UPDATE pacientes SET nombre = :nombre, correo = :correo, telefono = :telefono, fecha_nacimiento = :fecha_nacimiento WHERE id = :id";
$stmt = $conn->prepare($consulta);
$stmt->bindParam(':id', $id);
$stmt->bindParam(':nombre', $nombre);
$stmt->bindParam(':correo', $correo);
$stmt->bindParam(':telefono', $telefono);
$stmt->bindParam(':fecha_nacimiento', $fecha_nacimiento);
$stmt->execute();

echo json_encode(['message' => 'Paciente actualizado correctamente']);
?>