<?php
session_start();
header("Content-Type: application/json");

ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once $_SERVER['DOCUMENT_ROOT'] . "/projects/PC_STATUS/config/db.php";

/* ================= READ JSON INPUT ================= */
$data = json_decode(file_get_contents("php://input"), true);

if (!is_array($data)) {
    echo json_encode([
        "success" => false,
        "message" => "Invalid JSON"
    ]);
    exit;
}

$full_name = trim($data["full_name"] ?? "");
$password  = trim($data["password"] ?? "");

if ($full_name === "" || $password === "") {
    echo json_encode([
        "success" => false,
        "message" => "Missing fields"
    ]);
    exit;
}

/* ================= FIND USER ================= */
$stmt = $conn->prepare("SELECT * FROM users WHERE full_name = ?");
$stmt->bind_param("s", $full_name);
$stmt->execute();

$user = $stmt->get_result()->fetch_assoc();

if (!$user) {
    echo json_encode([
        "success" => false,
        "message" => "User not found"
    ]);
    exit;
}

/* ================= CHECK ACCOUNT STATUS ================= */
/*
If status is "disabled", prevent login.
If status is NULL or empty, treat it as "active".
*/
$status = strtolower(trim($user["status"] ?? "active"));

if ($status === "disabled") {
    echo json_encode([
        "success" => false,
        "message" => "Account disabled. Please contact the administrator."
    ]);
    exit;
}

/* ================= PASSWORD CHECK ================= */
if ($password !== $user["password"]) {
    echo json_encode([
        "success" => false,
        "message" => "Wrong password"
    ]);
    exit;
}

/* ================= SESSION ================= */
$_SESSION["user"] = $user;

/* ================= UPDATE LAST LOGIN ================= */
$update = $conn->prepare("UPDATE users SET last_login = NOW() WHERE id = ?");
$update->bind_param("i", $user["id"]);
$update->execute();
$update->close();

/* ================= DASHBOARD ROUTE ================= */
if ($user["role"] === "super_admin" || $user["role"] === "admin") {
    $dashboard = "/projects/PC_STATUS/frontend/pages/dashboard.php";
} else {
    $dashboard = "/projects/PC_STATUS/frontend/pages/user-dashboard.php";
}

/* ================= RESPONSE ================= */
echo json_encode([
    "success" => true,
    "must_change_password" => ((int)($user["must_change_password"] ?? 0) === 1),
    "dashboard" => $dashboard,
    "user" => [
        "id" => $user["id"],
        "full_name" => $user["full_name"],
        "role" => $user["role"],
        "status" => $status
    ]
]);

$stmt->close();
$conn->close();
?>