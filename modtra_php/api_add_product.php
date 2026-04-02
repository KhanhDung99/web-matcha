<?php
session_start();
include 'connect.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] != 1) { 
    echo json_encode(["status" => "error", "message" => "Unauthorized access."]); exit(); 
}

// Bắt dữ liệu từ FormData ($_POST)
$name = $_POST['name'] ?? '';
$category_id = $_POST['category_id'] ?? '';
$price = $_POST['price'] ?? 0;
$stock = $_POST['stock'] ?? 0;
$description = $_POST['description'] ?? '';
$status = $_POST['status'] ?? 'Active';

if (empty($name) || empty($category_id) || empty($price)) {
    echo json_encode(["status" => "error", "message" => "Please fill in all required fields."]);
    exit();
}

// Mặc định rỗng, để trang Products tự hiển thị 'assets/default-product.png'
$imageName = ''; 

// Xử lý Upload File
if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
    $targetDir = "uploads/";
    
    // Tự động tạo thư mục nếu chưa có
    if (!file_exists($targetDir)) {
        mkdir($targetDir, 0777, true);
    }
    
    // Tạo tên file độc nhất để tránh trùng lặp
    $fileName = time() . '_' . basename($_FILES["image"]["name"]);
    $targetFilePath = $targetDir . $fileName;
    
    // Lệnh chép file vào thư mục
    if (move_uploaded_file($_FILES["image"]["tmp_name"], $targetFilePath)) {
        // CHỈ LƯU TÊN FILE VÀO DB (Ví dụ: 1774984961_matcha.jpg)
        $imageName = $fileName; 
    } else {
        echo json_encode(["status" => "error", "message" => "Failed to upload image."]);
        exit();
    }
}

// Lưu vào Database
$stmt = $conn->prepare("INSERT INTO products (category_id, name, price, stock, image, description, status) VALUES (?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param("isiisss", $category_id, $name, $price, $stock, $imageName, $description, $status);

if ($stmt->execute()) { 
    echo json_encode(["status" => "success", "message" => "Product added successfully."]); 
} else { 
    echo json_encode(["status" => "error", "message" => "Database error: " . $stmt->error]); 
}
$stmt->close();
$conn->close();
?>