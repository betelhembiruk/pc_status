<?php
header("Content-Type: application/json");
session_start();
require_once $_SERVER['DOCUMENT_ROOT'] . "/projects/PC_STATUS/config/db.php";

if (!isset($_SESSION["user"]["id"])) {
    echo json_encode([]);
    exit;
}

$ids = implode(",", array_filter(array_map("intval", explode(",", $_GET["ids"] ?? ""))));

if ($ids === "") {
    echo json_encode([]);
    exit;
}

$result = $conn->query(
    "SELECT l.ticket_id, l.action, l.created_at,
            u.full_name AS done_by, a.full_name AS assigned_name
     FROM audit_logs l
     LEFT JOIN users u ON u.id = l.user_id
     LEFT JOIN users a ON a.id = l.assigned_to
     WHERE l.ticket_id IN ($ids)
     ORDER BY l.created_at, l.id"
);

echo json_encode($result ? $result->fetch_all(MYSQLI_ASSOC) : []);
