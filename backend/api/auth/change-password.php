<?php
session_start();
header("Content-Type: application/json");

require_once $_SERVER['DOCUMENT_ROOT'] . "/projects/PC_STATUS/config/db.php";

$data = json_decode(file_get_contents("php://input"), true);

if (!is_array($data)) {
    echo json_encode(["success" => false, "message" => "Invalid JSON"]);
    exit;
}

$user_id = $data["user_id"] ?? null;
$current_password = trim($data["current_password"] ?? "");
$new_password = trim($data["new_password"] ?? "");
$confirm_password = trim($data["confirm_password"] ?? "");

if (!$user_id || !$current_password || !$new_password || !$confirm_password) {
    echo json_encode(["success" => false, "message" => "All fields required"]);
    exit;
}

if ($new_password !== $confirm_password) {
    echo json_encode(["success" => false, "message" => "Passwords do not match"]);
    exit;
}

$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

if (!$user) {
    echo json_encode(["success" => false, "message" => "User not found"]);
    exit;
}

if ($current_password !== $user["password"]) {
    echo json_encode(["success" => false, "message" => "Current password is wrong"]);
    exit;
}

if (
    strlen($new_password) < 6 ||
    !preg_match('/[A-Z]/', $new_password) ||
    !preg_match('/[0-9]/', $new_password)
) {
    echo json_encode([
        "success" => false,
        "message" => "Password must have 1 capital letter, 1 number, and 6+ characters"
    ]);
    exit;
}

$update = $conn->prepare("UPDATE users SET password = ?, must_change_password = 0 WHERE id = ?");
$update->bind_param("si", $new_password, $user_id);

if ($update->execute()) {

    $_SESSION["user"]["must_change_password"] = 0;

    echo json_encode([
        "success" => true,
        "message" => "Password updated successfully"
    ]);

} else {
    echo json_encode([
        "success" => false,
        "message" => "Database error"
    ]);
}
?>