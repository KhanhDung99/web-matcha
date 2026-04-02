<?php
session_start();
include 'connect.php';
header('Content-Type: application/json');

if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] != 1) { 
    echo json_encode(["status" => "error", "message" => "Unauthorized access."]); exit(); 
}

// 1. Thống kê Trạng thái Đơn hàng
$statusCounts = ['Pending' => 0, 'Processing' => 0, 'Completed' => 0, 'Cancelled' => 0];
$resStatus = $conn->query("SELECT status, COUNT(*) as count FROM orders GROUP BY status");
if ($resStatus) {
    while($row = $resStatus->fetch_assoc()) {
        if(array_key_exists($row['status'], $statusCounts)) {
            $statusCounts[$row['status']] = (int)$row['count'];
        }
    }
}

// 2. Thống kê Doanh thu (7 ngày gần nhất)
$revenueDates = [];
$revenueTotals = [];
$rawData = [];

// Tạo sẵn mảng 7 ngày qua để biểu đồ không bị đứt quãng nếu có ngày không có đơn
for ($i = 6; $i >= 0; $i--) {
    $date = date('Y-m-d', strtotime("-$i days"));
    $revenueDates[] = date('d/m', strtotime($date));
    $rawData[$date] = 0;
}

$resRev = $conn->query("SELECT DATE(order_date) as date, SUM(total_amount) as total FROM orders WHERE status != 'Cancelled' AND order_date >= DATE(NOW() - INTERVAL 7 DAY) GROUP BY DATE(order_date)");
if ($resRev) {
    while($row = $resRev->fetch_assoc()) {
        if(isset($rawData[$row['date']])) {
            $rawData[$row['date']] = (int)$row['total'];
        }
    }
}
$revenueTotals = array_values($rawData);

// 3. Top Danh mục Bán chạy nhất
$catLabels = [];
$catData = [];
$resCat = $conn->query("SELECT c.name, SUM(od.quantity) as total_sold FROM order_details od JOIN products p ON od.product_id = p.id JOIN categories c ON p.category_id = c.id JOIN orders o ON od.order_id = o.id WHERE o.status = 'Completed' GROUP BY c.id ORDER BY total_sold DESC LIMIT 5");
if ($resCat) {
    while($row = $resCat->fetch_assoc()) {
        $catLabels[] = $row['name'];
        $catData[] = (int)$row['total_sold'];
    }
}

echo json_encode([
    "status" => "success",
    "orderStatus" => array_values($statusCounts), // [Pending, Processing, Completed, Cancelled]
    "revenueLabels" => $revenueDates,
    "revenueData" => $revenueTotals,
    "catLabels" => $catLabels,
    "catData" => $catData
]);
$conn->close();
?>