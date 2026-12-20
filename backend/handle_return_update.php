<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
require_once __DIR__ . '/config.php';
header('Content-Type: application/json');

$returnId = $_POST['return_id'] ?? 0;
$newStatus = $_POST['status'] ?? '';
$valid = ['Endorsed to Admin', 'Completed', 'Rejected'];

if (!in_array($newStatus, $valid)) {
  echo json_encode(["success" => false, "error" => "Invalid status"]); exit;
}

$stmt = $conn->prepare("UPDATE Returns SET Status = ? WHERE Return_ID = ?");
$stmt->bind_param("si", $newStatus, $returnId);
echo json_encode(["success" => $stmt->execute()]);
$stmt->close();
$conn->close();