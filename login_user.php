<?php
require_once "db.php";
require_once "config.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(["status" => "error", "message" => "Invalid request method"]);
    exit;
}

$email    = $_POST['email']    ?? '';
$password = $_POST['password'] ?? '';

if (empty($email) || empty($password)) {
    echo json_encode(["status" => "error", "message" => "Email and password are required"]);
    exit;
}

try {
    $stmt = $conn->prepare(
        "SELECT id, name, username, email, password_hash
         FROM users
         WHERE email = :email
         LIMIT 1"
    );
    $stmt->execute([':email' => $email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        echo json_encode(["status" => "error", "message" => "User not found"]);
        exit;
    }

    if (!password_verify($password, $user['password_hash'])) {
        echo json_encode(["status" => "error", "message" => "Invalid password"]);
        exit;
    }

    echo json_encode([
        "status" => "success",
        "message" => "Login successful",
        "user" => [
            "id"       => $user['id'],
            "name"     => $user['name'],
            "username" => $user['username'],
            "email"    => $user['email']
        ]
    ]);

} catch (PDOException $e) {
    echo json_encode([
        "status"  => "error",
        "message" => "Database error: " . $e->getMessage()
    ]);
}
?>
