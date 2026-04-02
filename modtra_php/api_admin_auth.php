<?php
session_start();
include 'connect.php';

// Ép MySQLi ném ra lỗi để ta bắt (catch), không cho in ra màn hình
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
header('Content-Type: application/json; charset=utf-8');

$data = json_decode(file_get_contents("php://input"), true);
$action = $data['action'] ?? '';

try {
    // =========================================================================
    // BƯỚC 1: KIỂM TRA MẬT KHẨU & TẠO OTP LOGIN (request_otp)
    // =========================================================================
    if ($action === 'request_otp') {
        $email = $data['email'] ?? '';
        $password = $data['password'] ?? '';

        $stmt = $conn->prepare("SELECT id, password, role, failed_attempts, locked_until FROM users WHERE email = ? AND role IN (1, 2)");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 0) {
            echo json_encode(["status" => "error", "message" => "Invalid admin or staff credentials."]);
            exit;
        }

        $admin = $result->fetch_assoc();

        if ($admin['locked_until'] !== null && strtotime($admin['locked_until']) > time()) {
            $minutesLeft = ceil((strtotime($admin['locked_until']) - time()) / 60);
            echo json_encode(["status" => "error", "message" => "Account locked. Try again in $minutesLeft minutes."]);
            exit;
        }

        if (!password_verify($password, $admin['password'])) {
            echo json_encode(["status" => "error", "message" => "Invalid credentials."]);
            exit;
        }

        $otp = sprintf("%06d", mt_rand(1, 999999));
        $expiresAt = date('Y-m-d H:i:s', strtotime('+5 minutes'));

        $updateStmt = $conn->prepare("UPDATE users SET otp_code = ?, otp_expires_at = ?, failed_attempts = 0, locked_until = NULL WHERE id = ?");
        $updateStmt->bind_param("ssi", $otp, $expiresAt, $admin['id']);
        $updateStmt->execute();

        echo json_encode([
            "status" => "success", 
            "message" => "Credentials verified. Proceeding to OTP.",
            "dev_otp" => $otp 
        ]);

    // =========================================================================
    // BƯỚC 2: XÁC MINH MÃ OTP LOGIN (verify_otp)
    // =========================================================================
    } elseif ($action === 'verify_otp') {
        $email = $data['email'] ?? '';
        $otpInput = $data['otp'] ?? '';

        $stmt = $conn->prepare("SELECT id, full_name, role, otp_code, otp_expires_at, failed_attempts, locked_until FROM users WHERE email = ? AND role IN (1, 2)");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 0) {
            echo json_encode(["status" => "error", "message" => "Invalid session."]);
            exit;
        }

        $admin = $result->fetch_assoc();

        if ($admin['locked_until'] !== null && strtotime($admin['locked_until']) > time()) {
            $minutesLeft = ceil((strtotime($admin['locked_until']) - time()) / 60);
            echo json_encode(["status" => "error", "message" => "Account is locked. Try again in $minutesLeft minutes."]);
            exit;
        }

        if (strtotime($admin['otp_expires_at']) < time()) {
            echo json_encode(["status" => "error", "message" => "OTP has expired. Please request a new one."]);
            exit;
        }

        if ($admin['otp_code'] !== $otpInput) {
            $newAttempts = $admin['failed_attempts'] + 1;
            if ($newAttempts >= 5) {
                $lockTime = date('Y-m-d H:i:s', strtotime('+15 minutes'));
                $lockStmt = $conn->prepare("UPDATE users SET failed_attempts = ?, locked_until = ? WHERE id = ?");
                $lockStmt->bind_param("isi", $newAttempts, $lockTime, $admin['id']);
                $lockStmt->execute();
                echo json_encode(["status" => "error", "message" => "Maximum attempts reached. Account locked for 15 minutes!"]);
            } else {
                $failStmt = $conn->prepare("UPDATE users SET failed_attempts = ? WHERE id = ?");
                $failStmt->bind_param("ii", $newAttempts, $admin['id']);
                $failStmt->execute();
                $attemptsLeft = 5 - $newAttempts;
                echo json_encode(["status" => "error", "message" => "Invalid OTP. You have $attemptsLeft attempts left."]);
            }
            exit;
        }

        $clearStmt = $conn->prepare("UPDATE users SET otp_code = NULL, otp_expires_at = NULL, failed_attempts = 0 WHERE id = ?");
        $clearStmt->bind_param("i", $admin['id']);
        $clearStmt->execute();

        $_SESSION['user_id'] = $admin['id'];
        $_SESSION['user_name'] = $admin['full_name'];
        $_SESSION['user_email'] = $email;
        $_SESSION['user_role'] = $admin['role'];

        echo json_encode(["status" => "success", "message" => "Login successful!"]);

    // =========================================================================
    // BƯỚC 3 & 4: QUÊN MẬT KHẨU
    // =========================================================================
    } elseif ($action === 'request_reset') {
        $email = $data['email'] ?? '';

        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ? AND role IN (1, 2)");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 0) {
            echo json_encode(["status" => "error", "message" => "Account not found or not authorized."]);
            exit;
        }

        $admin = $result->fetch_assoc();
        $otp = sprintf("%06d", mt_rand(1, 999999));
        $expiresAt = date('Y-m-d H:i:s', strtotime('+10 minutes'));

        $updateStmt = $conn->prepare("UPDATE users SET otp_code = ?, otp_expires_at = ? WHERE id = ?");
        $updateStmt->bind_param("ssi", $otp, $expiresAt, $admin['id']);
        $updateStmt->execute();

        echo json_encode(["status" => "success", "dev_otp" => $otp]);

    } elseif ($action === 'reset_password') {
        $email = $data['email'] ?? '';
        $otpInput = $data['otp'] ?? '';
        $newPassword = $data['newPassword'] ?? '';

        if (!preg_match('/^[A-Z](?=.*\d)(?=.*[@#!$%*]).{7,}$/', $newPassword)) {
            echo json_encode(["status" => "error", "message" => "Password does not meet security requirements."]);
            exit;
        }

        $stmt = $conn->prepare("SELECT id, otp_code, otp_expires_at FROM users WHERE email = ? AND role IN (1, 2)");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 0) {
            echo json_encode(["status" => "error", "message" => "Invalid request."]);
            exit;
        }

        $admin = $result->fetch_assoc();

        if (strtotime($admin['otp_expires_at']) < time()) {
            echo json_encode(["status" => "error", "message" => "OTP has expired. Please request a new one."]);
            exit;
        }

        if ($admin['otp_code'] !== $otpInput) {
            echo json_encode(["status" => "error", "message" => "Invalid OTP."]);
            exit;
        }

        $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
        $updateStmt = $conn->prepare("UPDATE users SET password = ?, otp_code = NULL, otp_expires_at = NULL, failed_attempts = 0, locked_until = NULL WHERE id = ?");
        $updateStmt->bind_param("si", $hashedPassword, $admin['id']);
        $updateStmt->execute();

        echo json_encode(["status" => "success", "message" => "Password has been reset securely!"]);

    } else {
        echo json_encode(["status" => "error", "message" => "Invalid action."]);
    }

} catch (Exception $e) {
    // Nếu có bất kỳ lỗi nào xảy ra (kể cả lỗi SQL), trả về JSON sạch sẽ!
    echo json_encode([
        "status" => "error", 
        "message" => "System Error: " . $e->getMessage()
    ]);
}
?>