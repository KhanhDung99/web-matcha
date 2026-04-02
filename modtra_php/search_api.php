<?php
// 1. Gọi file kết nối Database bạn đã làm ở bài trước
include 'connect.php';

// Cấu hình trả về kiểu dữ liệu JSON (để JavaScript dễ đọc)
header('Content-Type: application/json; charset=utf-8');

// 2. Kiểm tra xem có từ khóa gửi lên không
if (isset($_GET['keyword'])) {
    $keyword = $_GET['keyword'];
    
    // 3. Viết câu lệnh SQL tìm kiếm (Dùng LIKE để tìm các món có chứa từ khóa)
    // Dùng Prepared Statement để chống hacker (SQL Injection)
    $stmt = $conn->prepare("SELECT * FROM products WHERE name LIKE ?");
    $searchTerm = "%" . $keyword . "%"; 
    $stmt->bind_param("s", $searchTerm);
    $stmt->execute();
    
    // 4. Lấy kết quả
    $result = $stmt->get_result();
    $products = [];
    
    while ($row = $result->fetch_assoc()) {
        $products[] = $row; // Nhét từng sản phẩm vào mảng
    }
    
    // 5. Trả mảng sản phẩm về cho giao diện (Ép sang kiểu JSON)
    echo json_encode($products);
}
?>