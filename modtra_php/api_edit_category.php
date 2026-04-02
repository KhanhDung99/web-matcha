<?php
session_start();
include 'connect.php';
header('Content-Type: application/json');

if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] != 1) { echo json_encode(["status" => "error", "message" => "Unauthorized access."]); exit(); }

$data = json_decode(file_get_contents("php://input"), true);
if (isset($data['id']) && isset($data['name']) && !empty(trim($data['name']))) {
    $id = $data['id'];
    $name = trim($data['name']);
    $stmt = $conn->prepare("UPDATE categories SET name=? WHERE id=?");
    $stmt->bind_param("si", $name, $id);
    if ($stmt->execute()) { echo json_encode(["status" => "success", "message" => "Category updated successfully."]); } 
    else { echo json_encode(["status" => "error", "message" => "Database error: " . $stmt->error]); }
    $stmt->close();
} else { echo json_encode(["status" => "error", "message" => "Missing data."]); }
$conn->close();
?>