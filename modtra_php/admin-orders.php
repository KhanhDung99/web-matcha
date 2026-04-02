<?php
session_start();
// Chặn người lạ, chỉ cho phép Admin (1) và Staff (2)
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
    <title>Modtra Admin | Orders</title>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Be Vietnam Pro', sans-serif; }
        body { display: flex; background-color: #F4F7F6; color: #333; height: 100vh; overflow: hidden; opacity: 0; transform: translateY(10px); transition: opacity 0.45s cubic-bezier(0.25,0.8,0.25,1), transform 0.45s cubic-bezier(0.25,0.8,0.25,1); }
        body.page-ready { opacity: 1; transform: translateY(0); }
        .sidebar { width: 260px; background-color: #FFFFFF; box-shadow: 2px 0 20px rgba(0,0,0,0.05); display: flex; flex-direction: column; transform: translateX(-25px); opacity: 0; transition: transform 0.45s cubic-bezier(0.25,0.8,0.25,1) 0.1s, opacity 0.45s cubic-bezier(0.25,0.8,0.25,1) 0.1s; }
        .sidebar.page-ready { transform: translateX(0); opacity: 1; }
        .sidebar-header { padding: 30px; text-align: center; border-bottom: 1px solid #EEE; }
        .sidebar-header h2 { color: #4B6B4A; font-weight: 700; font-size: 24px; letter-spacing: 1px; }
        .nav-links { list-style: none; padding: 20px 0; flex: 1; }
        .nav-links li { padding: 0 20px; margin-bottom: 10px; }
        .nav-links a { display: flex; align-items: center; padding: 15px 20px; color: #666; text-decoration: none; border-radius: 12px; font-weight: 600; transition: all 0.3s cubic-bezier(0.25,0.8,0.25,1), transform 0.3s cubic-bezier(0.25,0.8,0.25,1); }
        .nav-links a svg { width: 20px; height: 20px; margin-right: 15px; transition: transform 0.3s cubic-bezier(0.25,0.8,0.25,1); }
        .nav-links a:hover { background-color: #F0F5EF; color: #4B6B4A; transform: translateX(3px); }
        .nav-links a:hover svg { transform: scale(1.05); }
        .nav-links a.active { background-color: #E8F1E8; color: #3B5735; }
        .sidebar-footer { padding: 20px; border-top: 1px solid #EEE; }
        
        .logout-btn { display: flex; align-items: center; justify-content: center; width: 100%; padding: 10px 15px; background: #FFF0F0; color: #E74C3C; border: none; border-radius: 10px; font-weight: 600; font-size: 14px; cursor: pointer; transition: all 0.3s cubic-bezier(0.25,0.8,0.25,1); gap: 8px; position: relative; overflow: hidden; }
        .logout-btn:hover { background: #FFE0E0; transform: translateY(-2px); box-shadow: 0 4px 15px rgba(231, 76, 60, 0.3); }
        .logout-btn svg { width: 18px; height: 18px; flex-shrink: 0; transition: transform 0.3s cubic-bezier(0.25,0.8,0.25,1); }
        .logout-btn:hover svg { transform: rotate(180deg); }
        
        .main-content { flex: 1; display: flex; flex-direction: column; overflow-y: auto; transform: translateY(10px); opacity: 0; transition: transform 0.45s cubic-bezier(0.25,0.8,0.25,1) 0.2s, opacity 0.45s cubic-bezier(0.25,0.8,0.25,1) 0.2s; }
        .main-content.page-ready { transform: translateY(0); opacity: 1; }
        .top-navbar { background: #FFF; padding: 20px 40px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 10px rgba(0,0,0,0.02); transform: translateY(-10px); opacity: 0; transition: transform 0.45s cubic-bezier(0.25,0.8,0.25,1) 0.3s, opacity 0.45s cubic-bezier(0.25,0.8,0.25,1) 0.3s; }
        .top-navbar.page-ready { transform: translateY(0); opacity: 1; }
        .admin-profile { display: flex; align-items: center; gap: 15px; font-weight: 600; color: #4B6B4A; }
        .content-wrapper { padding: 40px; }
        .data-card { background: #FFF; border-radius: 20px; padding: 30px; box-shadow: 0 5px 20px rgba(0,0,0,0.03); transform: translateY(10px); opacity: 0; transition: transform 0.4s cubic-bezier(0.25,0.8,0.25,1) 0.4s, opacity 0.4s cubic-bezier(0.25,0.8,0.25,1) 0.4s; }
        .data-card.visible { transform: translateY(0); opacity: 1; }
        .card-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 15px; text-align: left; border-bottom: 1px solid #EEE; }
        th { color: #888; font-size: 13px; text-transform: uppercase; letter-spacing: 1px; }
        td { font-size: 15px; color: #444; font-weight: 500; }
        .status-badge { padding: 5px 12px; border-radius: 20px; font-size: 12px; font-weight: 700; transition: transform 0.2s ease; border: 1px solid transparent; }
        .action-btn { background: #4B6B4A; color: white; padding: 6px 12px; border-radius: 8px; border: none; cursor: pointer; font-weight: 600; margin-right: 10px; transition: all 0.3s cubic-bezier(0.25,0.8,0.25,1); position: relative; overflow: hidden; }
        .action-btn:hover { transform: translateY(-2px); background: #3B5735; }
        tr { transition: transform 0.3s cubic-bezier(0.25,0.8,0.25,1), background 0.3s cubic-bezier(0.25,0.8,0.25,1), box-shadow 0.3s cubic-bezier(0.25,0.8,0.25,1); }
        tr:hover { background: #FBFDF9; transform: scale(1.01); box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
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
                    <h2>Full Order History</h2>
                </div>
                <table>
                    <thead>
                        <tr>
                            <th>Order ID</th><th>Customer</th><th>Date</th><th>Total</th><th>Status</th><th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $allOrders = $conn->query("SELECT o.*, u.full_name FROM orders o JOIN users u ON o.user_id = u.id ORDER BY o.order_date DESC");
                        if ($allOrders && $allOrders->num_rows > 0) {
                            while($order = $allOrders->fetch_assoc()) {
                                $statusColor = '#888';
                                if($order['status'] == 'Pending') $statusColor = '#F39C12';
                                if($order['status'] == 'Processing') $statusColor = '#3498DB';
                                if($order['status'] == 'Completed') $statusColor = '#27AE60';
                                if($order['status'] == 'Cancelled') $statusColor = '#E74C3C';

                                echo "<tr>";
                                echo "<td><strong>#ORD-{$order['id']}</strong></td>";
                                echo "<td>{$order['full_name']}</td>";
                                echo "<td>" . date('d/m/Y H:i', strtotime($order['order_date'])) . "</td>";
                                echo "<td style='font-weight: bold; color: #4B6B4A;'>" . number_format($order['total_amount'], 0, ',', '.') . "đ</td>";
                                echo "<td><span class='status-badge' style='background: {$statusColor}20; color: {$statusColor}; border: 1px solid {$statusColor};'>{$order['status']}</span></td>";
                                echo "<td><button class='action-btn' onclick='viewOrder({$order['id']})'>View</button></td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='6' style='text-align: center;'>No orders found.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div id="orderModal" class="modal-overlay" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000; align-items: center; justify-content: center; backdrop-filter: blur(5px);">
            <div style="background: white; width: 100%; max-width: 600px; padding: 30px; border-radius: 20px; position: relative; max-height: 90vh; overflow-y: auto;">
                <span onclick="closeOrderModal()" style="position: absolute; top: 15px; right: 20px; font-size: 24px; cursor: pointer; color: #888;">&times;</span>
                <h2 style="margin-bottom: 20px; color: #2D3B2D;">Order Details <span id="modalOrderId" style="color: #4B6B4A;"></span></h2>
                
                <div style="margin-bottom: 20px; background: #F0F5EF; padding: 15px; border-radius: 10px; font-size: 14px;">
                    <p style="margin-bottom: 5px;"><strong>Customer:</strong> <span id="modalCustomerName"></span></p>
                    <p style="margin-bottom: 5px;"><strong>Date:</strong> <span id="modalOrderDate"></span></p>
                    <p style="margin-bottom: 5px;"><strong>Address:</strong> <span id="modalOrderAddress"></span></p>
                </div>

                <h3 style="font-size: 16px; margin-bottom: 10px; color: #555;">Items Ordered:</h3>
                <div id="modalOrderItems" style="margin-bottom: 20px; border: 1px solid #ddd; border-radius: 10px; padding: 15px; background: #FFF;"></div>

                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; padding-top: 15px; border-top: 2px dashed #ddd;">
                    <h3 style="font-size: 18px; color: #333;">Total Amount:</h3>
                    <h3 id="modalOrderTotal" style="color: #E74C3C; font-size: 22px;"></h3>
                </div>

                <form id="orderStatusForm">
                    <input type="hidden" id="updateOrderId">
                    <div style="margin-bottom: 15px;">
                        <label style="display: block; font-size: 14px; font-weight: 600; margin-bottom: 5px;">Update Status</label>
                        <select id="updateOrderStatus" style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px; outline: none; font-weight: bold;">
                            <option value="Pending">Pending</option>
                            <option value="Processing">Processing</option>
                            <option value="Completed">Completed</option>
                            <option value="Cancelled">Cancelled</option>
                        </select>
                    </div>
                    <button type="submit" style="width: 100%; background: #4B6B4A; color: white; border: none; padding: 14px; border-radius: 10px; font-weight: bold; cursor: pointer; font-size: 16px;">Update Order Status</button>
                </form>
            </div>
        </div>
    </main>

    <script>
        window.addEventListener('load', () => {
            document.body.classList.add('page-ready');
            document.querySelector('.sidebar').classList.add('page-ready');
            document.querySelector('.main-content').classList.add('page-ready');
            document.querySelector('.top-navbar').classList.add('page-ready');
            const card = document.querySelector('.data-card');
            if(card) setTimeout(() => card.classList.add('visible'), 400);
            const rows = document.querySelectorAll('tbody tr');
            rows.forEach((row, idx) => { 
                row.style.opacity = 0; 
                row.style.transform = 'translateY(15px)'; 
                setTimeout(() => { 
                    row.style.opacity = 1; 
                    row.style.transform = 'translateY(0)'; 
                }, 500 + idx * 50); 
            });
        });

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

        // Order Logic
        const orderModal = document.getElementById('orderModal');

        window.viewOrder = function(orderId) {
            fetch(`api_get_order.php?id=${orderId}`)
            .then(res => res.json())
            .then(data => {
                if(data.status === 'success') {
                    document.getElementById('modalOrderId').innerText = `#ORD-${data.order.id}`;
                    document.getElementById('modalCustomerName').innerText = data.order.full_name;
                    document.getElementById('modalOrderDate').innerText = data.order.order_date;
                    document.getElementById('modalOrderAddress').innerText = data.order.shipping_address || 'N/A';
                    document.getElementById('modalOrderTotal').innerText = Number(data.order.total_amount).toLocaleString('vi-VN') + 'đ';
                    
                    document.getElementById('updateOrderId').value = data.order.id;
                    document.getElementById('updateOrderStatus').value = data.order.status;

                    let itemsHtml = '';
                    data.items.forEach(item => {
                        itemsHtml += `
                        <div style="display: flex; justify-content: space-between; padding: 8px 0; border-bottom: 1px dashed #eee;">
                            <span><strong style="color:#4B6B4A">${item.quantity}x</strong> ${item.product_name}</span>
                            <span style="font-weight: bold;">${Number(item.price).toLocaleString('vi-VN')}đ</span>
                        </div>`;
                    });
                    document.getElementById('modalOrderItems').innerHTML = itemsHtml;
                    orderModal.style.display = 'flex';
                } else { Swal.fire('Error', data.message, 'error'); }
            })
            .catch(err => {
                Swal.fire('Error', 'Could not fetch order details.', 'error');
                console.error(err);
            });
        }

        window.closeOrderModal = function() { orderModal.style.display = 'none'; }

        document.getElementById('orderStatusForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const orderId = document.getElementById('updateOrderId').value;
            const newStatus = document.getElementById('updateOrderStatus').value;

            fetch('api_update_order.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify({ id: orderId, status: newStatus })
            })
            .then(res => res.json())
            .then(data => {
                if(data.status === 'success') {
                    Swal.fire({icon: 'success', title: 'Updated!', text: 'Order status changed.', timer: 1500, showConfirmButton: false})
                    .then(() => window.location.reload());
                } else { Swal.fire('Error', data.message, 'error'); }
            });
        });
    </script>
</body>
</html>