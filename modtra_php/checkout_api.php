<?php
session_start();
include 'connect.php'; // Đảm bảo file này có $conn kết nối DB

// Ép kiểu trả về là JSON để Javascript bên Checkout nhận được
header('Content-Type: application/json; charset=utf-8');

// Lấy dữ liệu JSON gửi từ fetch()
$data = json_decode(file_get_contents("php://input"), true);

if (!$data) {
    echo json_encode(['status' => 'error', 'message' => 'No data received.']);
    exit;
}

// Giải nén các biến từ mảng data
$fullName = $data['fullName'] ?? '';
$phone = $data['phone'] ?? '';
$address = $data['address'] ?? '';
$paymentMethod = $data['paymentMethod'] ?? 'COD';
$totalAmount = $data['totalAmount'] ?? 0;
$cartItems = $data['cartItems'] ?? [];

// Kiểm tra giỏ hàng trống
if (empty($cartItems)) {
    echo json_encode(['status' => 'error', 'message' => 'Your cart is empty.']);
    exit;
}

try {
    // 1. XỬ LÝ KHÁCH HÀNG (USER_ID)
    // Nếu khách đã đăng nhập, lấy ID từ Session. Nếu chưa, gán là NULL hoặc tạo Guest.
    $user_id = $_SESSION['user_id'] ?? null;

    if (!$user_id) {
        // Tùy chọn: Tạo một bản ghi khách vãng lai trong bảng users để quản lý tập trung
        $guestEmail = "guest_" . time() . "@modtra.com";
        $stmtGuest = $conn->prepare("INSERT INTO users (full_name, email, password, role) VALUES (?, ?, 'guest_pass', 0)");
        $stmtGuest->bind_param("ss", $fullName, $guestEmail);
        $stmtGuest->execute();
        $user_id = $stmtGuest->insert_id;
    }

    // Bắt đầu Transaction để đảm bảo nếu lỗi 1 bước thì hủy toàn bộ (tránh mất tiền/sai kho)
    $conn->begin_transaction();

    // 2. LƯU VÀO BẢNG ORDERS (HÓA ĐƠN TỔNG)
    $status = 'Processing'; // Trạng thái mặc định sau khi đặt/thanh toán
    $shipping_info = "Recipient: $fullName | Phone: $phone | Addr: $address";

    $stmtOrder = $conn->prepare("INSERT INTO orders (user_id, shipping_address, total_amount, payment_method, status) VALUES (?, ?, ?, ?, ?)");
    $stmtOrder->bind_param("isiss", $user_id, $shipping_info, $totalAmount, $paymentMethod, $status);
    
    if (!$stmtOrder->execute()) {
        throw new Exception("Could not save main order.");
    }
    
    $order_id = $stmtOrder->insert_id;

    // 3. LƯU CHI TIẾT VÀ TRỪ KHO (ORDER_DETAILS & STOCK)
    $stmtDetail = $conn->prepare("INSERT INTO order_details (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
    $stmtUpdateStock = $conn->prepare("UPDATE products SET stock = stock - ? WHERE id = ?");

    foreach ($cartItems as $item) {
        $name = $item['name'];
        $qty = (int)$item['qty'];
        $price = (int)$item['price'];

        // Tìm ID sản phẩm dựa trên tên (Vì giỏ hàng LocalStorage thường chỉ lưu tên)
        $stmtFind = $conn->prepare("SELECT id, stock FROM products WHERE name = ?");
        $stmtFind->bind_param("s", $name);
        $stmtFind->execute();
        $prod = $stmtFind->get_result()->fetch_assoc();

        if ($prod) {
            $product_id = $prod['id'];

            // Kiểm tra xem kho còn đủ hàng không
            if ($prod['stock'] < $qty) {
                throw new Exception("Product '$name' is out of stock.");
            }

            // Lưu chi tiết
            $stmtDetail->bind_param("iiii", $order_id, $product_id, $qty, $price);
            $stmtDetail->execute();

            // Trừ kho
            $stmtUpdateStock->bind_param("ii", $qty, $product_id);
            $stmtUpdateStock->execute();
        }
    }

    // Nếu mọi thứ ổn, xác nhận lưu vĩnh viễn vào DB
    $conn->commit();

    echo json_encode([
        'status' => 'success', 
        'message' => 'Order placed successfully!',
        'order_id' => $order_id
    ]);

} catch (Exception $e) {
    // Nếu có bất kỳ lỗi nào, hoàn tác lại toàn bộ (không lưu gì hết)
    $conn->rollback();
    echo json_encode([
        'status' => 'error', 
        'message' => 'Transaction failed: ' . $e->getMessage()
    ]);
}

$conn->close();
?>