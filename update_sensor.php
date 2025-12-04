<?php
header('Content-Type: application/json; charset=utf-8');

require_once "db.php";
require_once "config.php";


if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    
    $_POST['sensor_name'] = $_GET['sensor_name'] ?? null;
    $_POST['value']       = $_GET['value'] ?? null;
    $_POST['unit']        = $_GET['unit'] ?? null;
}

if (!isset($_POST['sensor_name']) || !isset($_POST['value'])) {
    echo json_encode([
        "status"  => "error",
        "message" => "Missing sensor_name or value"
    ]);
    exit;
}

$sensor_name = trim($_POST['sensor_name']);   
$value       = floatval($_POST['value']);
$unit        = isset($_POST['unit']) ? trim($_POST['unit']) : ""; 

try {
    
    $stmt = $conn->prepare("
        INSERT INTO sensor_values (sensor_name, value, unit)
        VALUES (:sensor_name, :value, :unit)
    ");
    $stmt->execute([
        ':sensor_name' => $sensor_name,
        ':value'       => $value,
        ':unit'        => $unit
    ]);


    $stmt2 = $conn->prepare("
        UPDATE sensors
        SET value = :value, updated_at = NOW()
        WHERE sensor_type = :sensor_name
    ");
    $stmt2->execute([
        ':value'       => $value,
        ':sensor_name' => $sensor_name
    ]);

    echo json_encode([
        "status"  => "success",
        "message" => "Sensor value stored",
        "sensor"  => $sensor_name,
        "value"   => $value,
        "unit"    => $unit
    ]);

} catch (PDOException $e) {
    echo json_encode([
        "status"  => "error",
        "message" => $e->getMessage()
    ]);
}
