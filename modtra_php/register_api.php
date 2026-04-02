<?php
// 1. Include database connection
include 'connect.php';

// 2. Set headers to allow API requests and return JSON format
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');

// 3. Only accept POST requests
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // 4. Get the raw JSON data sent from Javascript
    $rawData = file_get_contents("php://input");
    $data = json_decode($rawData, true);

    // 5. Extract variables
    $fullName = isset($data['fullName']) ? trim($data['fullName']) : '';
    $email = isset($data['email']) ? strtolower(trim($data['email'])) : '';
    $password = isset($data['password']) ? $data['password'] : '';

    // Basic Validation
    if (empty($fullName) || empty($email) || empty($password)) {
        echo json_encode(["status" => "error", "message" => "Please fill in all required fields."]);
        exit;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(["status" => "error", "message" => "Please enter a valid email address."]);
        exit;
    }

    // --- NEW STRICT PASSWORD VALIDATION ---
    if (!preg_match('/^[A-Z](?=.*\d)(?=.*[@#!$%*]).{7,}$/', $password)) {
        echo json_encode([
            "status" => "error", 
            "message" => "Password must start with a capital letter, contain at least 1 digit and 1 special character (@#!$%*), and be at least 8 characters long."
        ]);
        exit;
    }
    // --------------------------------------

    // 6. Check if email already exists in the database (case-insensitive)
    // ... (Keep the rest of your existing code below this)

    // 6. Check if email already exists in the database (case-insensitive)
    $checkSql = "SELECT id FROM users WHERE LOWER(email) = ?";
    $lowerEmail = strtolower($email);

    $stmtCheck = $conn->prepare($checkSql);
    if (!$stmtCheck) {
        echo json_encode(["status" => "error", "message" => "Database error: failed to prepare statement."]);
        exit;
    }

    $stmtCheck->bind_param("s", $lowerEmail);
    $stmtCheck->execute();
    $stmtCheck->store_result();

    if ($stmtCheck->num_rows > 0) {
        // Email is already taken
        $stmtCheck->close();
        echo json_encode(["status" => "error", "message" => "This email is already registered."]);
        exit;
    }
    $stmtCheck->close();

    // 7. Hash the password for security
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    
    // Set default role as 0 (Customer)
    $role = 0;
    $emailToStore = $lowerEmail; // Always store lowercase emails in DB

    // 8. Insert the new user into the database
    $insertSql = "INSERT INTO users (full_name, email, password, role) VALUES (?, ?, ?, ?)";
    $stmtInsert = $conn->prepare($insertSql);
    $stmtInsert->bind_param("sssi", $fullName, $emailToStore, $hashedPassword, $role);

    if ($stmtInsert->execute()) {
        // Success
        echo json_encode([
            "status" => "success", 
            "message" => "Account created successfully!"
        ]);
    } else {
        $errorMsg = $stmtInsert->error;
        if (stripos($errorMsg, 'duplicate') !== false || stripos($errorMsg, 'unique') !== false) {
            echo json_encode(["status" => "error", "message" => "This email is already registered."]);
        } else {
            echo json_encode(["status" => "error", "message" => "Database error: " . $errorMsg]);
        }
    }

    $stmtInsert->close();
    $conn->close();

} else {
    // If someone tries to access this file directly via URL (GET method)
    echo json_encode(["status" => "error", "message" => "Invalid request method."]);
}
?>