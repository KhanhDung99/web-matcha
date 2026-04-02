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
    <title>Modtra Admin | Categories</title>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        /* Standard Admin CSS */
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Be Vietnam Pro', sans-serif; }
        body { display: flex; background-color: #F4F7F6; color: #333; height: 100vh; overflow: hidden; 
               animation: bodyFadeIn 0.6s ease-out; }
        .sidebar { width: 260px; background-color: #FFFFFF; box-shadow: 2px 0 20px rgba(0,0,0,0.05); display: flex; flex-direction: column; 
                   animation: sidebarSlideIn 0.5s ease-out; }
        .sidebar-header { padding: 30px; text-align: center; border-bottom: 1px solid #EEE; }
        .sidebar-header h2 { color: #4B6B4A; font-weight: 700; font-size: 24px; letter-spacing: 1px; }
        .nav-links { list-style: none; padding: 20px 0; flex: 1; }
        .nav-links li { padding: 0 20px; margin-bottom: 10px; }
        .nav-links a { display: flex; align-items: center; padding: 15px 20px; color: #666; text-decoration: none; border-radius: 12px; font-weight: 600; transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); }
        .nav-links a svg { width: 20px; height: 20px; margin-right: 15px; transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1); }
        .nav-links a:hover, .nav-links a.active { background-color: #F0F5EF; color: #4B6B4A; transform: translateX(3px); }
        .nav-links a:hover svg, .nav-links a.active svg { transform: scale(1.05); }
        .sidebar-footer { padding: 20px; border-top: 1px solid #EEE; }
        .logout-btn { display: flex; align-items: center; justify-content: center; width: 100%; padding: 10px 15px; background: #FFF0F0; color: #E74C3C; border: none; border-radius: 10px; font-weight: 600; font-size: 14px; cursor: pointer; transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); gap: 8px; }
        .logout-btn:hover { background: #FFE0E0; transform: translateY(-2px); box-shadow: 0 4px 12px rgba(231, 76, 60, 0.3); }
        .logout-btn:hover svg { transform: rotate(180deg); }
        .logout-btn svg { width: 18px; height: 18px; flex-shrink: 0; transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1); }
        .main-content { flex: 1; display: flex; flex-direction: column; overflow-y: auto; 
                        animation: mainContentFadeIn 0.6s ease-out 0.2s both; }
        .top-navbar { background: #FFF; padding: 20px 40px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 10px rgba(0,0,0,0.02); 
                      animation: navbarSlideDown 0.5s ease-out 0.3s both; }
        .admin-profile { display: flex; align-items: center; gap: 15px; font-weight: 600; color: #4B6B4A; }
        .content-wrapper { padding: 40px; animation: fadeIn 0.6s ease-out 0.4s both; }
        .data-card { background: #FFF; border-radius: 20px; padding: 30px; box-shadow: 0 5px 20px rgba(0,0,0,0.03); }
        .card-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .btn-primary { background: #4B6B4A; color: #FFF; border: none; padding: 10px 20px; border-radius: 10px; font-weight: 600; cursor: pointer; transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); position: relative; overflow: hidden; }
        .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 4px 12px rgba(75, 107, 74, 0.3); }
        .btn-primary:active { transform: translateY(0); }
        .btn-primary.ripple:active::before {
            width: 300px;
            height: 300px;
        }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 15px; text-align: left; border-bottom: 1px solid #EEE; }
        th { color: #888; font-size: 13px; text-transform: uppercase; letter-spacing: 1px; }
        td { font-size: 15px; color: #444; font-weight: 500; }
        .action-btn { background: none; border: none; color: #3498DB; cursor: pointer; font-weight: 600; margin-right: 10px; padding: 6px 12px; border-radius: 6px; transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); position: relative; overflow: hidden; }
        .action-btn:hover { background: #EBF5FB; transform: translateY(-2px); }
        .action-btn:active { transform: translateY(0); }
        .action-btn.ripple:active::before {
            width: 300px;
            height: 300px;
        }
        .action-btn.delete { color: #E74C3C; }
        .action-btn.delete:hover { background: #FDEDEC; }
        tr { transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); }
        tr:hover { background-color: #f9f9f9; transform: scale(1.01); box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
        @keyframes bodyFadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes sidebarSlideIn {
            from { opacity: 0; transform: translateX(-30px); }
            to { opacity: 1; transform: translateX(0); }
        }
        @keyframes mainContentFadeIn {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes navbarSlideDown {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .ripple {
            position: relative;
            overflow: hidden;
        }
        .ripple::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.5);
            transform: translate(-50%, -50%);
            transition: width 0.6s, height 0.6s;
        }
        .ripple:active::before {
            width: 300px;
            height: 300px;
        }
        .spinner {
            border: 3px solid #f3f3f3;
            border-top: 3px solid #4B6B4A;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            animation: spin 1s linear infinite;
            display: inline-block;
            margin-right: 8px;
        }
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        .modal-overlay {
            position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000; display: flex; align-items: center; justify-content: center; backdrop-filter: blur(5px);
            opacity: 0; visibility: hidden; transition: opacity 0.3s ease, visibility 0.3s ease;
        }
        .modal-overlay.show {
            opacity: 1; visibility: visible;
        }
        .modal-content {
            background: white; width: 100%; max-width: 400px; padding: 30px; border-radius: 20px; position: relative; transform: scale(0.9); transition: transform 0.3s ease;
        }
        .modal-overlay.show .modal-content {
            transform: scale(1);
        }
    </style>
</head>
<body>

    <aside class="sidebar">
        <div class="sidebar-header"><h2>MODTRA ADMIN</h2></div>
        <ul class="nav-links">
            <?php if($_SESSION['user_role'] == 1): ?>
            <li><a href="admin-dashboard.php" class="<?php echo ($currentPage == 'admin-dashboard.php') ? 'active' : ''; ?>">
                <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg> Dashboard
            </a></li>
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
                    <h2>Category Management</h2>
                    <button class="btn-primary ripple" id="btnAddNewCategory">+ Add New Category</button>
                </div>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th><th>Category Name</th><th>Total Products</th><th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Cấu trúc đếm số lượng sản phẩm trong mỗi danh mục
                        $query = "SELECT c.id, c.name, COUNT(p.id) as product_count 
                                  FROM categories c 
                                  LEFT JOIN products p ON c.id = p.category_id 
                                  GROUP BY c.id ORDER BY c.id DESC";
                        $categories = $conn->query($query);
                        
                        if ($categories && $categories->num_rows > 0) {
                            while($cat = $categories->fetch_assoc()) {
                                $cat_json = htmlspecialchars(json_encode($cat), ENT_QUOTES, 'UTF-8');
                                
                                echo "<tr>";
                                echo "<td><strong>#{$cat['id']}</strong></td>";
                                echo "<td><span style='font-size: 16px; font-weight: 600;'>{$cat['name']}</span></td>";
                                echo "<td><span style='background: #F0F5EF; color: #4B6B4A; padding: 5px 12px; border-radius: 20px; font-weight: bold; border: 1px solid #4B6B4A;'>{$cat['product_count']} Items</span></td>";
                                echo "<td>
                                        <button class='action-btn ripple' onclick='openCategoryModal($cat_json)'>Edit</button>
                                        <button class='action-btn delete ripple' onclick='deleteCategory({$cat['id']}, {$cat['product_count']})'>Delete</button>
                                      </td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='4' style='text-align: center;'>No categories found.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div id="categoryModal" class="modal-overlay">
            <div class="modal-content">
                <span onclick="closeCategoryModal()" style="position: absolute; top: 15px; right: 20px; font-size: 24px; cursor: pointer; color: #888;">&times;</span>
                <h2 id="modalTitle" style="margin-bottom: 20px; color: #2D3B2D;">Add New Category</h2>
                
                <form id="categoryForm">
                    <input type="hidden" id="catId">
                    <div style="margin-bottom: 25px;">
                        <label style="display: block; font-size: 14px; font-weight: 600; margin-bottom: 8px;">Category Name</label>
                        <input type="text" id="catName" required placeholder="e.g., Matcha, Coffee, Cakes" style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px; outline: none; font-size: 15px;">
                    </div>
                    <button type="submit" style="width: 100%; background: #4B6B4A; color: white; border: none; padding: 14px; border-radius: 10px; font-weight: bold; font-size: 16px; cursor: pointer;">Save Category</button>
                </form>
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

        // Category Logic
        const categoryModal = document.getElementById('categoryModal');
        const categoryForm = document.getElementById('categoryForm');

        document.getElementById('btnAddNewCategory').addEventListener('click', () => openCategoryModal(null));

        window.openCategoryModal = function(category = null) {
            if (category) {
                document.getElementById('modalTitle').innerText = 'Edit Category';
                document.getElementById('catId').value = category.id;
                document.getElementById('catName').value = category.name;
            } else {
                document.getElementById('modalTitle').innerText = 'Add New Category';
                categoryForm.reset();
                document.getElementById('catId').value = '';
            }
            categoryModal.classList.add('show');
            setTimeout(() => document.getElementById('catName').focus(), 100);
        };

        window.closeCategoryModal = function() { categoryModal.classList.remove('show'); };

        categoryForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const catId = document.getElementById('catId').value;
            const endpoint = catId ? 'api_edit_category.php' : 'api_add_category.php';
            
            const categoryData = {
                id: catId,
                name: document.getElementById('catName').value
            };

            const submitBtn = categoryForm.querySelector('button[type="submit"]');
            submitBtn.textContent = 'Saving...';
            submitBtn.disabled = true;

            fetch(endpoint, { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify(categoryData) })
            .then(res => res.json())
            .then(data => {
                if (data.status === 'success') {
                    Swal.fire({ icon: 'success', title: 'Success!', text: data.message, timer: 1500, showConfirmButton: false }).then(() => window.location.reload());
                } else { 
                    Swal.fire('Error', data.message, 'error'); 
                    submitBtn.textContent = 'Save Category';
                    submitBtn.disabled = false;
                }
            })
            .catch(() => {
                Swal.fire('Error', 'Something went wrong!', 'error');
                submitBtn.textContent = 'Save Category';
                submitBtn.disabled = false;
            });
        });

        window.deleteCategory = function(id, productCount) {
            if (productCount > 0) {
                Swal.fire('Cannot Delete!', `This category contains ${productCount} products. You must delete or move those products first.`, 'warning');
                return;
            }

            Swal.fire({
                title: 'Are you sure?', text: "This category will be permanently deleted!", icon: 'warning',
                showCancelButton: true, confirmButtonColor: '#E74C3C', confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    fetch('api_delete_category.php', { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify({ id: id }) })
                    .then(res => res.json())
                    .then(data => {
                        if (data.status === 'success') {
                            Swal.fire({ icon: 'success', title: 'Deleted!', text: 'Category removed.', timer: 1500, showConfirmButton: false }).then(() => window.location.reload());
                        } else { Swal.fire('Error', data.message, 'error'); }
                    });
                }
            });
        };
    </script>
</body>
</html>