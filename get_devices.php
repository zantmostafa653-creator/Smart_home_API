<?php
require_once "db.php";
require_once "config.php";

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    echo json_encode(["status" => "error", "message" => "Invalid request method"]);
    exit;
}

$room_id = $_GET['room_id'] ?? '';

if (empty($room_id)) {
    echo json_encode(["status" => "error", "message" => "Room ID is required"]);
    exit;
}

try {
    $stmt = $conn->prepare(
        "SELECT device_id, device_name, device_type, status, created_at
         FROM devices
         WHERE room_id = :room_id"
    );
    $stmt->execute([':room_id' => $room_id]);

    $devices = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode(["status" => "success", "devices" => $devices]);
} catch (PDOException $e) {
    echo json_encode([
        "status"  => "error",
        "message" => "Database error: " . $e->getMessage()
    ]);
}
?>
