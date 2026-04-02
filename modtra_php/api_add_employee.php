<?php
// BẮT BUỘC: session_start() phải ở dòng đầu tiên, không có khoảng trắng phía trước
session_start();
include 'connect.php';

header('Content-Type: application/json; charset=utf-8');

// Kiểm tra quyền Admin
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] != 1) { 
    echo json_encode(["status" => "error", "message" => "Unauthorized access. Session might have expired."]); 
    exit(); 
}

$data = json_decode(file_get_contents("php://input"), true);
$name = trim($data['name'] ?? '');
$email = strtolower(trim($data['email'] ?? ''));
$password = $data['password'] ?? '';

if (empty($name) || empty($email) || empty($password)) { 
    echo json_encode(["status" => "error", "message" => "All fields are required."]); 
    exit(); 
}

try {
    // Kiểm tra xem Email đã tồn tại trong hệ thống chưa
    $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $check->bind_param("s", $email);
    $check->execute();
    if ($check->get_result()->num_rows > 0) { 
        echo json_encode(["status" => "error", "message" => "This email already exists in the system."]); 
        exit(); 
    }
    $check->close();

    // Mã hóa mật khẩu
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // Lưu vào Database với role = 2 (Nhân viên Staff)
    $stmt = $conn->prepare("INSERT INTO users (full_name, email, password, role) VALUES (?, ?, ?, 2)");
    $stmt->bind_param("sss", $name, $email, $hashedPassword);
    
    if ($stmt->execute()) { 
        echo json_encode(["status" => "success", "message" => "Employee added successfully."]); 
    } else { 
        echo json_encode(["status" => "error", "message" => "Database error: " . $stmt->error]); 
    }
    $stmt->close();

} catch (Exception $e) {
    echo json_encode(["status" => "error", "message" => "System Error: " . $e->getMessage()]);
}

$conn->close();
?>