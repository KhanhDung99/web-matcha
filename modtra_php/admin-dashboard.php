<?php
session_start();
include 'connect.php';

// Cho phép cả Admin (1) và Staff (2) truy cập
if (!isset($_SESSION['user_role']) || !in_array($_SESSION['user_role'], [1, 2])) { 
    header("Location: admin-login.php"); 
    exit(); 
}

$currentPage = basename($_SERVER['PHP_SELF']);
$userName = $_SESSION['user_name'] ?? 'Staff';
$userRole = $_SESSION['user_role'];

// ==========================================
// THỰC THI CÁC TRUY VẤN THỐNG KÊ (QUERIES)
// ==========================================

// 1. Đếm số đơn trong ngày hôm nay (bao gồm cả đơn Online và đơn POS)
$todayOrdersQ = $conn->query("SELECT COUNT(*) as count FROM orders WHERE DATE(order_date) = CURDATE()");
$todayOrders = $todayOrdersQ->fetch_assoc()['count'];

// 2. Tổng doanh thu hôm nay (Chỉ tính những đơn đã thanh toán hoặc hoàn thành)
// Chúng ta tính cả 'Completed' (từ POS) và 'Processing'/'Paid' (từ Web)
$todayRevQ = $conn->query("SELECT SUM(total_amount) as total FROM orders 
                             WHERE DATE(order_date) = CURDATE() 
                             AND status IN ('Completed', 'Processing', 'Paid')");
$todayRevenue = $todayRevQ->fetch_assoc()['total'] ?? 0;

// 3. Số đơn CẦN XỬ LÝ (Thông báo khẩn)
$pendingQ = $conn->query("SELECT COUNT(*) as count FROM orders WHERE status IN ('Pending', 'Processing')");
$pendingCount = $pendingQ->fetch_assoc()['count'];

// 4. Lấy danh sách 5 sản phẩm bán chạy nhất
$bestSellersQ = $conn->query("
    SELECT p.name, p.image, SUM(od.quantity) as total_sold 
    FROM order_details od 
    JOIN products p ON od.product_id = p.id 
    JOIN orders o ON od.order_id = o.id
    WHERE o.status != 'Cancelled'
    GROUP BY od.product_id 
    ORDER BY total_sold DESC 
    LIMIT 5
");

// 5. Lấy 5 thông báo đơn hàng mới nhất cần xử lý
$recentOrdersQ = $conn->query("
    SELECT o.id, u.full_name, o.total_amount, o.status, o.order_date 
    FROM orders o 
    JOIN users u ON o.user_id = u.id 
    WHERE o.status IN ('Pending', 'Processing')
    ORDER BY o.order_date DESC 
    LIMIT 5
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modtra | Operational Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        :root {
            --primary-color: #4B6B4A;
            --secondary-color: #1ABC9C;
            --accent-color: #E74C3C;
            --background-color: #F4F7F6;
            --card-bg: #FFFFFF;
            --text-color: #333;
            --text-muted: #888;
            --shadow: rgba(0,0,0,0.03);
            --shadow-hover: rgba(75,107,74,0.05);
            --border-radius: 20px;
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Be Vietnam Pro', sans-serif; }
        body { display: flex; background: linear-gradient(135deg, var(--background-color) 0%, #E8F4F8 100%); color: var(--text-color); height: 100vh; overflow: hidden; }

        /* Sidebar */
        .sidebar { width: 260px; background: var(--card-bg); box-shadow: 2px 0 20px var(--shadow); display: flex; flex-direction: column; z-index: 10; transition: var(--transition); }
        .sidebar-header { padding: 30px; text-align: center; border-bottom: 1px solid #EEE; }
        .sidebar-header h2 { color: var(--primary-color); font-weight: 800; font-size: 24px; letter-spacing: 1px; transition: var(--transition); }
        .sidebar-header h2:hover { transform: scale(1.05); }
        .nav-links { list-style: none; padding: 20px 0; flex: 1; }
        .nav-links li { padding: 0 20px; margin-bottom: 5px; }
        .nav-links a { display: flex; align-items: center; padding: 14px 20px; color: #666; text-decoration: none; border-radius: 12px; font-weight: 600; transition: var(--transition); position: relative; overflow: hidden; }
        .nav-links a::before { content: ''; position: absolute; top: 0; left: -100%; width: 100%; height: 100%; background: linear-gradient(90deg, transparent, rgba(75,107,74,0.1), transparent); transition: left 0.5s; }
        .nav-links a:hover::before { left: 100%; }
        .nav-links a svg { width: 20px; height: 20px; margin-right: 15px; transition: var(--transition); }
        .nav-links a:hover, .nav-links a.active { background: linear-gradient(135deg, #F0F5EF 0%, #E8F1E8 100%); color: var(--primary-color); transform: translateX(5px); }
        .sidebar-footer { padding: 20px; border-top: 1px solid #EEE; }
        .logout-btn { display: flex; align-items: center; justify-content: center; width: 100%; padding: 8px; background: linear-gradient(135deg, #FFF0F0 0%, #FFE0E0 100%); color: var(--accent-color); border: none; border-radius: 8px; font-weight: 600; cursor: pointer; transition: var(--transition); gap: 6px; box-shadow: 0 4px 15px rgba(231,76,60,0.1); }
        .logout-btn:hover { background: linear-gradient(135deg, #FFE0E0 0%, #FFD0D0 100%); transform: translateY(-2px); box-shadow: 0 6px 20px rgba(231,76,60,0.2); }
        .logout-btn svg { width: 18px; height: 18px; transition: transform 0.3s ease; }
        .logout-btn:hover svg { transform: rotate(180deg); }
        .logout-btn:focus { outline: none; box-shadow: 0 0 0 3px rgba(231,76,60,0.3); }

        /* Main Content */
        .main-content { flex: 1; display: flex; flex-direction: column; overflow-y: auto; }
        .top-navbar { background: var(--card-bg); padding: 20px 40px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 10px var(--shadow); transition: var(--transition); }
        .admin-profile { display: flex; align-items: center; gap: 15px; font-weight: 600; color: var(--primary-color); }
        .admin-profile div { transition: var(--transition); }
        .admin-profile div:hover { transform: scale(1.1); }

        .content-wrapper { padding: 30px 40px; animation: fadeInUp 0.6s ease-out; }
        @keyframes fadeInUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }

        /* Stats Grid */
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-bottom: 30px; }
        .stat-card { background: var(--card-bg); padding: 25px; border-radius: var(--border-radius); box-shadow: 0 5px 20px var(--shadow); display: flex; align-items: center; gap: 20px; transition: var(--transition); position: relative; overflow: hidden; }
        .stat-card::before { content: ''; position: absolute; top: 0; left: -100%; width: 100%; height: 100%; background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent); transition: left 0.5s; }
        .stat-card:hover::before { left: 100%; }
        .stat-card:hover { transform: translateY(-8px) scale(1.02); box-shadow: 0 10px 30px var(--shadow-hover); }
        .stat-icon { width: 60px; height: 60px; border-radius: 15px; display: flex; justify-content: center; align-items: center; font-size: 28px; transition: var(--transition); }
        .stat-info h4 { color: var(--text-muted); font-size: 14px; font-weight: 600; margin-bottom: 5px; text-transform: uppercase; letter-spacing: 0.5px; }
        .stat-info h2 { color: #2D3B2D; font-size: 28px; font-weight: 800; transition: var(--transition); }

        /* Dashboard Row */
        .dashboard-row { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .data-panel { background: var(--card-bg); border-radius: var(--border-radius); padding: 25px; box-shadow: 0 5px 20px var(--shadow); transition: var(--transition); animation: slideIn 0.5s ease-out; }
        .data-panel:nth-child(2) { animation-delay: 0.1s; }
        @keyframes slideIn { from { opacity: 0; transform: translateX(-20px); } to { opacity: 1; transform: translateX(0); } }
        .data-panel:hover { transform: translateY(-5px); box-shadow: 0 10px 25px var(--shadow-hover); }
        .panel-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; border-bottom: 2px solid var(--background-color); padding-bottom: 15px; }
        .panel-header h3 { color: #2D3B2D; font-size: 18px; font-weight: 700; }

        /* List Styles */
        .item-list { display: flex; flex-direction: column; gap: 15px; }
        .list-item { display: flex; align-items: center; gap: 15px; padding: 15px; border-radius: 12px; transition: var(--transition); background: #FAFAFA; border: 1px solid #EEE; position: relative; overflow: hidden; }
        .list-item::before { content: ''; position: absolute; top: 0; left: -100%; width: 100%; height: 100%; background: linear-gradient(90deg, transparent, rgba(75,107,74,0.05), transparent); transition: left 0.4s; }
        .list-item:hover::before { left: 100%; }
        .list-item:hover { background: var(--card-bg); border-color: var(--primary-color); box-shadow: 0 5px 15px var(--shadow-hover); transform: translateX(5px); }
        .item-img { width: 50px; height: 50px; border-radius: 10px; object-fit: cover; background: #EEE; transition: var(--transition); }
        .item-img:hover { transform: scale(1.1); }
        .item-details { flex: 1; }
        .item-details h4 { color: var(--text-color); font-size: 15px; margin-bottom: 3px; transition: var(--transition); }
        .item-details p { color: var(--text-muted); font-size: 13px; }
        .item-value { font-weight: 800; color: var(--primary-color); font-size: 16px; transition: var(--transition); }

        .status-tag { padding: 4px 10px; border-radius: 8px; font-size: 12px; font-weight: 700; transition: var(--transition); }
        .tag-pending { background: linear-gradient(135deg, #FFF3CD 0%, #FFEAA7 100%); color: #F39C12; }
        .tag-processing { background: linear-gradient(135deg, #D6EAF8 0%, #AED6F1 100%); color: #3498DB; }

        .btn-view-all { color: var(--primary-color); text-decoration: none; font-size: 14px; font-weight: 600; transition: var(--transition); position: relative; }
        .btn-view-all::after { content: ''; position: absolute; bottom: 0; left: 0; width: 0; height: 2px; background: var(--primary-color); transition: width 0.3s; }
        .btn-view-all:hover::after { width: 100%; }
        .btn-view-all:hover { transform: translateY(-2px); }

        /* Responsive */
        @media (max-width: 768px) {
            .sidebar { width: 100%; position: fixed; top: 0; left: -100%; transition: left 0.3s; }
            .sidebar.open { left: 0; }
            .stats-grid { grid-template-columns: 1fr; }
            .dashboard-row { grid-template-columns: 1fr; }
            .top-navbar { padding: 15px 20px; }
            .content-wrapper { padding: 20px; }
        }
    </style>
</head>
<body>

    <aside class="sidebar">
        <div class="sidebar-header"><h2>MODTRA.</h2></div>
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
            <h3 style="color: #888; font-weight: 500;">Welcome back, <?php echo $userName; ?>! Here's what's happening today.</h3>
            <div class="admin-profile">
                <span><?php echo $_SESSION['user_email']; ?></span>
                <div style="width: 40px; height: 40px; background: #4B6B4A; color: white; border-radius: 50%; display: flex; justify-content: center; align-items: center; font-size: 18px;">
                    <?php echo strtoupper(substr($userName, 0, 1)); ?>
                </div>
            </div>
        </nav>

        <div class="content-wrapper">
            
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon" style="background: #E8F1E8; color: #4B6B4A;">📦</div>
                    <div class="stat-info">
                        <h4>Orders Today</h4>
                        <h2><?php echo $todayOrders; ?></h2>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon" style="background: #E8F8F5; color: #1ABC9C;">💵</div>
                    <div class="stat-info">
                        <h4>Revenue Today</h4>
                        <h2><?php echo number_format($todayRevenue, 0, ',', '.'); ?>đ</h2>
                    </div>
                </div>
                <div class="stat-card" style="border: 2px solid #FADBD8;">
                    <div class="stat-icon" style="background: #FDEDEC; color: #E74C3C;">🚨</div>
                    <div class="stat-info">
                        <h4 style="color: #E74C3C;">Needs Processing</h4>
                        <h2 style="color: #E74C3C;"><?php echo $pendingCount; ?></h2>
                    </div>
                </div>
            </div>

            <div class="dashboard-row">
                <div class="data-panel">
                    <div class="panel-header">
                        <h3>🔥 Top Selling Products</h3>
                        <a href="admin-products.php" class="btn-view-all">View Menu</a>
                    </div>
                    <div class="item-list">
                        <?php 
                        if ($bestSellersQ && $bestSellersQ->num_rows > 0) {
                            while($item = $bestSellersQ->fetch_assoc()) {
                                $imgSrc = !empty($item['image']) ? "uploads/".$item['image'] : "assets/default-product.png";
                                echo '
                                <div class="list-item">
                                    <img src="'.$imgSrc.'" class="item-img" alt="Product">
                                    <div class="item-details">
                                        <h4>'.$item['name'].'</h4>
                                        <p>Best seller</p>
                                    </div>
                                    <div class="item-value">Sold: '.$item['total_sold'].'</div>
                                </div>';
                            }
                        } else {
                            echo "<p style='color:#888; text-align:center; padding: 20px;'>Not enough data yet.</p>";
                        }
                        ?>
                    </div>
                </div>

                <div class="data-panel">
                    <div class="panel-header">
                        <h3>⚡ Action Required (New Orders)</h3>
                        <a href="admin-orders.php" class="btn-view-all">Go to Orders</a>
                    </div>
                    <div class="item-list">
                        <?php 
                        if ($recentOrdersQ && $recentOrdersQ->num_rows > 0) {
                            while($order = $recentOrdersQ->fetch_assoc()) {
                                $tagClass = ($order['status'] == 'Pending') ? 'tag-pending' : 'tag-processing';
                                $timeStr = date('H:i - d/m/Y', strtotime($order['order_date']));
                                echo '
                                <div class="list-item">
                                    <div class="stat-icon" style="width: 50px; height: 50px; background: #F4F7F6; font-size: 20px;">🛒</div>
                                    <div class="item-details">
                                        <h4>#ORD-'.$order['id'].' • '.$order['full_name'].'</h4>
                                        <p>'.$timeStr.'</p>
                                    </div>
                                    <div style="text-align: right;">
                                        <div style="font-weight: 700; color: #444; margin-bottom: 5px;">'.number_format($order['total_amount'], 0, ',', '.').'đ</div>
                                        <span class="status-tag '.$tagClass.'">'.$order['status'].'</span>
                                    </div>
                                </div>';
                            }
                        } else {
                            echo "<p style='color:#888; text-align:center; padding: 20px;'>Hooray! All orders are cleared.</p>";
                        }
                        ?>
                    </div>
                </div>
            </div>

        </div>
    </main>

    <script>
        document.getElementById('btnLogout').addEventListener('click', () => {
            Swal.fire({
                title: 'Logging Out?', icon: 'warning',
                showCancelButton: true, confirmButtonColor: '#E74C3C', confirmButtonText: 'Yes, log out!'
            }).then((result) => {
                if (result.isConfirmed) {
                    localStorage.removeItem('isAdminLoggedIn');
                    fetch('logout_api.php', { method: 'POST' }).then(() => { window.location.href = 'admin-login.php'; });
                }
            });
        });
    </script>
</body>
</html>