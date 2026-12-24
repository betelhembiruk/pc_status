<?php
session_start();
header('Content-Type: application/json');

require_once $_SERVER['DOCUMENT_ROOT'] . '/projects/PC_STATUS/config/db.php';

$user = $_SESSION['user'] ?? null;

if (!$user) {
    echo json_encode([
        'success' => false,
        'message' => 'Not logged in'
    ]);
    exit;
}

$sql = "
SELECT
    t.id,
    t.serialNumber,
    t.tagNumber,
    t.pcModel,
    t.hardwareType,
    t.branch,
    t.issue,
    t.status,
    t.created_at,
    t.returned_at,
    t.phone,
    t.broughtBy,
    t.returnedByType,
    t.returnedByName,
    t.returnedByPhone,
    t.maintenanceStatus,
    t.maintenanceDescription,
    t.assigned_to,
    t.signed_document,
    t.broughtByName,
t.broughtByPhone,
    u.full_name AS assignedToName
FROM tickets t
LEFT JOIN users u ON t.assigned_to = u.id
ORDER BY t.id DESC
";

$result = $conn->query($sql);

if (!$result) {
    echo json_encode([
        'success' => false,
        'message' => $conn->error
    ]);
    exit;
}

$data = [];

while ($row = $result->fetch_assoc()) {
    $data[] = [
        'id' => $row['id'],
        'serialNumber' => $row['serialNumber'],
        'tagNumber' => $row['tagNumber'],
        'pcModel' => $row['pcModel'],
        'hardwareType' => $row['hardwareType'],
        'branch' => $row['branch'],
        'problem' => $row['issue'],
        'status' => $row['status'],
        'createdAt' => $row['created_at'],
        'returnedAt' => $row['returned_at'],
        'phone' => $row['phone'],
        'broughtBy' => $row['broughtBy'],
    'broughtByName' => $row['broughtByName'],
    'broughtByPhone' => $row['broughtByPhone'],
        'returnedByType' => $row['returnedByType'],
        'returnedByName' => $row['returnedByName'],
        'returnedByPhone' => $row['returnedByPhone'],
        'maintenanceStatus' => $row['maintenanceStatus'],
        'maintenanceDescription' => $row['maintenanceDescription'],
        'assigned_to' => $row['assigned_to'],
        'assignedToName' => $row['assignedToName'],
        'signed_document' => $row['signed_document']

        
    ];
}

echo json_encode($data);