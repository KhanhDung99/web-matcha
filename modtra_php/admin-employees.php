<?php
session_start();
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] != 1) {
    if (isset($_SESSION['user_role']) && $_SESSION['user_role'] == 2) {
        header("Location: admin-orders.php"); // Nhân viên lẻn vào sẽ bị đá sang trang Orders
    } else {
        header("Location: admin-login.php");
    }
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
    <title>Modtra Admin | Employees</title>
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
        .btn-primary { background: #4B6B4A; color: #FFF; border: none; padding: 10px 20px; border-radius: 10px; font-weight: 600; cursor: pointer; transition: all 0.3s ease; }
        .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 4px 12px rgba(75, 107, 74, 0.3); }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 15px; text-align: left; border-bottom: 1px solid #EEE; transition: all 0.3s ease; }
        th { color: #888; font-size: 13px; text-transform: uppercase; letter-spacing: 1px; }
        td { font-size: 15px; color: #444; font-weight: 500; }
        tbody tr { transition: all 0.3s ease; opacity: 0; transform: translateY(12px); }
        tbody tr.row-visible { opacity: 1; transform: translateY(0); }
        tbody tr:hover { background-color: #F8F9FA; transform: scale(1.01); box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
        .action-btn { background: none; border: none; color: #3498DB; cursor: pointer; font-weight: 600; margin-right: 10px; padding: 6px 12px; border-radius: 6px; transition: all 0.3s ease; position: relative; overflow: hidden; will-change: transform, box-shadow; }
        .action-btn:hover { background: #EBF5FB; transform: translateY(-2px); box-shadow: 0 4px 12px rgba(52, 152, 219, 0.3); }
        .action-btn::before { content: ''; position: absolute; top: 50%; left: 50%; width: 0; height: 0; background: rgba(255,255,255,0.5); border-radius: 50%; transform: translate(-50%, -50%); transition: width 0.6s, height 0.6s; }
        .action-btn:active::before { width: 300px; height: 300px; }
        .action-btn.delete { color: #E74C3C; }
        .action-btn.delete:hover { background: #FDEDEC; box-shadow: 0 4px 12px rgba(231, 76, 60, 0.3); }
        .action-btn.lock { color: #F39C12; }
        .action-btn.lock:hover { background: #FEF5E7; box-shadow: 0 4px 12px rgba(243, 156, 18, 0.3); }
        
        .status-badge { padding: 5px 12px; border-radius: 20px; font-size: 12px; font-weight: 700; transition: all 0.3s ease; }
        .status-active { background: #D3E7CE; color: #3B5F39; border: 1px solid #3B5F39; }
        .status-locked { background: #FDEDEC; color: #E74C3C; border: 1px solid #E74C3C; }

        /* Keyframe Animations */
        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
        @keyframes fadeInUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes slideInLeft { from { transform: translateX(-100%); } to { transform: translateX(0); } }
        @keyframes slideDown { from { transform: translateY(-100%); } to { transform: translateY(0); } }

        .modal-overlay { display: none; opacity: 0; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000; align-items: center; justify-content: center; backdrop-filter: blur(5px); transition: opacity 0.25s ease; }
        .modal-overlay.show { display: flex; opacity: 1; }
        .modal-box { background: white; width: 100%; max-width: 450px; padding: 30px; border-radius: 20px; position: relative; box-shadow: 0 15px 30px rgba(0,0,0,0.12); transform: translateY(20px); opacity: 0; transition: transform 0.3s ease, opacity 0.3s ease; }
        .modal-overlay.show .modal-box { transform: translateY(0); opacity: 1; }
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
            <h3 style="color: #888; font-weight: 500;">Welcome back, System Administrator</h3>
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
                    <h2>Employee Management</h2>
                    <button class="btn-primary" id="btnAddNewEmployee">+ Add New Employee</button>
                </div>
                <table>
                    <thead>
                        <tr>
                            <th>Name</th><th>Email</th><th>Failed Logins</th><th>Status</th><th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $query = "SELECT id, full_name, email, failed_attempts, locked_until FROM users WHERE role = 2 ORDER BY id DESC";
                        $employees = $conn->query($query);
                        
                        if ($employees && $employees->num_rows > 0) {
                            while($emp = $employees->fetch_assoc()) {
                                $emp_json = htmlspecialchars(json_encode($emp), ENT_QUOTES, 'UTF-8');
                                $isMe = ($emp['id'] == $_SESSION['user_id']); // Kiểm tra xem có phải tài khoản đang đăng nhập không
                                
                                // Kiểm tra trạng thái khóa
                                $isLocked = ($emp['locked_until'] !== null && strtotime($emp['locked_until']) > time());
                                $statusText = $isLocked ? 'Locked' : 'Active';
                                $statusClass = $isLocked ? 'status-locked' : 'status-active';
                                $lockBtnText = $isLocked ? 'Unlock' : 'Lock Account';

                                echo "<tr>";
                                echo "<td><strong>{$emp['full_name']}</strong> " . ($isMe ? "<span style='color:#3498DB; font-size:12px;'>(You)</span>" : "") . "</td>";
                                echo "<td>{$emp['email']}</td>";
                                echo "<td><strong style='color:#E74C3C;'>{$emp['failed_attempts']}</strong>/5</td>";
                                echo "<td><span class='status-badge {$statusClass}'>{$statusText}</span></td>";
                                echo "<td>
                                        <button class='action-btn' onclick='openEmployeeModal($emp_json)'>Edit</button>";
                                
                                // Không cho phép tự Khóa hoặc Tự Xóa chính mình
                                if (!$isMe) {
                                    echo "<button class='action-btn lock' onclick='toggleLock({$emp['id']}, " . ($isLocked ? 'true' : 'false') . ")'>{$lockBtnText}</button>";
                                    echo "<button class='action-btn delete' onclick='deleteEmployee({$emp['id']})'>Delete</button>";
                                }
                                echo "</td></tr>";
                            }
                        } else {
                            echo "<tr><td colspan='5' style='text-align: center;'>No employees found.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div id="employeeModal" class="modal-overlay" aria-hidden="true">
            <div class="modal-box">
                <span onclick="closeEmployeeModal()" style="position: absolute; top: 15px; right: 20px; font-size: 24px; cursor: pointer; color: #888;">&times;</span>
                <h2 id="modalTitle" style="margin-bottom: 20px; color: #2D3B2D;">Add New Employee</h2>
                
               <form id="employeeForm">
                    <input type="hidden" id="empId" name="empId">
                    
                    <div style="margin-bottom: 15px;">
                        <label for="empName" style="display: block; font-size: 14px; font-weight: 600; margin-bottom: 8px;">Full Name</label>
                        <input type="text" id="empName" name="name" required placeholder="John Doe" autocomplete="name" style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px; outline: none; font-size: 15px;">
                    </div>
                    
                    <div style="margin-bottom: 15px;">
                        <label for="empEmail" style="display: block; font-size: 14px; font-weight: 600; margin-bottom: 8px;">Email Address</label>
                        <input type="email" id="empEmail" name="email" required placeholder="admin@modtra.com" autocomplete="email" style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px; outline: none; font-size: 15px;">
                    </div>
                    
                    <div style="margin-bottom: 25px;">
                        <label for="empPassword" style="display: block; font-size: 14px; font-weight: 600; margin-bottom: 8px;">Password</label>
                        <input type="password" id="empPassword" name="password" placeholder="Enter secure password" autocomplete="new-password" style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px; outline: none; font-size: 15px;">
                        <small id="passwordHelp" style="color: #888; display: none; margin-top: 5px;">Leave blank if you don't want to change the password.</small>
                    </div>
                    
                    <button type="submit" style="width: 100%; background: #4B6B4A; color: white; border: none; padding: 14px; border-radius: 10px; font-weight: bold; font-size: 16px; cursor: pointer;">Save Employee</button>
                </form>
            </div>
        </div>
    </main>

    <script>
        function addRippleEffect(event) {
            const btn = event.currentTarget;
            const ripple = document.createElement('span');
            const size = Math.max(btn.offsetWidth, btn.offsetHeight);
            const rect = btn.getBoundingClientRect();

            ripple.style.width = ripple.style.height = `${size}px`;
            ripple.style.position = 'absolute';
            ripple.style.background = 'rgba(255,255,255,0.4)';
            ripple.style.borderRadius = '50%';
            ripple.style.left = `${event.clientX - rect.left - size / 2}px`;
            ripple.style.top = `${event.clientY - rect.top - size / 2}px`;
            ripple.style.transform = 'scale(0)';
            ripple.style.opacity = '1';
            ripple.style.transition = 'transform 0.5s ease, opacity 0.5s ease';
            ripple.style.pointerEvents = 'none';
            ripple.classList.add('button-ripple');

            btn.style.position = 'relative';
            btn.appendChild(ripple);
            requestAnimationFrame(() => {
                ripple.style.transform = 'scale(2.5)';
                ripple.style.opacity = '0';
            });
            setTimeout(() => ripple.remove(), 500);
        }

        document.querySelectorAll('.btn-primary, .action-btn, .logout-btn').forEach((el) => {
            el.addEventListener('click', addRippleEffect);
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

        // Employee Logic
        const employeeModal = document.getElementById('employeeModal');
        const employeeForm = document.getElementById('employeeForm');

        function animateEmployeeRows() {
            document.querySelectorAll('tbody tr').forEach((row, idx) => {
                setTimeout(() => row.classList.add('row-visible'), 120 + idx * 40);
            });
        }

        document.addEventListener('DOMContentLoaded', animateEmployeeRows);

        document.getElementById('btnAddNewEmployee').addEventListener('click', () => openEmployeeModal(null));

        window.openEmployeeModal = function(employee = null) {
            if (employee) {
                document.getElementById('modalTitle').innerText = 'Edit Employee';
                document.getElementById('empId').value = employee.id;
                document.getElementById('empName').value = employee.full_name;
                document.getElementById('empEmail').value = employee.email;
                document.getElementById('empPassword').required = false; // Không bắt buộc nhập pass khi Edit
                document.getElementById('passwordHelp').style.display = 'block';
            } else {
                document.getElementById('modalTitle').innerText = 'Add New Employee';
                employeeForm.reset();
                document.getElementById('empId').value = '';
                document.getElementById('empPassword').required = true; // Bắt buộc nhập pass khi tạo mới
                document.getElementById('passwordHelp').style.display = 'none';
            }
            employeeModal.classList.add('show');
            employeeModal.style.display = 'flex';
            employeeModal.setAttribute('aria-hidden', 'false');
        };

        window.closeEmployeeModal = function() {
            employeeModal.classList.remove('show');
            employeeModal.style.display = 'none';
            employeeModal.setAttribute('aria-hidden', 'true');
        };

        employeeForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const empId = document.getElementById('empId').value;
            const endpoint = empId ? 'api_edit_employee.php' : 'api_add_employee.php';
            
            const password = document.getElementById('empPassword').value;
            // Strict Frontend Password Validation
            if (password) {
                const passwordRegex = /^[A-Z](?=.*\d)(?=.*[@#!$%*]).{7,}$/;
                if (!passwordRegex.test(password)) {
                    Swal.fire('Weak Password', 'Password must be at least 8 characters long, start with a Capital letter, and include at least one number and one special character (@#!$%*).', 'warning');
                    return;
                }
            }

            const empData = {
                id: empId,
                name: document.getElementById('empName').value,
                email: document.getElementById('empEmail').value,
                password: password
            };

            fetch(endpoint, { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify(empData) })
            .then(res => res.json())
            .then(data => {
                if (data.status === 'success') {
                    Swal.fire({ icon: 'success', title: 'Success!', text: data.message, timer: 1500, showConfirmButton: false }).then(() => window.location.reload());
                } else { Swal.fire('Error', data.message, 'error'); }
            });
        });

        window.toggleLock = function(id, isLocked) {
            const actionText = isLocked ? 'Unlock' : 'Lock';
            Swal.fire({
                title: `Are you sure?`, text: `Do you want to ${actionText} this account?`, icon: 'warning',
                showCancelButton: true, confirmButtonColor: '#F39C12', confirmButtonText: `Yes, ${actionText} it!`
            }).then((result) => {
                if (result.isConfirmed) {
                    fetch('api_toggle_employee_lock.php', { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify({ id: id, locked: isLocked }) })
                    .then(res => res.json())
                    .then(data => {
                        if (data.status === 'success') {
                            Swal.fire({ icon: 'success', title: 'Updated!', timer: 1500, showConfirmButton: false }).then(() => window.location.reload());
                        } else { Swal.fire('Error', data.message, 'error'); }
                    });
                }
            });
        };

        window.deleteEmployee = function(id) {
            Swal.fire({
                title: 'Are you sure?', text: "This employee will be permanently deleted!", icon: 'warning',
                showCancelButton: true, confirmButtonColor: '#E74C3C', confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    fetch('api_delete_employee.php', { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify({ id: id }) })
                    .then(res => res.json())
                    .then(data => {
                        if (data.status === 'success') {
                            Swal.fire({ icon: 'success', title: 'Deleted!', timer: 1500, showConfirmButton: false }).then(() => window.location.reload());
                        } else { Swal.fire('Error', data.message, 'error'); }
                    });
                }
            });
        };
    </script>
</body>
</html>