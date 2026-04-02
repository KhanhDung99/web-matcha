<?php
session_start();
include 'connect.php';

header('Content-Type: application/json');

// Chỉ cho phép Admin (Role 1) chỉnh sửa sản phẩm
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] != 1) { 
    echo json_encode(["status" => "error", "message" => "Unauthorized access."]); exit(); 
}

$id = $_POST['id'] ?? '';
$name = $_POST['name'] ?? '';
$category_id = $_POST['category_id'] ?? '';
$price = $_POST['price'] ?? 0;
$stock = $_POST['stock'] ?? 0;
$description = $_POST['description'] ?? '';
$status = $_POST['status'] ?? 'Active'; // Mặc định là chuỗi 'Active' thay vì số 1

if (empty($id) || empty($name) || empty($category_id)) {
    echo json_encode(["status" => "error", "message" => "Missing required data."]);
    exit();
}

// Lấy ảnh cũ hiện tại trong Database trước
$stmtOld = $conn->prepare("SELECT image FROM products WHERE id=?");
$stmtOld->bind_param("i", $id);
$stmtOld->execute();
$oldImage = $stmtOld->get_result()->fetch_assoc()['image'];
$stmtOld->close();

// Mặc định giữ nguyên TÊN ảnh cũ
$imageName = $oldImage; 

// Xử lý nếu Admin có tải ảnh MỚI lên
if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
    $targetDir = "uploads/";
    
    if (!file_exists($targetDir)) {
        mkdir($targetDir, 0777, true);
    }
    
    $fileName = time() . '_' . basename($_FILES["image"]["name"]);
    $targetFilePath = $targetDir . $fileName;
    
    // Nếu chép file mới vào thư mục thành công
    if (move_uploaded_file($_FILES["image"]["tmp_name"], $targetFilePath)) {
        
        // CHỈ LƯU TÊN FILE MỚI, KHÔNG LƯU "uploads/" (Để trị dứt điểm lỗi 404)
        $imageName = $fileName; 
        
        // BONUS: Xóa file ảnh cũ để dọn rác cho Server
        if (!empty($oldImage) && file_exists($targetDir . $oldImage)) {
            unlink($targetDir . $oldImage);
        }
        
    } else {
        echo json_encode(["status" => "error", "message" => "Failed to upload new image."]);
        exit();
    }
}

// Cập nhật vào Database
$stmt = $conn->prepare("UPDATE products SET category_id=?, name=?, price=?, stock=?, image=?, description=?, status=? WHERE id=?");
$stmt->bind_param("isiisssi", $category_id, $name, $price, $stock, $imageName, $description, $status, $id);

if ($stmt->execute()) { 
    echo json_encode(["status" => "success", "message" => "Product updated successfully."]); 
} else { 
    echo json_encode(["status" => "error", "message" => "Database error: " . $stmt->error]); 
}
$stmt->close();
$conn->close();
?>