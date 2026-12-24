<?php
header("Content-Type: application/json");
ini_set('display_errors', 1);
error_reporting(E_ALL);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once $_SERVER['DOCUMENT_ROOT'] . "/projects/PC_STATUS/config/db.php";

if (!isset($_SESSION["user"]["id"])) {
    echo json_encode(["success" => false, "message" => "You must login first."]);
    exit;
}

$raw = file_get_contents("php://input");
$data = json_decode($raw, true);

if (!$data) {
    echo json_encode(["success" => false, "message" => "Invalid JSON", "raw" => $raw]);
    exit;
}

$serialNumber = trim($data["serialNumber"] ?? "");
$tagNumber    = trim($data["tagNumber"] ?? "");
$pcModel      = trim($data["pcModel"] ?? "");
$branch       = trim($data["branch"] ?? "");
$problem      = trim($data["problem"] ?? "");
$phone        = trim($data["phone"] ?? "");
$broughtBy    = trim($data["broughtBy"] ?? "");
$hardwareType = trim($data["hardwareType"] ?? "PC");
$broughtByName  = trim($data["broughtByName"] ?? "");
$broughtByPhone = trim($data["broughtByPhone"] ?? "");
$createdBy = (int) $_SESSION["user"]["id"];

if ($serialNumber === "" || $branch === "" || $problem === "") {
    echo json_encode(["success" => false, "message" => "Serial Number, Branch and Problem are required"]);
    exit;
}

/* ===== DUPLICATE CHECK ===== */
// Placeholder values are not real numbers, so they are ignored
$fake = ["", "-", "NULL", "NONE", "NO TAG", "TAG", "SN", "HA", "HA-"];
$checkSerial = in_array(strtoupper($serialNumber), $fake) ? "" : $serialNumber;
$checkTag    = in_array(strtoupper($tagNumber), $fake) ? "" : $tagNumber;

$check = $conn->prepare(
    "SELECT id FROM tickets
     WHERE status <> 'Closed'
       AND ((? <> '' AND TRIM(serialNumber) = ?) OR (? <> '' AND TRIM(tagNumber) = ?))
     LIMIT 1"
);
$check->bind_param("ssss", $checkSerial, $checkSerial, $checkTag, $checkTag);
$check->execute();

if ($existing = $check->get_result()->fetch_assoc()) {
    echo json_encode([
        "success" => false,
        "message" => "Ticket already exists (#" . $existing["id"] . ") and is not closed."
    ]);
    exit;
}

$status = "Active";

$stmt = $conn->prepare("INSERT INTO tickets (
    serialNumber, tagNumber, pcModel, branch, issue, phone, broughtBy,
    broughtByName, broughtByPhone, hardwareType, status, created_by
) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

if (!$stmt) {
    echo json_encode(["success" => false, "message" => "SQL Error: " . $conn->error]);
    exit;
}

$stmt->bind_param(
    "sssssssssssi",
    $serialNumber, $tagNumber, $pcModel, $branch, $problem, $phone, $broughtBy,
    $broughtByName, $broughtByPhone, $hardwareType, $status, $createdBy
);

if ($stmt->execute()) {
    $ticketId = $conn->insert_id;

    try {
        /* ===== LOG ===== */
        $log = $conn->prepare("INSERT INTO audit_logs (user_id, action, ticket_id) VALUES (?, 'Created', ?)");
        $log->bind_param("ii", $createdBy, $ticketId);
        $log->execute();
    } catch (Throwable $e) {
        error_log("Ticket log failed: " . $e->getMessage());
    }

    echo json_encode([
        "success" => true,
        "message" => "Ticket created successfully",
        "ticket_id" => $ticketId,
        "status" => $status
    ]);
} else {
    echo json_encode(["success" => false, "message" => "Insert failed: " . $stmt->error]);
}

$stmt->close();
$conn->close();
?>
