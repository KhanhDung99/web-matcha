<?php
session_start();
include 'connect.php';
header('Content-Type: application/json');

// Xác thực quyền Admin
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] != 1) { 
    echo json_encode(["status" => "error", "message" => "Unauthorized access."]); 
    exit(); 
}

$data = json_decode(file_get_contents("php://input"), true);

if (isset($data['id']) && isset($data['status'])) {
    $orderId = $data['id'];
    $newStatus = $data['status'];
    
    // Đảm bảo chỉ nhận các trạng thái hợp lệ trong quá trình giao hàng
    if (!in_array($newStatus, ['Shipped', 'Completed'])) {
        echo json_encode(["status" => "error", "message" => "Invalid status."]);
        exit();
    }

    $stmt = $conn->prepare("UPDATE orders SET status = ? WHERE id = ?");
    $stmt->bind_param("si", $newStatus, $orderId);
    
    if ($stmt->execute()) { 
        echo json_encode(["status" => "success", "message" => "Delivery status updated."]); 
    } else { 
        echo json_encode(["status" => "error", "message" => "Database error: " . $stmt->error]); 
    }
    
    $stmt->close();
} else { 
    echo json_encode(["status" => "error", "message" => "Missing data."]); 
}

$conn->close();
?>