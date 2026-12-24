<?php
header("Content-Type: application/json");
date_default_timezone_set('Africa/Nairobi');
session_start();
require_once $_SERVER['DOCUMENT_ROOT'] . "/projects/PC_STATUS/config/db.php";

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

$stmt = $conn->prepare("SELECT * FROM tickets WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$current = $stmt->get_result()->fetch_assoc();

if (!$current) {
    echo json_encode(["success" => false, "message" => "Ticket not found"]);
    exit;
}

// Prevent editing after a signed document has been uploaded
if ($current['status'] === 'Closed' && !empty($current['signed_document'])) {
    echo json_encode(["success" => false, "message" => "This ticket is locked because it has been signed."]);
    exit;
}

if ($role === "user" && $current['assigned_to'] != $userId) {
    echo json_encode(["success" => false, "message" => "You can only edit tickets assigned to you"]);
    exit;
}

$serialNumber = $_POST['serialNumber'] ?? $current['serialNumber'];
$tagNumber = $_POST['tagNumber'] ?? $current['tagNumber'];
$pcModel = $_POST['pcModel'] ?? $current['pcModel'];
$branch = $_POST['branch'] ?? $current['branch'];
$issue = $_POST['problem'] ?? $current['issue'];
$phone = $_POST['phone'] ?? $current['phone'];
$broughtBy = $_POST['broughtBy'] ?? $current['broughtBy'];
$status = $_POST['status'] ?? $current['status'];
$returnedByType = $_POST['returnedByType'] ?? $current['returnedByType'];
$returnedByName = $_POST['returnedByName'] ?? $current['returnedByName'];
$returnedByPhone = $_POST['returnedByPhone'] ?? $current['returnedByPhone'];
$maintenanceStatus = $_POST['maintenanceStatus'] ?? $current['maintenanceStatus'];
$maintenanceDescription = $_POST['maintenanceDescription'] ?? $current['maintenanceDescription'];
$assignedTo = $_POST['assignedTo'] ?? $current['assigned_to'];
$signedDocument = $current['signed_document'];

if (isset($_FILES['signed_document']) && $_FILES['signed_document']['error'] === UPLOAD_ERR_OK) {
    $uploadDir = $_SERVER['DOCUMENT_ROOT'] . "/projects/PC_STATUS/uploads/signed_documents/";

    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    // Only allow document and image files
    $extension = strtolower(pathinfo($_FILES['signed_document']['name'], PATHINFO_EXTENSION));

    if (!in_array($extension, ["pdf", "jpg", "jpeg", "png", "tif", "tiff"])) {
        echo json_encode(["success" => false, "message" => "Only PDF or image files are allowed"]);
        exit;
    }

    $fileName = "signed_" . time() . "_" . uniqid() . "." . $extension;

    if (move_uploaded_file($_FILES['signed_document']['tmp_name'], $uploadDir . $fileName)) {
        $signedDocument = "uploads/signed_documents/" . $fileName;
    }
}

$returnedAt = $current['returned_at'];

if ($status === "Closed" && empty($returnedAt)) {
    $returnedAt = date('Y-m-d H:i:s');
}

if ($status !== "Closed") {
    $returnedAt = null;
}

$stmt = $conn->prepare("
UPDATE tickets SET
    serialNumber = ?, tagNumber = ?, pcModel = ?, branch = ?, issue = ?, phone = ?,
    broughtBy = ?, status = ?, returnedByType = ?, returnedByName = ?, returnedByPhone = ?,
    signed_document = ?, maintenanceStatus = ?, maintenanceDescription = ?, returned_at = ?,
    assigned_to = ?
WHERE id = ?
");

$stmt->bind_param(
    "sssssssssssssssii",
    $serialNumber, $tagNumber, $pcModel, $branch, $issue, $phone,
    $broughtBy, $status, $returnedByType, $returnedByName, $returnedByPhone,
    $signedDocument, $maintenanceStatus, $maintenanceDescription, $returnedAt,
    $assignedTo, $id
);

if ($stmt->execute()) {

    // A logging error must not break the update
    try {
        /* ===== LOG ===== */
        $log = $conn->prepare("INSERT INTO audit_logs (user_id, action, ticket_id, assigned_to) VALUES (?, ?, ?, ?)");
        $log->bind_param("isii", $userId, $action, $id, $logAssigned);

        if ($assignedTo != $current['assigned_to']) {
            $action = "Assigned";
            $logAssigned = $assignedTo;
            $log->execute();
        }

        // Assigning also sends "Pending", so log status only when it was not an assignment
        if ($status !== $current['status'] && !isset($_POST['assignedTo'])) {
            $action = $status === "Closed" ? "Closed" : "Set to " . $status;
            $logAssigned = null;
            $log->execute();
        }
    } catch (Throwable $e) {
        error_log("Ticket log failed: " . $e->getMessage());
    }

    echo json_encode(["success" => true, "message" => "Ticket updated successfully"]);
} else {
    echo json_encode(["success" => false, "message" => $stmt->error]);
}

$stmt->close();
$conn->close();
?>
