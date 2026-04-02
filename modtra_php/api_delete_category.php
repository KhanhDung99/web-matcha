<?php
session_start();
include 'connect.php';
header('Content-Type: application/json');

if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] != 1) { echo json_encode(["status" => "error", "message" => "Unauthorized access."]); exit(); }

$data = json_decode(file_get_contents("php://input"), true);
if (isset($data['id'])) {
    $id = $data['id'];
    
    // Bảo vệ an toàn: Kiểm tra lại 1 lần nữa ở Backend xem có sản phẩm nào thuộc danh mục này không
    $check = $conn->query("SELECT id FROM products WHERE category_id = $id");
    if ($check->num_rows > 0) {
        echo json_encode(["status" => "error", "message" => "Cannot delete! There are products attached to this category."]);
        exit();
    }

    $stmt = $conn->prepare("DELETE FROM categories WHERE id=?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) { echo json_encode(["status" => "success", "message" => "Category deleted."]); } 
    else { echo json_encode(["status" => "error", "message" => "Database error: " . $stmt->error]); }
    $stmt->close();
} else { echo json_encode(["status" => "error", "message" => "Missing Category ID."]); }
$conn->close();
?>