<?php
require_once "db.php";
require_once "config.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(["status" => "error", "message" => "Invalid request method"]);
    exit;
}

$room_id     = $_POST['room_id']     ?? '';
$device_name = $_POST['device_name'] ?? '';
$device_type = $_POST['device_type'] ?? '';

if (empty($room_id) || empty($device_name)) {
    echo json_encode(["status" => "error", "message" => "Room ID and Device Name are required"]);
    exit;
}

try {
    $stmt = $conn->prepare(
        "INSERT INTO devices (room_id, device_name, device_type) 
         VALUES (:room_id, :device_name, :device_type)"
    );
    $stmt->execute([
        ':room_id'     => $room_id,
        ':device_name' => $device_name,
        ':device_type' => $device_type
    ]);

    echo json_encode(["status" => "success", "message" => "Device added successfully"]);
} catch (PDOException $e) {
    echo json_encode([
        "status"  => "error",
        "message" => "Database error: " . $e->getMessage()
    ]);
}
?>
