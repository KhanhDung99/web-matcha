<?php
session_start();
include 'connect.php';
header('Content-Type: application/json; charset=utf-8');

// Đã cấp quyền cho cả Role 1 (Admin) và Role 2 (Staff)
if (!isset($_SESSION['user_role']) || !in_array($_SESSION['user_role'], [1, 2])) { 
    echo json_encode(["status" => "error", "message" => "Unauthorized access."]); 
    exit(); 
}

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id <= 0) {
    echo json_encode(['status' => 'error', 'message' => 'Invalid Order ID']);
    exit;
}

try {
    // 1. Lấy thông tin chung của đơn hàng
    $stmt = $conn->prepare("SELECT o.*, u.full_name FROM orders o JOIN users u ON o.user_id = u.id WHERE o.id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $orderRes = $stmt->get_result();

    if ($orderRes->num_rows === 0) {
        echo json_encode(['status' => 'error', 'message' => 'Order not found']);
        exit;
    }
    $order = $orderRes->fetch_assoc();

    // 2. Lấy danh sách các món trong đơn hàng
    $stmtItems = $conn->prepare("SELECT od.*, p.name as product_name FROM order_details od JOIN products p ON od.product_id = p.id WHERE od.order_id = ?");
    $stmtItems->bind_param("i", $id);
    $stmtItems->execute();
    $itemsRes = $stmtItems->get_result();
    
    $items = [];
    while($item = $itemsRes->fetch_assoc()) {
        $items[] = $item;
    }

    echo json_encode(['status' => 'success', 'order' => $order, 'items' => $items]);

} catch (Exception $e) {
    echo json_encode(['status' => 'error', 'message' => 'System error: ' . $e->getMessage()]);
}
?>