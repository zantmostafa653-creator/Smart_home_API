<?php
require_once "db.php";
require_once "config.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(["status" => "error", "message" => "Invalid request method"]);
    exit;
}

$device_id = $_POST['device_id'] ?? '';

if (empty($device_id)) {
    echo json_encode(["status" => "error", "message" => "Device ID is required"]);
    exit;
}

try {
    $stmt = $conn->prepare("DELETE FROM devices WHERE device_id = :device_id");
    $stmt->execute([':device_id' => $device_id]);

    echo json_encode(["status" => "success", "message" => "Device deleted successfully"]);
} catch (PDOException $e) {
    echo json_encode([
        "status"  => "error",
        "message" => "Database error: " . $e->getMessage()
    ]);
}
?>
