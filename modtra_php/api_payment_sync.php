<?php
// Nơi lưu trữ trạng thái giao dịch tạm thời (dùng chung thư mục uploads)
$action = $_GET['action'] ?? '';
$txn = $_GET['txn'] ?? '';

if (!$txn) exit(json_encode(['status' => 'error']));
$file = "uploads/txn_$txn.txt"; 

if ($action == 'create') {
    // Khi máy tính mở QR, tạo một giao dịch chờ
    if (!file_exists("uploads")) mkdir("uploads", 0777, true);
    file_put_contents($file, 'PENDING');
    echo json_encode(['status' => 'success']);
} 
elseif ($action == 'pay') {
    // Khi điện thoại bấm thanh toán, cập nhật thành đã trả tiền
    file_put_contents($file, 'PAID');
    echo json_encode(['status' => 'success']);
} 
elseif ($action == 'check') {
    // Máy tính liên tục gọi vào đây để hỏi xem điện thoại đã trả tiền chưa
    if (file_exists($file) && file_get_contents($file) == 'PAID') {
        echo json_encode(['status' => 'PAID']);
        unlink($file); // Xóa file dọn dẹp sau khi xong
    } else {
        echo json_encode(['status' => 'PENDING']);
    }
}
?>