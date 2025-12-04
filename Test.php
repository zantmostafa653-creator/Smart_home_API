<?php
require_once 'db.php';
require_once 'config.php';

echo json_encode([
    "status" => "success",
    "message" => "If you see this, DB connected and config loaded",
    "app" => APP_NAME,
    "version" => APP_VERSION
]);
?>
