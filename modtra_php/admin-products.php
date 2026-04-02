<?php
session_start();
include 'connect.php';

// Chỉ cho phép Super Admin (Role 1) quản lý Sản phẩm
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] != 1) { 
    header("Location: admin-login.php"); 
    exit(); 
}

$currentPage = basename($_SERVER['PHP_SELF']);

// Lấy danh sách danh mục để đổ vào thẻ <select>
$categories = $conn->query("SELECT * FROM categories ORDER BY name ASC");
$catOptions = "";
while($cat = $categories->fetch_assoc()) {
    $catOptions .= "<option value='{$cat['id']}'>{$cat['name']}</option>";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modtra Admin | Products</title>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Be Vietnam Pro', sans-serif; }
        body { display: flex; background-color: #F4F7F6; color: #333; height: 100vh; overflow: hidden; animation: bodyFadeIn 0.4s ease-out; will-change: opacity, transform; }

        /* SIDEBAR */
        .sidebar { width: 260px; background-color: #FFFFFF; box-shadow: 2px 0 20px rgba(0,0,0,0.05); display: flex; flex-direction: column; z-index: 10; animation: sidebarSlideIn 0.4s ease-out; will-change: opacity, transform; }
        .sidebar-header { padding: 30px; text-align: center; border-bottom: 1px solid #EEE; }
        .sidebar-header h2 { color: #4B6B4A; font-weight: 800; font-size: 24px; letter-spacing: 1px; }
        .nav-links { list-style: none; padding: 20px 0; flex: 1; }
        .nav-links li { padding: 0 20px; margin-bottom: 5px; }
        .nav-links a { display: flex; align-items: center; padding: 14px 20px; color: #666; text-decoration: none; border-radius: 12px; font-weight: 600; transition: all 0.2s ease; will-change: transform, background-color; }
        .nav-links a svg { width: 20px; height: 20px; margin-right: 15px; transition: transform 0.2s ease; will-change: transform; }
        .nav-links a:hover, .nav-links a.active { background-color: #F0F5EF; color: #4B6B4A; transform: translateX(3px); }
        .nav-links a:hover svg, .nav-links a.active svg { transform: scale(1.05); }
        .sidebar-footer { padding: 20px; border-top: 1px solid #EEE; }
        .logout-btn { display: flex; align-items: center; justify-content: center; width: 100%; padding: 10px 15px; background: #FFF0F0; color: #E74C3C; border: none; border-radius: 10px; font-weight: 600; font-size: 14px; cursor: pointer; transition: all 0.2s ease; gap: 8px; will-change: transform, background-color, box-shadow; }
        .logout-btn:hover { background: #FFE0E0; transform: translateY(-2px); box-shadow: 0 4px 12px rgba(231,76,60,0.3); }
        .logout-btn:hover svg { transform: rotate(180deg); }
        .logout-btn svg { width: 18px; height: 18px; flex-shrink: 0; transition: transform 0.2s ease; will-change: transform; }
        .logout-btn:focus { outline: none; box-shadow: 0 0 0 3px rgba(231,76,60,0.3); }

        /* MAIN CONTENT */
        .main-content { flex: 1; display: flex; flex-direction: column; overflow-y: auto; animation: mainContentFadeIn 0.4s ease-out 0.1s both; will-change: opacity, transform; }
        .top-navbar { background: #FFF; padding: 20px 40px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 10px rgba(0,0,0,0.02); animation: navbarSlideDown 0.4s ease-out 0.2s both; transition: all 0.2s ease; will-change: background, box-shadow, transform, filter; }
        .top-navbar.modal-active { background: rgba(255, 255, 255, 0.95); box-shadow: 0 8px 30px rgba(0,0,0,0.15); transform: translateY(-2px); filter: brightness(1.05); }
        .top-navbar .admin-profile { color: #2C5B2B; }
        .admin-profile { display: flex; align-items: center; gap: 15px; font-weight: 600; color: #4B6B4A; }

        @keyframes bodyFadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes sidebarSlideIn {
            from { opacity: 0; transform: translateX(-20px); }
            to { opacity: 1; transform: translateX(0); }
        }
        @keyframes mainContentFadeIn {
            from { opacity: 0; transform: translateY(15px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes navbarSlideDown {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes modalFadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        @keyframes modalSlideIn {
            from { opacity: 0; transform: translateY(-5px) scale(0.99); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes cardRise {
            from { opacity: 0; transform: translateY(15px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .content-wrapper { padding: 40px; animation: fadeIn 0.4s ease-out 0.3s both; will-change: opacity, transform; transition: all 0.2s ease; }
        .content-wrapper.modal-active { transform: translateY(-6px) scale(1.005); box-shadow: 0 12px 28px rgba(0,0,0,0.12); }
        .data-card { background: #FFF; border-radius: 20px; padding: 30px; box-shadow: 0 5px 20px rgba(0,0,0,0.03); animation: cardRise 0.4s ease-out 0.3s both; will-change: opacity, transform; }
        .card-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        
        .btn-add, .action-link { position: relative; overflow: hidden; will-change: transform, box-shadow; }
        .btn-add { background: #4B6B4A; color: white; border: none; padding: 12px 24px; border-radius: 12px; font-weight: 700; cursor: pointer; transition: all 0.2s ease; }
        .btn-add:hover { background: #3B5735; transform: translateY(-2px); box-shadow: 0 4px 12px rgba(75,107,74,0.3); }
        .btn-add:active { transform: translateY(0); }

        .nav-links a { display: flex; align-items: center; padding: 14px 20px; color: #666; text-decoration: none; border-radius: 12px; font-weight: 600; transition: all 0.2s ease; will-change: transform, background-color; }
        .nav-links a:hover, .nav-links a.active { background-color: #F0F5EF; color: #4B6B4A; transform: translateX(3px); }
        .nav-links a:hover svg, .nav-links a.active svg { transform: scale(1.05); }

        .action-link { color: #3498DB; font-weight: 600; cursor: pointer; margin-right: 15px; text-decoration: none; padding: 6px 12px; border-radius: 6px; transition: all 0.2s ease; position: relative; overflow: hidden; will-change: transform, background-color; }
        .action-link:hover { background: #EBF5FB; transform: translateY(-2px); }
        .action-link.delete { color: #E74C3C; }

        tr { transition: all 0.2s ease; will-change: transform, background-color, box-shadow; }
        tr:hover { background-color: #f9f9f9; transform: scale(1.01); box-shadow: 0 2px 8px rgba(0,0,0,0.1); }

        .ripple::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.45);
            transform: translate(-50%, -50%);
            transition: width 0.4s ease, height 0.4s ease;
        }
        .ripple:active::before {
            width: 300px;
            height: 300px;
        }

        /* TABLE */
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 15px; text-align: left; border-bottom: 1px solid #EEE; vertical-align: middle; }
        th { color: #888; font-size: 13px; text-transform: uppercase; letter-spacing: 1px; }
        td { font-size: 15px; color: #444; font-weight: 500; }
        .prod-img { width: 50px; height: 50px; border-radius: 10px; object-fit: cover; }
        .status-badge { padding: 5px 12px; border-radius: 20px; font-size: 12px; font-weight: 700; }
        .status-active { background: #E8F1E8; color: #4B6B4A; }
        .status-inactive { background: #FFF0F0; color: #E74C3C; }
        .action-link { color: #3498DB; font-weight: 600; cursor: pointer; margin-right: 15px; text-decoration: none; }
        .action-link.delete { color: #E74C3C; }
        
        tbody { will-change: opacity, transform; }
        
        /* MODAL */
        .modal-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 260px;
            width: calc(100% - 260px);
            height: 100%;
            background: rgba(255, 255, 255, 0.20);
            backdrop-filter: blur(0px);
            z-index: 1000;
            align-items: center;
            justify-content: center;
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.2s ease, visibility 0.2s ease;
            will-change: opacity, visibility, backdrop-filter;
            pointer-events: auto;
        }
        .modal-overlay.show {
            display: flex;
            opacity: 1;
            visibility: visible;
            background: rgba(0, 0, 0, 0.5);
            backdrop-filter: blur(4px);
            animation: modalFadeIn 0.18s ease;
        }
        .modal-box {
            background: #FFFFFF;
            width: 100%;
            max-width: 600px;
            padding: 30px;
            border-radius: 20px;
            position: relative;
            max-height: 90vh;
            overflow-y: auto;
            box-shadow: 0 18px 45px rgba(0, 0, 0, 0.18);
            transform: translateY(-5px) scale(0.99);
            opacity: 0;
            transition: transform 0.15s ease, opacity 0.15s ease;
            will-change: transform, opacity;
            transform: translateZ(0);
            backface-visibility: hidden;
            color: #333333;
        }
        .modal-overlay.show .modal-box {
            transform: translateY(0) scale(1);
            opacity: 1;
            animation: modalSlideIn 0.15s ease;
        }
        .modal-close {
            position: absolute;
            top: 15px;
            right: 20px;
            font-size: 24px;
            cursor: pointer;
            color: #888;
            transition: color 0.2s ease;
        }
        .modal-close:hover { color: #4B6B4A; }
        .form-group {
            margin-bottom: 15px;
        }
        .form-group label { display: block; font-size: 14px; font-weight: 600; margin-bottom: 8px; color: #333; }
        .form-control {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 10px;
            font-size: 14px;
            outline: none;
            transition: border-color 0.15s ease, box-shadow 0.15s ease, transform 0.15s ease;
            background: #FCFEFF;
            will-change: border-color, box-shadow, transform;
            transform: translateZ(0);
            backface-visibility: hidden;
        }
        .form-control:focus {
            border-color: #4B6B4A;
            box-shadow: 0 0 0 4px rgba(75, 107, 74, 0.15);
            transform: translateY(-1px);
        }
        .btn-add {
            background: linear-gradient(135deg, #4B6B4A 0%, #2F4F32 100%);
            color: #FFF;
            padding: 12px 20px;
            border: none;
            border-radius: 12px;
            font-weight: 700;
            cursor: pointer;
            transition: transform 0.2s ease, box-shadow 0.2s ease, background 0.2s ease;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            box-shadow: 0 8px 18px rgba(75, 107, 74, 0.2);
            will-change: transform, box-shadow, background;
        }
        .btn-add:hover {
            background: linear-gradient(135deg, #3B5735 0%, #1F3C27 100%);
            transform: translateY(-2px) scale(1.01);
            box-shadow: 0 10px 20px rgba(75, 107, 74, 0.33);
        }
        .btn-add:active { transform: translateY(0); }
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
            <h3 style="color: #888; font-weight: 500;">Product Management</h3>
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
                    <h2>All Products</h2>
                    <button class="btn-add ripple" id="btnAddNewProduct">+ Add Product</button>
                </div>
                
                <table>
                    <thead>
                        <tr>
                            <th>Image</th>
                            <th>Name</th>
                            <th>Category</th>
                            <th>Price</th>
                            <th>Stock</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $products = $conn->query("
                            SELECT p.*, c.name as category_name 
                            FROM products p 
                            LEFT JOIN categories c ON p.category_id = c.id 
                            ORDER BY p.id DESC
                        ");
                        if ($products && $products->num_rows > 0) {
                            while($p = $products->fetch_assoc()) {
                                $imgSrc = !empty($p['image']) ? "uploads/".$p['image'] : "assets/default-product.png";
                                $statusClass = ($p['status'] == 'Active') ? 'status-active' : 'status-inactive';
                                
                                // Tạo một cục chuỗi JSON an toàn để đưa vào Javascript
                                $jsonProd = htmlspecialchars(json_encode($p), ENT_QUOTES, 'UTF-8');
                                
                                echo "<tr>";
                                echo "<td><img src='{$imgSrc}' class='prod-img'></td>";
                                echo "<td><strong>{$p['name']}</strong></td>";
                                echo "<td>{$p['category_name']}</td>";
                                echo "<td><strong style='color:#4B6B4A;'>" . number_format($p['price'], 0, ',', '.') . "đ</strong></td>";
                                echo "<td>{$p['stock']}</td>";
                                echo "<td><span class='status-badge {$statusClass}'>{$p['status']}</span></td>";
                                echo "<td>
                                        <a class='action-link ripple' onclick='openProductModal({$jsonProd})'>Edit</a>
                                        <a class='action-link delete ripple' onclick='deleteProduct({$p['id']})'>Delete</a>
                                      </td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='7' style='text-align: center;'>No products found.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <div id="productModal" class="modal-overlay">
        <div class="modal-box">
            <span class="modal-close" onclick="closeProductModal()">&times;</span>
            <h2 id="modalTitle" style="color: #4B6B4A; margin-bottom: 20px;">Add New Product</h2>
            
            <form id="productForm">
                <input type="hidden" id="prodId">
                
                <div class="form-group">
                    <label>Product Name</label>
                    <input type="text" id="prodName" class="form-control" required>
                </div>
                
                <div class="form-group">
                    <label>Category</label>
                    <select id="prodCategory" class="form-control" required>
                        <?php echo $catOptions; ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <label>Price (VND)</label>
                    <input type="number" id="prodPrice" class="form-control" required min="0">
                </div>
                
                <div class="form-group">
                    <label>Stock Quantity</label>
                    <input type="number" id="prodStock" class="form-control" required min="0">
                </div>
                
                <div class="form-group">
                    <label>Product Image</label>
                    <input type="file" id="prodImageFile" class="form-control" accept="image/*">
                    <small id="imageHelpText" style="color: #888; font-size: 12px; display: none; margin-top: 5px;">Leave blank to keep the current image.</small>
                </div>
                
                <div class="form-group">
                    <label>Description</label>
                    <textarea id="prodDesc" class="form-control" rows="3"></textarea>
                </div>
                
                <div class="form-group">
                    <label>Status</label>
                    <select id="prodStatus" class="form-control">
                        <option value="Active">Active</option>
                        <option value="Inactive">Inactive</option>
                    </select>
                </div>
                
                <button type="submit" class="btn-add" style="width: 100%;">Save Product</button>
            </form>
        </div>
    </div>

    <script>
        window.addEventListener('load', () => {
            const card = document.querySelector('.data-card');
            if(card) {
                requestAnimationFrame(() => {
                    card.classList.add('visible');
                });
            }
            
            // Animate table rows as a group instead of individually
            const tbody = document.querySelector('tbody');
            if(tbody) {
                tbody.style.opacity = '0';
                tbody.style.transform = 'translateY(15px)';
                requestAnimationFrame(() => {
                    tbody.style.transition = 'opacity 0.4s ease, transform 0.4s ease';
                    tbody.style.opacity = '1';
                    tbody.style.transform = 'translateY(0)';
                });
            }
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

        // Product Logic
        const productModal = document.getElementById('productModal');
        const productForm = document.getElementById('productForm');

        productModal.addEventListener('click', (event) => {
            if (event.target === productModal) {
                closeProductModal();
            }
        });

        document.getElementById('btnAddNewProduct').addEventListener('click', () => openProductModal(null));

        const modalBox = document.querySelector('.modal-box');

        window.openProductModal = function(product = null) {
            document.getElementById('prodImageFile').value = ''; // Luôn làm sạch ô chọn file
            
            if (product) {
                document.getElementById('modalTitle').innerText = 'Edit Product';
                document.getElementById('prodId').value = product.id;
                document.getElementById('prodName').value = product.name;
                document.getElementById('prodCategory').value = product.category_id;
                document.getElementById('prodPrice').value = product.price;
                document.getElementById('prodStock').value = product.stock; 
                document.getElementById('prodDesc').value = product.description;
                document.getElementById('prodStatus').value = product.status;
                document.getElementById('imageHelpText').style.display = 'block'; // Hiện hướng dẫn khi Edit
            } else {
                document.getElementById('modalTitle').innerText = 'Add New Product';
                productForm.reset();
                document.getElementById('prodId').value = '';
                document.getElementById('prodStock').value = 0;
                document.getElementById('imageHelpText').style.display = 'none';
            }
            
            requestAnimationFrame(() => {
                productModal.classList.add('show');
                modalBox.classList.add('show');
                document.querySelector('.top-navbar').classList.add('modal-active');
                document.querySelector('.content-wrapper').classList.add('modal-active');
            });
        };

        window.closeProductModal = function() {
            requestAnimationFrame(() => {
                modalBox.classList.remove('show');
                productModal.classList.remove('show');
                document.querySelector('.top-navbar').classList.remove('modal-active');
                document.querySelector('.content-wrapper').classList.remove('modal-active');
            });
        };

        productForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const productId = document.getElementById('prodId').value;
            const endpoint = productId ? 'api_edit_product.php' : 'api_add_product.php';
            
            // SỬ DỤNG FORMDATA ĐỂ GỬI FILE
            const formData = new FormData();
            formData.append('id', productId);
            formData.append('name', document.getElementById('prodName').value);
            formData.append('category_id', document.getElementById('prodCategory').value);
            formData.append('price', document.getElementById('prodPrice').value);
            formData.append('stock', document.getElementById('prodStock').value);
            formData.append('description', document.getElementById('prodDesc').value);
            formData.append('status', document.getElementById('prodStatus').value);

            // Bắt file ảnh nếu có người dùng chọn
            const imageFile = document.getElementById('prodImageFile').files[0];
            if (imageFile) {
                formData.append('image', imageFile);
            }

            // LƯU Ý QUAN TRỌNG: Khi dùng FormData, KHÔNG set 'Content-Type'. 
            // Trình duyệt sẽ tự động thiết lập Content-Type là multipart/form-data
            fetch(endpoint, { 
                method: 'POST', 
                body: formData 
            })
            .then(res => res.json())
            .then(data => {
                if (data.status === 'success') {
                    Swal.fire({ icon: 'success', title: 'Success!', text: data.message, timer: 1500, showConfirmButton: false }).then(() => window.location.reload());
                } else { Swal.fire('Error', data.message, 'error'); }
            })
            .catch(err => {
                console.error(err);
                Swal.fire('Error', 'Failed to connect to the server.', 'error');
            });
        });

        window.deleteProduct = function(id) {
            Swal.fire({
                title: 'Are you sure?', text: "This product will be permanently deleted!", icon: 'warning',
                showCancelButton: true, confirmButtonColor: '#E74C3C', confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    fetch('api_delete_product.php', { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify({ id: id }) })
                    .then(res => res.json())
                    .then(data => {
                        if (data.status === 'success') {
                            Swal.fire({ icon: 'success', title: 'Deleted!', text: 'Product removed.', timer: 1500, showConfirmButton: false }).then(() => window.location.reload());
                        } else { Swal.fire('Error', data.message, 'error'); }
                    });
                }
            });
        };
    </script>
</body>
</html>