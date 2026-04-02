<?php
session_start();
include 'connect.php';
header('Content-Type: application/json; charset=utf-8');

$method = $_SERVER['REQUEST_METHOD'];

// 1. LẤY DỮ LIỆU PROFILE (GET)
if ($method === 'GET') {
    $email = $_GET['email'] ?? '';
    if (empty($email)) {
        echo json_encode(['status' => 'error', 'message' => 'Email is required']);
        exit;
    }

    $stmt = $conn->prepare("SELECT full_name, phone, dob, street, ward, district, province FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        echo json_encode(['status' => 'success', 'data' => $user]);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'User not found']);
    }
    exit;
}

// 2. CẬP NHẬT DỮ LIỆU PROFILE (POST)
if ($method === 'POST') {
    $data = json_decode(file_get_contents("php://input"), true);
    $email = $data['email'] ?? '';

    if (empty($email)) {
        echo json_encode(['status' => 'error', 'message' => 'Authentication failed']);
        exit;
    }

    $fullName = $data['fullName'] ?? '';
    $phone = $data['phone'] ?? '';
    $dob = !empty($data['dob']) ? $data['dob'] : NULL;
    $street = $data['street'] ?? '';
    $ward = $data['ward'] ?? '';
    $district = $data['district'] ?? '';
    $province = $data['province'] ?? '';

    $stmt = $conn->prepare("UPDATE users SET full_name=?, phone=?, dob=?, street=?, ward=?, district=?, province=? WHERE email=?");
    $stmt->bind_param("ssssssss", $fullName, $phone, $dob, $street, $ward, $district, $province, $email);

    if ($stmt->execute()) {
        echo json_encode(['status' => 'success', 'message' => 'Profile updated securely!']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Failed to update profile.']);
    }
    exit;
}
?>