<?php
require_once "db.php";
require_once "config.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(["status" => "error", "message" => "Invalid request method"]);
    exit;
}

$device_id = $_POST['device_id'] ?? '';
$status    = $_POST['status']    ?? '';

if (empty($device_id) || empty($status) || !in_array($status, ['ON', 'OFF'])) {
    echo json_encode([
        "status"  => "error",
        "message" => "Device ID and valid status (ON/OFF) are required"
    ]);
    exit;
}

try {
    $stmt = $conn->prepare(
        "UPDATE devices SET status = :status WHERE device_id = :device_id"
    );
    $stmt->execute([
        ':status'    => $status,
        ':device_id' => $device_id
    ]);

    echo json_encode(["status" => "success", "message" => "Device status updated successfully"]);
} catch (PDOException $e) {
    echo json_encode([
        "status"  => "error",
        "message" => "Database error: " . $e->getMessage()
    ]);
}
?>

