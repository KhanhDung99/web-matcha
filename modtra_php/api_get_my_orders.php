<?php
session_start();
include 'connect.php';

// Turn on strict error reporting
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents("php://input"), true);
    $email = $data['email'] ?? '';

    if (empty($email)) {
        echo json_encode(["status" => "error", "message" => "Email is required to fetch orders."]);
        exit;
    }

    try {
        // 1. Get the User's ID securely
        $stmtUser = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmtUser->bind_param("s", $email);
        $stmtUser->execute();
        $resUser = $stmtUser->get_result();
        
        if ($resUser->num_rows === 0) {
            throw new Exception("User account not found.");
        }
        $userId = $resUser->fetch_assoc()['id'];
        $stmtUser->close();

        // 2. Fetch all orders for this user
        $orders = [];
        $stmtOrders = $conn->prepare("SELECT id, total_amount, status, order_date, shipping_address FROM orders WHERE user_id = ? ORDER BY order_date DESC");
        $stmtOrders->bind_param("i", $userId);
        $stmtOrders->execute();
        $resOrders = $stmtOrders->get_result();

        while ($order = $resOrders->fetch_assoc()) {
            $orderId = $order['id'];
            
            // 3. Fetch the specific items inside this order
            $items = [];
            $stmtItems = $conn->prepare("SELECT od.quantity, od.price, p.name as product_name, p.image FROM order_details od JOIN products p ON od.product_id = p.id WHERE od.order_id = ?");
            $stmtItems->bind_param("i", $orderId);
            $stmtItems->execute();
            $resItems = $stmtItems->get_result();
            
            while ($item = $resItems->fetch_assoc()) {
                $items[] = $item;
            }
            $stmtItems->close();

            // Attach items to the order array
            $order['items'] = $items;
            $orders[] = $order;
        }
        $stmtOrders->close();

        echo json_encode(["status" => "success", "orders" => $orders]);

    } catch (Exception $e) {
        echo json_encode(["status" => "error", "message" => $e->getMessage()]);
    }

    $conn->close();
} else {
    echo json_encode(["status" => "error", "message" => "Invalid Request"]);
}
?>