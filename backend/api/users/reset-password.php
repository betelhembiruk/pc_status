<?php
session_start();
header("Content-Type: application/json");

require_once $_SERVER['DOCUMENT_ROOT'] . "/projects/PC_STATUS/config/db.php";

$user = $_SESSION['user'] ?? null;

if (!$user || !in_array($user['role'], ['admin', 'super_admin'])) {
    echo json_encode([
        "success" => false,
        "message" => "Unauthorized"
    ]);
    exit;
}

$id = $_POST['id'] ?? null;
$password = $_POST['password'] ?? null;

if (!$id || !$password) {
    echo json_encode([
        "success" => false,
        "message" => "Missing fields"
    ]);
    exit;
}

$stmt = $conn->prepare("
    UPDATE users 
    SET password = ?, must_change_password = 1 
    WHERE id = ?
");

$stmt->bind_param("si", $password, $id);

if ($stmt->execute()) {
    echo json_encode([
        "success" => true,
        "message" => "Password reset. User must change password on next login."
    ]);
} else {
    echo json_encode([
        "success" => false,
        "message" => "Database error: " . $stmt->error
    ]);
}

$stmt->close();
$conn->close();