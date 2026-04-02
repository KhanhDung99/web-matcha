<?php
// 1. Start session to keep the user logged in across pages
session_start();

// 2. Include database connection
include 'connect.php';

// 3. Set headers for JSON API response
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');

// 4. Only accept POST requests
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Get the raw JSON data sent from Javascript (Fetch API)
    $rawData = file_get_contents("php://input");
    $data = json_decode($rawData, true);

    // Extract variables
    $email = isset($data['email']) ? strtolower(trim($data['email'])) : '';
    $password = isset($data['password']) ? $data['password'] : '';

    // Basic Validation
    if (empty($email) || empty($password)) {
        echo json_encode(["status" => "error", "message" => "Please enter both email and password."]);
        exit;
    }

    // 5. Look for the user in the database (case-insensitive email lookup)
    $sql = "SELECT id, full_name, password, role FROM users WHERE LOWER(email) = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    // 6. Check if user exists
    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();

        // 7. Verify the hashed password
        if (password_verify($password, $user['password'])) {
            
            // Password is correct! Save user data into PHP Session securely
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['full_name'];
            $_SESSION['user_email'] = $email;
            $_SESSION['user_role'] = $user['role'];

            // Return success response to Javascript
            echo json_encode([
                "status" => "success",
                "message" => "Login successful!",
                "data" => [
                    "name" => $user['full_name'],
                    "email" => $email,
                    "role" => $user['role'] // 0 = Customer, 1 = Admin
                ]
            ]);

        } else {
            // Wrong password
            echo json_encode(["status" => "error", "message" => "Incorrect password."]);
        }
    } else {
        // Email not found
        echo json_encode(["status" => "error", "message" => "Account does not exist."]);
    }

    $stmt->close();
    $conn->close();

} else {
    // Invalid request method
    echo json_encode(["status" => "error", "message" => "Invalid request method."]);
}
?>