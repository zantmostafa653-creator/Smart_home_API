<?php
header('Content-Type: application/json; charset=utf-8');

require_once "db.php";
require_once "config.php";

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    echo json_encode([
        "status"  => "error",
        "message" => "Invalid request method"
    ]);
    exit;
}

try {
    /*
       نريد: آخر قراءة من sensor_values لكل sensor_name
       + نربطها مع جدول sensors لنأخذ device_id و sensor_type/value الحالية لو حاب
    */
    $sql = "
        SELECT
            sv1.id,
            sv1.sensor_name,
            sv1.value,
            sv1.unit,
            sv1.created_at,
            s.sensor_id,
            s.device_id,
            s.sensor_type,
            s.value AS current_value,
            s.updated_at
        FROM sensor_values sv1
        INNER JOIN (
            SELECT sensor_name, MAX(created_at) AS max_time
            FROM sensor_values
            GROUP BY sensor_name
        ) sv2
            ON sv1.sensor_name = sv2.sensor_name
           AND sv1.created_at = sv2.max_time
        LEFT JOIN sensors s
            ON s.sensor_type = sv1.sensor_name
        ORDER BY sv1.sensor_name
    ";

    $stmt = $conn->query($sql);
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        "status"  => "success",
        "sensors" => $rows
    ]);

} catch (PDOException $e) {
    echo json_encode([
        "status"  => "error",
        "message" => $e->getMessage()
    ]);
}
