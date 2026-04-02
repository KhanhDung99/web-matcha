<?php
session_start();
include 'connect.php';
header('Content-Type: application/json');

if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] != 2) { echo json_encode(["status" => "error", "message" => "Unauthorized."]); exit(); }

$data = json_decode(file_get_contents("php://input"), true);
$id = $data['id'];
$isLocked = $data['locked'];

// Ngăn chặn tự khóa bản thân
if ($id == $_SESSION['user_id']) { echo json_encode(["status" => "error", "message" => "Cannot lock yourself."]); exit(); }

if ($isLocked) {
    // Unlock: Xóa thời gian khóa và reset số lần nhập sai
    $stmt = $conn->prepare("UPDATE users SET locked_until = NULL, failed_attempts = 0 WHERE id = ? AND role = 2");
} else {
    // Manual Lock: Khóa tài khoản đến năm 2099
    $lockTime = '2099-12-31 23:59:59';
    $stmt = $conn->prepare("UPDATE users SET locked_until = ? WHERE id = ? AND role = 2");
    $stmt->bind_param("si", $lockTime, $id);
}

if (!isset($lockTime)) { $stmt->bind_param("i", $id); }

if ($stmt->execute()) { echo json_encode(["status" => "success"]); } 
else { echo json_encode(["status" => "error", "message" => "Error."]); }
$stmt->close(); $conn->close();
?>