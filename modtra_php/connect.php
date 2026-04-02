<?php
// 1. Khai báo thông tin "chìa khóa" để mở cửa nhà kho XAMPP
$servername = "localhost"; // Tên máy chủ (chạy trên máy cá nhân)
$username = "root";        // Tên đăng nhập mặc định của XAMPP
$password = "";            // Mật khẩu mặc định của XAMPP (để trống)
$dbname = "db_modtra";     // Tên Cơ sở dữ liệu bạn vừa tạo lúc nãy

// 2. Lệnh tạo kết nối
$conn = new mysqli($servername, $username, $password, $dbname);

// 3. Ép kiểu chữ UTF-8 để tiếng Việt (Matcha, Cà phê) không bị lỗi font
mysqli_set_charset($conn, 'UTF8');

// 4. Kiểm tra xem có kết nối thành công không
if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}

// Bỏ dấu // ở dòng dưới để test thử, test xong thì thêm // vào lại để ẩn đi
// echo "Kết nối Database db_modtra thành công rực rỡ!";
?>