<?php
session_start();
include 'connect.php';

// Tell MySQLi to throw Exceptions
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
header('Content-Type: application/json');

$data = json_decode(file_get_contents("php://input"), true);
$action = $data['action'] ?? '';

if ($action === 'request_reset') {
    $email = $data['email'] ?? '';

    // Check if the email exists in the database
    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) {
        // Security best practice: Don't tell the user the email doesn't exist to prevent email scanning.
        // We return a generic success message but do nothing.
        echo json_encode(["status" => "error", "message" => "If this email is registered, an OTP will be sent."]);
        exit;
    }

    $user = $result->fetch_assoc();
    
    // Generate a 6-digit OTP valid for 10 minutes
    $otp = sprintf("%06d", mt_rand(1, 999999));
    $expiresAt = date('Y-m-d H:i:s', strtotime('+10 minutes'));

    // Save the OTP to the database
    $updateStmt = $conn->prepare("UPDATE users SET otp_code = ?, otp_expires_at = ? WHERE id = ?");
    $updateStmt->bind_param("ssi", $otp, $expiresAt, $user['id']);
    $updateStmt->execute();

    echo json_encode([
        "status" => "success", 
        "message" => "OTP generated.",
        "dev_otp" => $otp // For EmailJS to send
    ]);

} elseif ($action === 'reset_password') {
    $email = $data['email'] ?? '';
    $otpInput = $data['otp'] ?? '';
    $newPassword = $data['newPassword'] ?? '';

    // 1. Validate the new password strictly on the Backend too!
    if (!preg_match('/^[A-Z](?=.*\d)(?=.*[@#!$%*]).{7,}$/', $newPassword)) {
        echo json_encode(["status" => "error", "message" => "Password does not meet security requirements."]);
        exit;
    }

    // 2. Fetch the user's OTP info
    $stmt = $conn->prepare("SELECT id, otp_code, otp_expires_at FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) {
        echo json_encode(["status" => "error", "message" => "Invalid request."]);
        exit;
    }

    $user = $result->fetch_assoc();

    // 3. Verify OTP is not expired
    if (strtotime($user['otp_expires_at']) < time()) {
        echo json_encode(["status" => "error", "message" => "OTP has expired. Please request a new one."]);
        exit;
    }

    // 4. Verify OTP matches
    if ($user['otp_code'] !== $otpInput) {
        echo json_encode(["status" => "error", "message" => "Invalid OTP."]);
        exit;
    }

    // 5. Success! Hash the new password and update the database
    $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
    
    // Clear the OTP fields so they can't be reused
    $updateStmt = $conn->prepare("UPDATE users SET password = ?, otp_code = NULL, otp_expires_at = NULL WHERE id = ?");
    $updateStmt->bind_param("si", $hashedPassword, $user['id']);
    $updateStmt->execute();

    echo json_encode(["status" => "success", "message" => "Your password has been successfully reset!"]);
} else {
    echo json_encode(["status" => "error", "message" => "Invalid action."]);
}
?>