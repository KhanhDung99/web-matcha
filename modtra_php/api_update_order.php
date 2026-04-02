<?php
session_start();
include 'connect.php';
header('Content-Type: application/json; charset=utf-8');

// Đã cấp quyền cho cả Role 1 (Admin) và Role 2 (Staff)
if (!isset($_SESSION['user_role']) || !in_array($_SESSION['user_role'], [1, 2])) { 
    echo json_encode(["status" => "error", "message" => "Unauthorized access."]); 
    exit(); 
}

$data = json_decode(file_get_contents("php://input"), true);
$id = isset($data['id']) ? intval($data['id']) : 0;
$status = isset($data['status']) ? trim($data['status']) : '';

if ($id <= 0 || empty($status)) {
    echo json_encode(['status' => 'error', 'message' => 'Invalid Data provided']);
    exit;
}

try {
    $stmt = $conn->prepare("UPDATE orders SET status = ? WHERE id = ?");
    $stmt->bind_param("si", $status, $id);

    if ($stmt->execute()) {
        echo json_encode(['status' => 'success', 'message' => 'Order status updated successfully']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Database update failed']);
    }
} catch (Exception $e) {
    echo json_encode(['status' => 'error', 'message' => 'System error: ' . $e->getMessage()]);
}
?>