<?php
session_start();
include 'connect.php';
header('Content-Type: application/json');

if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] != 1) { echo json_encode(["status" => "error"]); exit(); }

$data = json_decode(file_get_contents("php://input"), true);
$id = $data['id'];

if ($id == $_SESSION['user_id']) { echo json_encode(["status" => "error", "message" => "Cannot delete yourself."]); exit(); }

$stmt = $conn->prepare("DELETE FROM users WHERE id=? AND role=2");
$stmt->bind_param("i", $id);
if ($stmt->execute()) { echo json_encode(["status" => "success"]); } 
else { echo json_encode(["status" => "error"]); }
$stmt->close(); $conn->close();
?>