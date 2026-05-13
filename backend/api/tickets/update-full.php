<?php
header("Content-Type: application/json");

session_start();
require_once $_SERVER['DOCUMENT_ROOT'] . "/projects/PC_STATUS/config/db.php";

/* ================= USER CHECK ================= */
$user = $_SESSION['user'] ?? null;

if (!$user) {
    echo json_encode(["success" => false, "message" => "Not logged in"]);
    exit;
}

$role = $user['role'];
$userId = $user['id'];

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(["success" => false, "message" => "Invalid request"]);
    exit;
}

$id = intval($_POST['id'] ?? 0);

if (!$id) {
    echo json_encode(["success" => false, "message" => "Missing ticket ID"]);
    exit;
}

/* ================= GET TICKET ================= */
$stmt = $conn->prepare("SELECT assigned_to, signed_document FROM tickets WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$ticket = $stmt->get_result()->fetch_assoc();

if (!$ticket) {
    echo json_encode(["success" => false, "message" => "Ticket not found"]);
    exit;
}

/* ================= SECURITY ================= */
if ($role === "user" && $ticket['assigned_to'] != $userId) {
    echo json_encode([
        "success" => false,
        "message" => "You can only edit tickets assigned to you"
    ]);
    exit;
}

/* ================= BASIC INFO ================= */
$serialNumber = trim($_POST['serialNumber'] ?? '');
$tagNumber = trim($_POST['tagNumber'] ?? '');
$pcModel = trim($_POST['pcModel'] ?? '');
$branch = trim($_POST['branch'] ?? '');
$issue = trim($_POST['problem'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$broughtBy = trim($_POST['broughtBy'] ?? '');

/* ================= RETURN DETAILS ================= */
$status = trim($_POST['status'] ?? 'Pending');
$returnedByType = trim($_POST['returnedByType'] ?? '');
$returnedByName = trim($_POST['returnedByName'] ?? '');
$returnedByPhone = trim($_POST['returnedByPhone'] ?? '');

/* ================= MAINTENANCE ================= */
$maintenanceStatus = trim($_POST['maintenanceStatus'] ?? '');
$maintenanceDescription = trim($_POST['maintenanceDescription'] ?? '');

/* ================= RETURNED AT ================= */
$returnedAt = null;
if ($status === "Closed") {
    $returnedAt = date('Y-m-d H:i:s');
}

/* ================= FILE UPLOAD ================= */
$signedDocument = $ticket['signed_document'];

if (
    isset($_FILES['signed_document']) &&
    $_FILES['signed_document']['error'] === UPLOAD_ERR_OK
) {
    $uploadDir = $_SERVER['DOCUMENT_ROOT'] . "/projects/PC_STATUS/uploads/signed_documents/";

    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    $originalName = basename($_FILES['signed_document']['name']);
    $extension = pathinfo($originalName, PATHINFO_EXTENSION);
    $fileName = "signed_" . time() . "_" . uniqid() . "." . $extension;

    $fullPath = $uploadDir . $fileName;

    if (move_uploaded_file($_FILES['signed_document']['tmp_name'], $fullPath)) {
        $signedDocument = "uploads/signed_documents/" . $fileName;
    }
}

/* ================= UPDATE ================= */
$sql = "
UPDATE tickets SET
    serialNumber = ?,
    tagNumber = ?,
    pcModel = ?,
    branch = ?,
    issue = ?,
    phone = ?,
    broughtBy = ?,
    status = ?,
    returnedByType = ?,
    returnedByName = ?,
    returnedByPhone = ?,
    signed_document = ?,
    maintenanceStatus = ?,
    maintenanceDescription = ?,
    returned_at = ?
WHERE id = ?
";

$stmt = $conn->prepare($sql);

$stmt->bind_param(
    "sssssssssssssssi",
    $serialNumber,
    $tagNumber,
    $pcModel,
    $branch,
    $issue,
    $phone,
    $broughtBy,
    $status,
    $returnedByType,
    $returnedByName,
    $returnedByPhone,
    $signedDocument,
    $maintenanceStatus,
    $maintenanceDescription,
    $returnedAt,
    $id
);

if ($stmt->execute()) {
    echo json_encode([
        "success" => true,
        "message" => "Ticket updated successfully"
    ]);
} else {
    echo json_encode([
        "success" => false,
        "message" => $stmt->error
    ]);
}

$stmt->close();
$conn->close();
?>