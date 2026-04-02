<?php
session_start();
// Chấp nhận cả 1 (Admin) và 2 (Staff)
if (!isset($_SESSION['user_role']) || !in_array($_SESSION['user_role'], [1, 2])) {
    header("Location: admin-login.php");
    exit();
}
include 'connect.php';
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modtra Admin | Deliveries</title>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        /* Standard Admin CSS */
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Be Vietnam Pro', sans-serif; }
        body { display: flex; background-color: #F4F7F6; color: #333; height: 100vh; overflow: hidden; animation: fadeIn 0.5s ease-in-out; }
        .sidebar { width: 260px; background-color: #FFFFFF; box-shadow: 2px 0 20px rgba(0,0,0,0.05); display: flex; flex-direction: column; animation: slideInLeft 0.5s ease-out; }
        .sidebar-header { padding: 30px; text-align: center; border-bottom: 1px solid #EEE; }
        .sidebar-header h2 { color: #4B6B4A; font-weight: 700; font-size: 24px; letter-spacing: 1px; animation: fadeInUp 0.6s ease-out 0.2s both; }
        .nav-links { list-style: none; padding: 20px 0; flex: 1; }
        .nav-links li { padding: 0 20px; margin-bottom: 10px; animation: fadeInUp 0.6s ease-out 0.3s both; }
        .nav-links a { display: flex; align-items: center; padding: 15px 20px; color: #666; text-decoration: none; border-radius: 12px; font-weight: 600; transition: all 0.3s ease; }
        .nav-links a svg { width: 20px; height: 20px; margin-right: 15px; transition: transform 0.3s ease; }
        .nav-links a:hover, .nav-links a.active { background-color: #F0F5EF; color: #4B6B4A; transform: translateX(5px); }
        .nav-links a:hover svg { transform: scale(1.1); }
        .sidebar-footer { padding: 20px; border-top: 1px solid #EEE; }
        .logout-btn { display: flex; align-items: center; justify-content: center; width: 100%; padding: 10px 15px; background: #FFF0F0; color: #E74C3C; border: none; border-radius: 10px; font-weight: 600; font-size: 14px; cursor: pointer; transition: all 0.3s ease; gap: 8px; }
        .logout-btn:hover { background: #FFE0E0; transform: translateY(-2px); box-shadow: 0 4px 12px rgba(231, 76, 60, 0.3); }
        .logout-btn svg { width: 18px; height: 18px; flex-shrink: 0; transition: transform 0.3s ease; }
        .logout-btn:hover svg { transform: rotate(180deg); }
        .main-content { flex: 1; display: flex; flex-direction: column; overflow-y: auto; animation: fadeIn 0.5s ease-out 0.3s both; }
        .top-navbar { background: #FFF; padding: 20px 40px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 10px rgba(0,0,0,0.02); animation: slideDown 0.5s ease-out 0.4s both; }
        .admin-profile { display: flex; align-items: center; gap: 15px; font-weight: 600; color: #4B6B4A; }
        .content-wrapper { padding: 40px; }
        .data-card { background: #FFF; border-radius: 20px; padding: 30px; box-shadow: 0 5px 20px rgba(0,0,0,0.03); animation: fadeInUp 0.6s ease-out 0.5s both; }
        .card-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 15px; text-align: left; border-bottom: 1px solid #EEE; transition: all 0.3s ease; }
        th { color: #888; font-size: 13px; text-transform: uppercase; letter-spacing: 1px; }
        td { font-size: 15px; color: #444; font-weight: 500; }
        tbody tr { transition: all 0.3s ease; }
        tbody tr:hover { background-color: #F8F9FA; transform: scale(1.01); box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
        .action-btn { background: none; border: none; color: #3498DB; cursor: pointer; font-weight: 600; margin-right: 10px; padding: 6px 12px; border-radius: 6px; transition: all 0.3s ease; position: relative; overflow: hidden; }
        .action-btn:hover { background: #EBF5FB; transform: translateY(-2px); box-shadow: 0 4px 12px rgba(52, 152, 219, 0.3); }
        .action-btn::before { content: ''; position: absolute; top: 50%; left: 50%; width: 0; height: 0; background: rgba(255,255,255,0.5); border-radius: 50%; transform: translate(-50%, -50%); transition: width 0.6s, height 0.6s; }
        .action-btn:active::before { width: 300px; height: 300px; }
        
        .status-badge { padding: 5px 12px; border-radius: 20px; font-size: 12px; font-weight: 700; transition: all 0.3s ease; }
        .status-Processing { background: #EBF5FB; color: #3498DB; border: 1px solid #3498DB; }
        .status-Shipped { background: #FEF5E7; color: #E67E22; border: 1px solid #E67E22; }
        .status-Completed { background: #EAFAF1; color: #27AE60; border: 1px solid #27AE60; }
        
        .address-box { font-size: 13px; color: #666; line-height: 1.4; max-width: 250px; }

        /* Keyframe Animations */
        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
        @keyframes fadeInUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes slideInLeft { from { transform: translateX(-100%); } to { transform: translateX(0); } }
        @keyframes slideDown { from { transform: translateY(-100%); } to { transform: translateY(0); } }

        /* Loading Animation for Updates */
        .loading { position: relative; pointer-events: none; }
        .loading::after { content: ''; position: absolute; top: 50%; left: 50%; width: 20px; height: 20px; margin: -10px 0 0 -10px; border: 2px solid #f3f3f3; border-top: 2px solid #3498db; border-radius: 50%; animation: spin 1s linear infinite; }
        @keyframes spin { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }
    </style>
</head>
<body>

    <aside class="sidebar">
        <div class="sidebar-header"><h2>MODTRA ADMIN</h2></div>
       <ul class="nav-links">
            <li><a href="admin-dashboard.php" class="<?php echo ($currentPage == 'admin-dashboard.php') ? 'active' : ''; ?>">
                <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg> Dashboard
            </a></li>
            
            <?php if($_SESSION['user_role'] == 2): ?>
            <li><a href="admin-pos.php" class="<?php echo ($currentPage == 'admin-pos.php') ? 'active' : ''; ?>">
                <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg> POS System
            </a></li>
            <?php endif; ?>

            <?php if($_SESSION['user_role'] == 1): ?>
            <li><a href="admin-categories.php" class="<?php echo ($currentPage == 'admin-categories.php') ? 'active' : ''; ?>">
                <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg> Categories
            </a></li>
            <li><a href="admin-products.php" class="<?php echo ($currentPage == 'admin-products.php') ? 'active' : ''; ?>">
                <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg> Products
            </a></li>
            <?php endif; ?>

            <li><a href="admin-orders.php" class="<?php echo ($currentPage == 'admin-orders.php') ? 'active' : ''; ?>">
                <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg> Orders
            </a></li>
            <li><a href="admin-deliveries.php" class="<?php echo ($currentPage == 'admin-deliveries.php') ? 'active' : ''; ?>">
                <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z"></path><path stroke-linecap="round" stroke-linejoin="round" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0"></path></svg> Deliveries
            </a></li>

            <?php if($_SESSION['user_role'] == 1): ?>
            <li><a href="admin-employees.php" class="<?php echo ($currentPage == 'admin-employees.php') ? 'active' : ''; ?>">
                <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg> Employees
            </a></li>
            <?php endif; ?>
        </ul>
        <div class="sidebar-footer">
            <button class="logout-btn" id="btnLogout"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg> Log Out</button>
        </div>
    </aside>

    <main class="main-content">
        <nav class="top-navbar">
            <h3 style="color: #888; font-weight: 500;">Welcome back, <?php echo $_SESSION['user_name']; ?></h3>
            <div class="admin-profile">
                <span><?php echo $_SESSION['user_email']; ?></span>
                <div style="width: 40px; height: 40px; background: #4B6B4A; color: white; border-radius: 50%; display: flex; justify-content: center; align-items: center; font-size: 18px;">
                    <?php echo strtoupper(substr($_SESSION['user_name'], 0, 1)); ?>
                </div>
            </div>
        </nav>

        <div class="content-wrapper">
            <div class="data-card">
                <div class="card-header">
                    <h2>Delivery Management</h2>
                    <p style="color: #888; font-size: 14px;">Manage orders that are ready for dispatch or currently in transit.</p>
                </div>
                <table>
                    <thead>
                        <tr>
                            <th>Order ID</th><th>Customer</th><th>Shipping Address</th><th>Amount</th><th>Status</th><th>Update</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Chỉ lấy các đơn hàng đang chuẩn bị (Processing) hoặc đang giao (Shipped)
                        // Bỏ qua Pending (Chưa duyệt) và Cancelled (Đã hủy)
                        $query = "SELECT o.id, u.full_name, u.email, o.shipping_address, o.total_amount, o.status, o.order_date 
                                  FROM orders o JOIN users u ON o.user_id = u.id 
                                  WHERE o.status IN ('Processing', 'Shipped', 'Completed') 
                                  ORDER BY CASE o.status WHEN 'Shipped' THEN 1 WHEN 'Processing' THEN 2 ELSE 3 END, o.order_date DESC LIMIT 50";
                        $deliveries = $conn->query($query);
                        
                        if ($deliveries && $deliveries->num_rows > 0) {
                            while($del = $deliveries->fetch_assoc()) {
                                $statusClass = 'status-' . $del['status'];
                                
                                echo "<tr>";
                                echo "<td><strong>#ORD-{$del['id']}</strong><br><small style='color:#888;'>".date('d M Y', strtotime($del['order_date']))."</small></td>";
                                echo "<td><strong>{$del['full_name']}</strong><br><small style='color:#888;'>{$del['email']}</small></td>";
                                echo "<td><div class='address-box'>{$del['shipping_address']}</div></td>";
                                echo "<td><strong style='color:#4B6B4A;'>".number_format($del['total_amount'], 0, ',', '.')."đ</strong></td>";
                                echo "<td><span class='status-badge {$statusClass}'>{$del['status']}</span></td>";
                                echo "<td>";
                                
                                // Nút Action dựa theo trạng thái hiện tại
                                if ($del['status'] == 'Processing') {
                                    echo "<button class='action-btn' style='color:#E67E22;' onclick='updateDelivery({$del['id']}, \"Shipped\")'>Ship Order 🚚</button>";
                                } elseif ($del['status'] == 'Shipped') {
                                    echo "<button class='action-btn' style='color:#27AE60;' onclick='updateDelivery({$del['id']}, \"Completed\")'>Mark Delivered ✅</button>";
                                } else {
                                    echo "<span style='color:#aaa; font-size: 13px;'>Done</span>";
                                }
                                
                                echo "</td></tr>";
                            }
                        } else {
                            echo "<tr><td colspan='6' style='text-align: center;'>No active deliveries at the moment.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <script>
        document.getElementById('btnLogout').addEventListener('click', () => {
            Swal.fire({
                title: 'Logging Out?', text: "You will need 2FA to access the dashboard again.", icon: 'warning',
                showCancelButton: true, confirmButtonColor: '#E74C3C', confirmButtonText: 'Yes, log out!'
            }).then((result) => {
                if (result.isConfirmed) {
                    localStorage.removeItem('isAdminLoggedIn');
                    fetch('logout_api.php', { method: 'POST' }).then(() => { window.location.href = 'admin-login.php'; });
                }
            });
        });

        // Hàm cập nhật trạng thái vận chuyển
        window.updateDelivery = function(orderId, newStatus) {
            let actionText = newStatus === 'Shipped' ? 'hand this order over to shipping' : 'mark this order as successfully delivered';
            
            Swal.fire({
                title: 'Update Delivery?',
                text: `Are you sure you want to ${actionText}?`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#4B6B4A',
                confirmButtonText: 'Yes, update it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    fetch('api_update_delivery.php', { 
                        method: 'POST', 
                        headers: { 'Content-Type': 'application/json' }, 
                        body: JSON.stringify({ id: orderId, status: newStatus }) 
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (data.status === 'success') {
                            Swal.fire({ icon: 'success', title: 'Updated!', text: `Order is now ${newStatus}.`, timer: 1500, showConfirmButton: false })
                            .then(() => window.location.reload());
                        } else {
                            Swal.fire('Error', data.message, 'error');
                        }
                    });
                }
            });
        };
    </script>
</body>
</html>