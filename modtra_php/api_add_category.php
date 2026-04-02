<?php
session_start();
include 'connect.php';
header('Content-Type: application/json');

if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] != 1) { echo json_encode(["status" => "error", "message" => "Unauthorized access."]); exit(); }

$data = json_decode(file_get_contents("php://input"), true);
if (isset($data['name']) && !empty(trim($data['name']))) {
    $name = trim($data['name']);
    $stmt = $conn->prepare("INSERT INTO categories (name) VALUES (?)");
    $stmt->bind_param("s", $name);
    if ($stmt->execute()) { echo json_encode(["status" => "success", "message" => "Category added successfully."]); } 
    else { echo json_encode(["status" => "error", "message" => "Database error: " . $stmt->error]); }
    $stmt->close();
} else { echo json_encode(["status" => "error", "message" => "Category name is required."]); }
$conn->close();
?>