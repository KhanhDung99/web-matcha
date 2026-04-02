<?php
session_start();
include 'connect.php';

header('Content-Type: application/json; charset=utf-8');

// Bật thông báo lỗi chặt chẽ của MySQLi
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception("Invalid request method.");
    }

    $data = json_decode(file_get_contents("php://input"), true);

    // 1. KIỂM TRA DỮ LIỆU ĐẦU VÀO
    if (!isset($data['fullName']) || !isset($data['phone']) || !isset($data['address']) || 
        !isset($data['paymentMethod']) || !isset($data['totalAmount']) || !isset($data['cartItems'])) {
        throw new Exception("Missing required fields.");
    }

    $fullName = trim($data['fullName']);
    $phone = trim($data['phone']);
    $address = trim($data['address']);
    $paymentMethod = trim($data['paymentMethod']);
    $totalAmount = floatval($data['totalAmount']);
    $customerEmail = trim($data['customerEmail'] ?? '');
    $cartItems = $data['cartItems'];

    if (empty($fullName) || empty($phone) || empty($address)) {
        throw new Exception("Please fill in all required fields.");
    }

    if (!is_numeric($phone) || strlen($phone) < 9 || strlen($phone) > 11) {
        throw new Exception("Invalid phone number format.");
    }

    if ($totalAmount <= 0) {
        throw new Exception("Invalid order amount.");
    }

    if (empty($cartItems) || !is_array($cartItems)) {
        throw new Exception("Cart is empty.");
    }

    // Gộp chung SĐT vào địa chỉ để không cần tạo thêm cột trong Database
    $fullShippingAddress = $address . ' (Phone: ' . $phone . ')';

    // Bắt đầu Transaction
    $conn->begin_transaction();

    // 2. XỬ LÝ KHÁCH HÀNG (USERS TABLE)
    $userId = null;
    $guestEmail = empty($customerEmail) ? 'guest_' . time() . '@modtra.com' : $customerEmail;

    $stmtUser = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $stmtUser->bind_param("s", $guestEmail);
    $stmtUser->execute();
    $resUser = $stmtUser->get_result();
    
    if ($resUser->num_rows > 0) {
        $userId = $resUser->fetch_assoc()['id'];
    } else {
        // Bỏ cột 'phone' vì bảng users không có cột này
        $stmtInsertUser = $conn->prepare("INSERT INTO users (email, full_name, password, role) VALUES (?, ?, ?, 0)");
        $hashedPassword = password_hash('guest_pass_' . time(), PASSWORD_DEFAULT);
        $stmtInsertUser->bind_param("sss", $guestEmail, $fullName, $hashedPassword);
        
        if ($stmtInsertUser->execute()) {
            $userId = $stmtInsertUser->insert_id;
        }
        $stmtInsertUser->close();
    }
    $stmtUser->close();

    if (!$userId) {
        throw new Exception("Failed to create or find user account.");
    }

    // 3. TẠO ĐƠN HÀNG (ORDERS TABLE)
    // Để trạng thái là 'Processing' để nó hiển thị bên trang admin-deliveries.php
    $status = 'Processing'; 
    
    // Bỏ cột customer_phone vì đã gộp vào shipping_address
    $stmtOrder = $conn->prepare("INSERT INTO orders (user_id, total_amount, status, shipping_address, payment_method) VALUES (?, ?, ?, ?, ?)");
    $stmtOrder->bind_param("idsss", $userId, $totalAmount, $status, $fullShippingAddress, $paymentMethod);
    
    if (!$stmtOrder->execute()) {
        throw new Exception("Failed to create order.");
    }
    
    $orderId = $stmtOrder->insert_id;
    $stmtOrder->close();

    // 4. LƯU CHI TIẾT & TRỪ KHO (ORDER_DETAILS & PRODUCTS)
    $stmtOrderDetail = $conn->prepare("INSERT INTO order_details (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
    $stmtUpdateStock = $conn->prepare("UPDATE products SET stock = stock - ? WHERE id = ?");
    $stmtFindProd = $conn->prepare("SELECT id, stock FROM products WHERE name = ?");

    foreach ($cartItems as $item) {
        // Chú ý: Frontend gửi lên 'name' và 'qty'
        $prodName = trim($item['name'] ?? '');
        $quantity = intval($item['qty'] ?? 0);
        $price = floatval($item['price'] ?? 0);

        if ($quantity <= 0 || $price < 0 || empty($prodName)) {
            throw new Exception("Invalid cart item data.");
        }

        // Tìm product_id bằng tên sản phẩm
        $stmtFindProd->bind_param("s", $prodName);
        $stmtFindProd->execute();
        $resProd = $stmtFindProd->get_result();

        if ($resProd->num_rows > 0) {
            $productData = $resProd->fetch_assoc();
            $productId = $productData['id'];

            // Kiểm tra kho
            if ($productData['stock'] < $quantity) {
                throw new Exception("Product '$prodName' is out of stock!");
            }

            // Lưu chi tiết
            $stmtOrderDetail->bind_param("iiii", $orderId, $productId, $quantity, $price);
            $stmtOrderDetail->execute();

            // Trừ số lượng kho
            $stmtUpdateStock->bind_param("ii", $quantity, $productId);
            $stmtUpdateStock->execute();
        } else {
            throw new Exception("Product '$prodName' not found in database.");
        }
    }
    
    $stmtOrderDetail->close();
    $stmtFindProd->close();
    $stmtUpdateStock->close();

    // Chốt giao dịch (Lưu vĩnh viễn)
    $conn->commit();

    echo json_encode([
        "status" => "success",
        "message" => "Order placed successfully!",
        "orderId" => $orderId
    ]);

} catch (Exception $e) {
    // Nếu có lỗi, Rollback hoàn lại mọi thứ, không lưu gì vào DB
    if (isset($conn) && $conn->connect_errno == 0) {
        $conn->rollback();
    }
    
    echo json_encode([
        "status" => "error",
        "message" => $e->getMessage()
    ]);
} finally {
    if (isset($conn)) {
        $conn->close();
    }
}
?>