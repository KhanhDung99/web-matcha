<?php
session_start();
include 'connect.php';
header('Content-Type: application/json; charset=utf-8');

// Chỉ cho phép Admin hoặc Staff
if (!isset($_SESSION['user_role']) || !in_array($_SESSION['user_role'], [1, 2])) { 
    echo json_encode(["status" => "error", "message" => "Unauthorized access."]); 
    exit(); 
}

$data = json_decode(file_get_contents("php://input"), true);

$customerId = intval($data['customerId'] ?? 0);
$paymentMethod = $data['paymentMethod'] ?? 'Cash';
$discount = floatval($data['discount'] ?? 0);
$totalAmount = floatval($data['totalAmount'] ?? 0);
$items = $data['items'] ?? [];

if (empty($items)) {
    echo json_encode(['status' => 'error', 'message' => 'Cart is empty.']);
    exit;
}

try {
    $conn->begin_transaction();

    // Xử lý địa chỉ và giảm giá cho khách mua tại quầy
    $shippingAddress = "In-store Purchase (POS)";
    if ($discount > 0) {
        $shippingAddress .= " | Discount Applied: " . number_format($discount, 0) . "đ";
    }

    // Đơn POS mặc định đã trả tiền xong và nhận hàng luôn
    $status = 'Completed'; 
    $dbUserId = ($customerId > 0) ? $customerId : NULL; 
    
    // Lấy thời gian thực tế ngay lúc bấm thanh toán
    date_default_timezone_set('Asia/Ho_Chi_Minh'); 
    $orderDate = date('Y-m-d H:i:s');

    // Chèn thêm cột order_date vào Database
    $stmtOrder = $conn->prepare("INSERT INTO orders (user_id, total_amount, status, shipping_address, payment_method, order_date) VALUES (?, ?, ?, ?, ?, ?)");
    $stmtOrder->bind_param("idssss", $dbUserId, $totalAmount, $status, $shippingAddress, $paymentMethod, $orderDate);
    $stmtOrder->execute();
    
    $orderId = $stmtOrder->insert_id;

    // Lưu chi tiết & trừ kho
    $stmtDetail = $conn->prepare("INSERT INTO order_details (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
    $stmtStock = $conn->prepare("UPDATE products SET stock = stock - ? WHERE id = ?");

    foreach ($items as $item) {
        $pid = $item['id'];
        $qty = $item['qty'];
        $price = $item['price'];

        // Kiểm tra kho lần cuối
        $checkStock = $conn->query("SELECT stock FROM products WHERE id = $pid")->fetch_assoc();
        if ($checkStock['stock'] < $qty) {
            throw new Exception("Product ID {$pid} is out of stock.");
        }

        $stmtDetail->bind_param("iiii", $orderId, $pid, $qty, $price);
        $stmtDetail->execute();

        $stmtStock->bind_param("ii", $qty, $pid);
        $stmtStock->execute();
    }

    $conn->commit();
    echo json_encode(['status' => 'success', 'order_id' => $orderId]);

} catch (Exception $e) {
    if (isset($conn) && $conn->connect_errno == 0) $conn->rollback();
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
?>