<?php
session_start();
include 'connect.php';
header('Content-Type: application/json');

if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] != 1) { echo json_encode(["status" => "error", "message" => "Unauthorized."]); exit(); }

$data = json_decode(file_get_contents("php://input"), true);
$id = $data['id'];
$name = trim($data['name']);
$email = strtolower(trim($data['email']));
$password = $data['password'];

if (empty($password)) {
    $stmt = $conn->prepare("UPDATE users SET full_name=?, email=? WHERE id=? AND role=2");
    $stmt->bind_param("ssi", $name, $email, $id);
} else {
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $conn->prepare("UPDATE users SET full_name=?, email=?, password=? WHERE id=? AND role=1");
    $stmt->bind_param("sssi", $name, $email, $hashedPassword, $id);
}

if ($stmt->execute()) { echo json_encode(["status" => "success", "message" => "Employee updated."]); } 
else { echo json_encode(["status" => "error", "message" => "Error."]); }
$stmt->close(); $conn->close();
?>