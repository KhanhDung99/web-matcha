<?php
session_start();
include 'connect.php';

// Cho phép Staff (2) thao tác POS
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] != 2)  { 
    header("Location: admin-login.php"); 
    exit(); 
}

$currentPage = basename($_SERVER['PHP_SELF']);

// Lấy danh sách sản phẩm còn hàng
$products = $conn->query("SELECT * FROM products WHERE stock > 0 ORDER BY category_id, name");

// Lấy danh sách khách hàng để chọn
$customers = $conn->query("SELECT id, full_name, phone FROM users WHERE role = 0 ORDER BY full_name");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>POS | Point of Sale</title>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        :root {
            --primary: #4B6B4A;
            --primary-dark: #3B5735;
            --primary-light: #F0F5EF;
            --accent: #E74C3C;
            --accent-light: #FFF0F0;
            --text: #333;
            --text-light: #666;
            --bg: #F4F7F6;
            --white: #FFFFFF;
            --shadow: rgba(0,0,0,0.05);
            --shadow-hover: rgba(75,107,74,0.15);
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            --border-radius: 12px;
            --border-radius-large: 20px;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Be Vietnam Pro', sans-serif; }
        body { display: flex; background: linear-gradient(135deg, var(--bg), #E8F5E8); color: var(--text); height: 100vh; overflow: hidden; animation: fadeIn 0.5s ease-out; }

        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
        @keyframes fadeInUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes slideIn { from { opacity: 0; transform: translateX(-20px); } to { opacity: 1; transform: translateX(0); } }
        @keyframes pulse { 0%, 100% { transform: scale(1); } 50% { transform: scale(1.05); } }

        /* SIDEBAR */
        .sidebar { width: 260px; background: var(--white); box-shadow: 2px 0 20px var(--shadow); display: flex; flex-direction: column; z-index: 10; animation: slideIn 0.5s ease-out; }
        .sidebar-header { padding: 30px; text-align: center; border-bottom: 1px solid #EEE; }
        .sidebar-header h2 { color: var(--primary); font-weight: 800; font-size: 24px; letter-spacing: 1px; }
        .nav-links { list-style: none; padding: 20px 0; flex: 1; }
        .nav-links li { padding: 0 20px; margin-bottom: 5px; animation: fadeInUp 0.5s ease-out; animation-fill-mode: both; }
        .nav-links li:nth-child(1) { animation-delay: 0.1s; }
        .nav-links li:nth-child(2) { animation-delay: 0.2s; }
        .nav-links li:nth-child(3) { animation-delay: 0.3s; }
        .nav-links li:nth-child(4) { animation-delay: 0.4s; }
        .nav-links li:nth-child(5) { animation-delay: 0.5s; }
        .nav-links li:nth-child(6) { animation-delay: 0.6s; }
        .nav-links a { display: flex; align-items: center; padding: 14px 20px; color: var(--text-light); text-decoration: none; border-radius: var(--border-radius); font-weight: 600; transition: var(--transition); transform: translateX(0); position: relative; overflow: hidden; }
        .nav-links a::before { content: ''; position: absolute; top: 0; left: -100%; width: 100%; height: 100%; background: linear-gradient(90deg, transparent, rgba(75,107,74,0.1), transparent); transition: left 0.5s; }
        .nav-links a:hover::before { left: 100%; }
        .nav-links a svg { width: 20px; height: 20px; margin-right: 15px; transition: var(--transition); }
        .nav-links a:hover, .nav-links a.active { background: linear-gradient(135deg, var(--primary-light), #E8F5E8); color: var(--primary); transform: translateX(5px); box-shadow: 0 4px 15px var(--shadow-hover); }
        .nav-links a:hover svg { transform: scale(1.1) rotate(5deg); }
        .sidebar-footer { padding: 20px; border-top: 1px solid #EEE; }
        .logout-btn { display: flex; align-items: center; justify-content: center; width: 100%; padding: 8px; background: linear-gradient(135deg, var(--accent-light), #FFE6E6); color: var(--accent); border: none; border-radius: 8px; font-weight: 600; cursor: pointer; transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); gap: 6px; box-shadow: 0 2px 10px rgba(231, 76, 60, 0.1); position: relative; overflow: hidden; }
        .logout-btn::before { content: ''; position: absolute; top: 0; left: -100%; width: 100%; height: 100%; background: linear-gradient(90deg, transparent, rgba(231,76,60,0.2), transparent); transition: left 0.5s cubic-bezier(0.4, 0, 0.2, 1); }
        .logout-btn:hover::before { left: 100%; }
        .logout-btn:hover { background: linear-gradient(135deg, #FFE6E6, #FFD6D6); transform: translateY(-2px); box-shadow: 0 4px 20px rgba(231, 76, 60, 0.2); }
        .logout-btn:hover svg { transform: rotate(180deg); }
        .logout-btn:focus { outline: none; box-shadow: 0 0 0 3px rgba(231, 76, 60, 0.3); }
        .logout-btn:active { transform: translateY(0); }

        /* POS CONTAINER */
        .pos-container { flex: 1; display: flex; padding: 20px; gap: 20px; overflow: hidden; animation: fadeInUp 0.5s ease-out 0.3s both; }

        /* PRODUCTS SECTION */
        .products-section { flex: 1.5; background: var(--white); border-radius: var(--border-radius-large); padding: 20px; box-shadow: 0 5px 20px var(--shadow); display: flex; flex-direction: column; }
        .search-bar { width: 100%; padding: 12px 20px; border: 1px solid #ddd; border-radius: var(--border-radius); font-size: 15px; outline: none; margin-bottom: 20px; transition: var(--transition); background: var(--white); }
        .search-bar:focus { border-color: var(--primary); box-shadow: 0 0 0 3px rgba(75, 107, 74, 0.1); transform: scale(1.02); }

        .product-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(160px, 1fr)); gap: 15px; overflow-y: auto; padding-right: 5px; }
        .product-card { border: 1px solid #eee; border-radius: var(--border-radius); padding: 15px; text-align: center; cursor: pointer; transition: var(--transition); user-select: none; position: relative; transform: scale(1); background: var(--white); animation: fadeInUp 0.5s ease-out; animation-fill-mode: both; }
        .product-card:nth-child(odd) { animation-delay: 0.1s; }
        .product-card:nth-child(even) { animation-delay: 0.2s; }
        .product-card:hover { border-color: var(--primary); transform: translateY(-5px) scale(1.02); box-shadow: 0 8px 25px var(--shadow-hover); }
        .product-card:active { transform: translateY(-2px) scale(0.98); animation: pulse 0.2s; }
        .product-card img { width: 80px; height: 80px; object-fit: cover; border-radius: var(--border-radius); margin-bottom: 10px; transition: var(--transition); }
        .product-card:hover img { transform: scale(1.05) rotate(2deg); }
        .product-card h4 { font-size: 14px; color: var(--text); margin-bottom: 5px; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
        .product-card .price { font-weight: 800; color: var(--primary); transition: var(--transition); }
        .product-card:hover .price { color: var(--primary-dark); transform: scale(1.1); }
        .product-card .stock { position: absolute; top: 10px; right: 10px; background: linear-gradient(135deg, #F39C12, #E67E22); color: white; font-size: 11px; padding: 2px 6px; border-radius: 5px; font-weight: bold; }

        /* CART SECTION */
        .cart-section { flex: 1; background: var(--white); border-radius: var(--border-radius-large); padding: 20px; box-shadow: 0 5px 20px var(--shadow); display: flex; flex-direction: column; animation: fadeInUp 0.5s ease-out 0.4s both; }
        .cart-header { font-size: 18px; font-weight: 800; color: #2D3B2D; border-bottom: 1px solid #eee; padding-bottom: 15px; margin-bottom: 15px; display: flex; justify-content: space-between; }
        .cart-header span:last-child { background: linear-gradient(135deg, var(--accent), #C0392B); color: white; padding: 2px 10px; border-radius: 20px; font-size: 14px; }

        .cart-items { flex: 1; overflow-y: auto; margin-bottom: 15px; }
        .cart-item { display: flex; justify-content: space-between; align-items: center; padding: 10px 0; border-bottom: 1px dashed #eee; transition: var(--transition); border-radius: var(--border-radius); }
        .cart-item:hover { background: linear-gradient(135deg, #F9F9F9, #F0F0F0); transform: translateX(5px); }
        .cart-item-info h5 { font-size: 14px; color: var(--text); }
        .cart-item-info p { font-size: 13px; color: var(--text-light); }
        .qty-controls { display: flex; align-items: center; gap: 10px; }
        .qty-btn { width: 28px; height: 28px; border-radius: 50%; border: none; background: linear-gradient(135deg, var(--primary-light), #E8F5E8); color: var(--primary); font-weight: bold; cursor: pointer; transition: var(--transition); }
        .qty-btn:hover { background: linear-gradient(135deg, var(--primary), var(--primary-dark)); color: white; transform: scale(1.1) rotate(10deg); }
        .qty-btn:active { transform: scale(0.95); }
        .btn-remove { color: var(--accent); background: none; border: none; cursor: pointer; font-size: 18px; padding: 0 5px; transition: var(--transition); }
        .btn-remove:hover { color: #C0392B; transform: scale(1.2) rotate(90deg); }

        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; font-size: 13px; font-weight: 600; color: #555; margin-bottom: 5px; }
        .form-control { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: var(--border-radius); font-size: 14px; outline: none; transition: var(--transition); background: var(--white); }
        .form-control:focus { border-color: var(--primary); box-shadow: 0 0 0 3px rgba(75, 107, 74, 0.1); transform: scale(1.02); }

        .totals { background: linear-gradient(135deg, #F9F9F9, #F0F0F0); padding: 15px; border-radius: var(--border-radius); margin-bottom: 15px; }
        .total-row { display: flex; justify-content: space-between; margin-bottom: 8px; font-size: 14px; color: #555; }
        .total-row.grand-total { font-size: 20px; font-weight: 800; color: var(--accent); margin-top: 10px; padding-top: 10px; border-top: 1px dashed #ddd; }

        .btn-checkout { width: 100%; padding: 15px; background: linear-gradient(135deg, var(--primary), var(--primary-dark)); color: white; border: none; border-radius: var(--border-radius); font-size: 16px; font-weight: 700; cursor: pointer; transition: var(--transition); box-shadow: 0 4px 15px rgba(75, 107, 74, 0.3); position: relative; overflow: hidden; }
        .btn-checkout::before { content: ''; position: absolute; top: 0; left: -100%; width: 100%; height: 100%; background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent); transition: left 0.5s; }
        .btn-checkout:hover::before { left: 100%; }
        .btn-checkout:hover { background: linear-gradient(135deg, var(--primary-dark), #2E4629); transform: translateY(-3px); box-shadow: 0 6px 25px rgba(75, 107, 74, 0.4); }
        .btn-checkout:active { transform: translateY(-1px); box-shadow: 0 2px 10px rgba(75, 107, 74, 0.3); }
        .btn-checkout:disabled { background: #ccc; cursor: not-allowed; transform: none; box-shadow: none; }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            .sidebar { width: 200px; }
            .pos-container { flex-direction: column; padding: 10px; gap: 10px; }
            .products-section, .cart-section { flex: none; }
            .product-grid { grid-template-columns: repeat(auto-fill, minmax(140px, 1fr)); }
        }

        /* PRINT */
        @media print {
            body * { visibility: hidden; }
            #printableInvoice, #printableInvoice * { visibility: visible; }
            #printableInvoice { position: absolute; left: 0; top: 0; width: 100%; padding: 20px; font-family: monospace; }
        }
    </style>
   
</head>
<body>

    <aside class="sidebar">
        <div class="sidebar-header"><h2>MODTRA.</h2></div>
        <ul class="nav-links">
            <li><a href="admin-dashboard.php"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg> Dashboard</a></li>
            
            <li><a href="admin-pos.php" class="active"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg> POS System</a></li>

            <?php if($_SESSION['user_role'] == 1): ?>
            <li><a href="admin-categories.php"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg> Categories</a></li>
            <li><a href="admin-products.php"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg> Products</a></li>
            <?php endif; ?>

            <li><a href="admin-orders.php"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg> Orders</a></li>
            <li><a href="admin-deliveries.php"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z"></path><path stroke-linecap="round" stroke-linejoin="round" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0"></path></svg> Deliveries</a></li>

            <?php if($_SESSION['user_role'] == 1): ?>
            <li><a href="admin-employees.php"><svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg> Employees</a></li>
            <?php endif; ?>
        </ul>
        <div class="sidebar-footer">
            <button class="logout-btn" onclick="window.location.href='logout_api.php'"><svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg> Log Out</button>
        </div>
    </aside>

    <div class="pos-container">
        
        <div class="products-section">
           <input type="text" id="searchInput" class="search-bar" placeholder="🔍 Search product by name..." onkeyup="filterProducts()" aria-label="Search products">
             
            <div class="product-grid" id="productGrid">
                <?php while($p = $products->fetch_assoc()): ?>
                    <?php $img = !empty($p['image']) ? "uploads/".$p['image'] : "assets/default.png"; ?>
                    <div class="product-card" onclick="addToCart(<?php echo $p['id']; ?>, '<?php echo addslashes($p['name']); ?>', <?php echo $p['price']; ?>, <?php echo $p['stock']; ?>)">
                        <div class="stock">Qty: <?php echo $p['stock']; ?></div>
                        <img src="<?php echo $img; ?>" alt="Product">
                        <h4><?php echo $p['name']; ?></h4>
                        <div class="price"><?php echo number_format($p['price'], 0, ',', '.'); ?>đ</div>
                    </div>
                <?php endwhile; ?>
            </div>
        </div>

        <div class="cart-section">
            <div class="cart-header">
                <span>Current Order</span>
                <span id="cartCount" style="background: #E74C3C; color: white; padding: 2px 10px; border-radius: 20px; font-size: 14px;">0 items</span>
            </div>

            <div class="form-group">
                <label>Customer</label>
                <select id="customerId" class="form-control">
                    <option value="0">Walk-in Customer (Khách lẻ)</option>
                    <?php while($c = $customers->fetch_assoc()): ?>
                        <option value="<?php echo $c['id']; ?>"><?php echo $c['full_name']; ?> - <?php echo $c['phone']; ?></option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="cart-items" id="cartItems">
                <div style="text-align: center; color: #aaa; margin-top: 50px;">Cart is empty. Select products to add.</div>
            </div>

            <div class="totals">
                <div class="form-group" style="display: flex; gap: 10px;">
                    <input type="number" id="discountValue" class="form-control" placeholder="Discount amount (đ)" onchange="renderCart()" min="0">
                </div>
                
                <div class="total-row">
                    <span>Subtotal:</span>
                    <span id="subtotalDisplay">0đ</span>
                </div>
                <div class="total-row" style="color: #27AE60;">
                    <span>Discount:</span>
                    <span id="discountDisplay">-0đ</span>
                </div>
                <div class="total-row grand-total">
                    <span>Total:</span>
                    <span id="totalDisplay">0đ</span>
                </div>
            </div>

            <div class="form-group" style="display: flex; gap: 15px;">
                <label style="display: flex; align-items: center; gap: 5px; cursor: pointer;">
                    <input type="radio" name="payMethod" value="Cash" checked style="width: 16px; height: 16px;"> Cash
                </label>
                <label style="display: flex; align-items: center; gap: 5px; cursor: pointer;">
                    <input type="radio" name="payMethod" value="Bank Transfer" style="width: 16px; height: 16px;"> Bank Transfer
                </label>
            </div>

            <button class="btn-checkout" id="btnCheckout" onclick="processCheckout()" disabled>Place Order & Print Invoice</button>
        </div>
    </div>

    <div id="printableInvoice" style="display: none; background: white; color: black; padding: 20px;">
        <h2 style="text-align: center; margin-bottom: 5px;">MODTRA COFFEE</h2>
        <p style="text-align: center; font-size: 12px; margin-bottom: 20px;">Receipt / Invoice</p>
        
        <p><strong>Date:</strong> <span id="printDate"></span></p>
        <p><strong>Customer:</strong> <span id="printCustomer"></span></p>
        <p><strong>Payment:</strong> <span id="printPayment"></span></p>
        
        <hr style="border: 1px dashed #000; margin: 15px 0;">
        
        <table style="width: 100%; text-align: left; font-size: 14px;">
            <thead>
                <tr>
                    <th style="padding-bottom: 10px;">Item</th>
                    <th style="padding-bottom: 10px; text-align: center;">Qty</th>
                    <th style="padding-bottom: 10px; text-align: right;">Price</th>
                </tr>
            </thead>
            <tbody id="printItems"></tbody>
        </table>
        
        <hr style="border: 1px dashed #000; margin: 15px 0;">
        
        <div style="text-align: right; font-size: 14px;">
            <p style="margin-bottom: 5px;">Subtotal: <span id="printSubtotal"></span></p>
            <p style="margin-bottom: 5px;">Discount: <span id="printDiscount"></span></p>
            <h3 style="margin-top: 10px; font-size: 18px;">Total: <span id="printTotal"></span></h3>
        </div>
        
        <p style="text-align: center; margin-top: 30px; font-size: 12px;">Thank you for your purchase!</p>
    </div>

    <script>
        let cart = [];

        // Tìm kiếm sản phẩm
        function filterProducts() {
            let input = document.getElementById('searchInput').value.toLowerCase();
            let cards = document.getElementsByClassName('product-card');
            for (let i = 0; i < cards.length; i++) {
                let title = cards[i].getElementsByTagName("h4")[0].innerText.toLowerCase();
                if (title.includes(input)) {
                    cards[i].style.display = "";
                } else {
                    cards[i].style.display = "none";
                }
            }
        }

        // Thêm vào giỏ
        function addToCart(id, name, price, maxStock) {
            let existingItem = cart.find(item => item.id === id);
            if (existingItem) {
                if (existingItem.qty < maxStock) {
                    existingItem.qty++;
                } else {
                    Swal.fire({icon: 'warning', title: 'Out of stock!', timer: 1000, showConfirmButton: false});
                }
            } else {
                cart.push({ id: id, name: name, price: price, qty: 1, maxStock: maxStock });
            }
            renderCart();
        }

        // Thay đổi số lượng
        function changeQty(index, delta) {
            let item = cart[index];
            let newQty = item.qty + delta;
            if (newQty > 0 && newQty <= item.maxStock) {
                item.qty = newQty;
            } else if (newQty === 0) {
                cart.splice(index, 1);
            }
            renderCart();
        }

        // Cập nhật giao diện giỏ hàng
        function renderCart() {
            let container = document.getElementById('cartItems');
            let subtotal = 0;
            
            if (cart.length === 0) {
                container.innerHTML = '<div style="text-align: center; color: #aaa; margin-top: 50px;">Cart is empty. Select products to add.</div>';
                document.getElementById('btnCheckout').disabled = true;
                document.getElementById('cartCount').innerText = '0 items';
                document.getElementById('subtotalDisplay').innerText = '0đ';
                document.getElementById('totalDisplay').innerText = '0đ';
                return;
            }

            document.getElementById('btnCheckout').disabled = false;
            container.innerHTML = '';
            
            cart.forEach((item, index) => {
                let itemTotal = item.price * item.qty;
                subtotal += itemTotal;
                
                container.innerHTML += `
                    <div class="cart-item">
                        <div class="cart-item-info">
                            <h5>${item.name}</h5>
                            <p>${Number(item.price).toLocaleString('vi-VN')}đ</p>
                        </div>
                        <div class="qty-controls">
                            <button class="qty-btn" onclick="changeQty(${index}, -1)">-</button>
                            <span style="font-weight: bold; width: 20px; text-align: center;">${item.qty}</span>
                            <button class="qty-btn" onclick="changeQty(${index}, 1)">+</button>
                            <button class="btn-remove" onclick="changeQty(${index}, -${item.qty})">×</button>
                        </div>
                    </div>
                `;
            });

            document.getElementById('cartCount').innerText = cart.length + ' items';
            document.getElementById('subtotalDisplay').innerText = subtotal.toLocaleString('vi-VN') + 'đ';

            // Tính giảm giá
            let discountInput = parseInt(document.getElementById('discountValue').value) || 0;
            if (discountInput > subtotal) discountInput = subtotal; // Không cho giảm quá tổng tiền
            
            let finalTotal = subtotal - discountInput;
            
            document.getElementById('discountDisplay').innerText = '-' + discountInput.toLocaleString('vi-VN') + 'đ';
            document.getElementById('totalDisplay').innerText = finalTotal.toLocaleString('vi-VN') + 'đ';
        }

        // Đặt hàng & Gửi API
        function processCheckout() {
            let customerId = document.getElementById('customerId').value;
            let customerName = document.getElementById('customerId').options[document.getElementById('customerId').selectedIndex].text;
            let payMethod = document.querySelector('input[name="payMethod"]:checked').value;
            let discount = parseInt(document.getElementById('discountValue').value) || 0;
            
            let subtotal = cart.reduce((sum, item) => sum + (item.price * item.qty), 0);
            if (discount > subtotal) discount = subtotal;
            let totalAmount = subtotal - discount;

            let orderData = {
                customerId: customerId,
                paymentMethod: payMethod,
                discount: discount,
                totalAmount: totalAmount,
                items: cart
            };

            fetch('api_pos_checkout.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(orderData)
            })
            .then(res => res.json())
            .then(data => {
                if (data.status === 'success') {
                    // Chuẩn bị dữ liệu để In Hóa Đơn
                    document.getElementById('printDate').innerText = new Date().toLocaleString();
                    document.getElementById('printCustomer').innerText = customerName;
                    document.getElementById('printPayment').innerText = payMethod;
                    
                    let printRows = '';
                    cart.forEach(item => {
                        printRows += `<tr>
                            <td style="padding: 5px 0;">${item.name}</td>
                            <td style="text-align: center;">${item.qty}</td>
                            <td style="text-align: right;">${Number(item.price * item.qty).toLocaleString('vi-VN')}đ</td>
                        </tr>`;
                    });
                    document.getElementById('printItems').innerHTML = printRows;
                    document.getElementById('printSubtotal').innerText = subtotal.toLocaleString('vi-VN') + 'đ';
                    document.getElementById('printDiscount').innerText = discount.toLocaleString('vi-VN') + 'đ';
                    document.getElementById('printTotal').innerText = totalAmount.toLocaleString('vi-VN') + 'đ';

                    Swal.fire({icon: 'success', title: 'Order Completed!', text: 'Printing invoice...', timer: 1500, showConfirmButton: false})
                    .then(() => {
                        window.print(); // Mở hộp thoại in của trình duyệt
                        window.location.reload(); // Reset lại trang POS
                    });
                } else {
                    Swal.fire('Error', data.message, 'error');
                }
            });
        }
    </script>
</body>
</html>