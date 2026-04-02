<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Orders - Modtra</title>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        :root {
            --primary-dark: #4B6B4A;
            --bg-color: #F9F9F4;
            --text-main: #2D2D2D;
            --border-color: #E8EBE4;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Be Vietnam Pro', sans-serif; }
        body { background-color: var(--bg-color); color: var(--text-main); opacity: 0; transform: translateY(8px); animation: pageEntrance 0.6s forwards ease-out; }
        
        @keyframes pageEntrance {
            to { opacity: 1; transform: translateY(0); }
        }

        .container { max-width: 1000px; margin: 0 auto; padding: 40px 20px; }
        .header-simple { display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid var(--border-color); padding-bottom: 20px; margin-bottom: 40px; }
        .logo { font-size: 28px; font-weight: 700; color: var(--primary-dark); text-decoration: none; }
        .back-link { color: #666; text-decoration: none; font-weight: 600; transition: 0.3s; }
        .back-link:hover { color: var(--primary-dark); }

        .page-title { font-size: 24px; color: var(--primary-dark); margin-bottom: 30px; opacity: 0; transform: translateY(10px); animation: titleEntrance 0.55s cubic-bezier(0.25, 0.8, 0.25, 1) forwards; }
        @keyframes titleEntrance { to { opacity: 1; transform: translateY(0); }}

        /* Order Cards */
        .order-card { background: white; border-radius: 20px; padding: 30px; margin-bottom: 20px; box-shadow: 0 5px 20px rgba(0,0,0,0.03); opacity: 0; transform: translateY(15px); transition: transform 0.35s ease, opacity 0.35s ease; }
        .order-card.visible { opacity: 1; transform: translateY(0); }
        .order-header { display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #eee; padding-bottom: 15px; margin-bottom: 15px; }
        .order-id { font-size: 18px; font-weight: 700; color: #333; }
        .order-date { font-size: 14px; color: #888; }
        
        .status-badge { padding: 6px 14px; border-radius: 20px; font-size: 13px; font-weight: 700; }
        .status-Pending { background: #FEF5E7; color: #F39C12; border: 1px solid #F39C12; }
        .status-Processing { background: #EBF5FB; color: #3498DB; border: 1px solid #3498DB; }
        .status-Completed { background: #EAFAF1; color: #27AE60; border: 1px solid #27AE60; }
        .status-Cancelled { background: #FDEDEC; color: #E74C3C; border: 1px solid #E74C3C; }

        .item-list { margin-bottom: 20px; }
        .order-item { display: flex; align-items: center; gap: 15px; padding: 10px 0; border-bottom: 1px dashed #eee; }
        .order-item:last-child { border-bottom: none; }
        .item-img { width: 50px; height: 50px; border-radius: 10px; object-fit: cover; }
        .item-details { flex: 1; }
        .item-name { font-size: 15px; font-weight: 600; color: #333; margin-bottom: 4px; }
        .item-qty { font-size: 13px; color: #888; }
        .item-price { font-weight: 700; color: var(--primary-dark); }

        .order-footer { display: flex; justify-content: space-between; align-items: center; margin-top: 15px; padding-top: 15px; border-top: 2px dashed #eee; }
        .order-total-label { font-size: 16px; color: #666; }
        .order-total-price { font-size: 22px; font-weight: 700; color: var(--primary-dark); }

        .empty-state { text-align: center; padding: 60px 20px; background: white; border-radius: 20px; opacity: 0; transform: translateY(20px); transition: opacity 0.4s ease, transform 0.4s ease; }
        .empty-state.visible { opacity: 1; transform: translateY(0); }
        .empty-state h3 { color: var(--primary-dark); margin-bottom: 10px; }
        .empty-state p { color: #888; margin-bottom: 20px; }
        .btn-shop { background: var(--primary-dark); color: white; padding: 12px 24px; text-decoration: none; border-radius: 10px; font-weight: bold; }
        
        /* Loading Spinner */
        .loader { border: 4px solid #f3f3f3; border-top: 4px solid var(--primary-dark); border-radius: 50%; width: 40px; height: 40px; animation: spin 1s linear infinite; margin: 50px auto; }
        @keyframes spin { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }
    </style>
</head>
<body>

    <div class="container">
        <header class="header-simple">
            <a href="index.php" class="logo">Modtra</a>
            <a href="index.php" class="back-link">← Back to Home</a>
        </header>

        <h1 class="page-title">My Order History</h1>

        <div id="ordersContainer">
            <div class="loader" id="loadingSpinner"></div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const loggedInEmail = localStorage.getItem('modtra_current_user');
            const ordersContainer = document.getElementById('ordersContainer');

            // 1. Check if logged in
            if (!loggedInEmail) {
                Swal.fire({
                    title: 'Access Denied',
                    text: 'Please log in to view your orders.',
                    icon: 'warning',
                    confirmButtonColor: '#4B6B4A',
                    allowOutsideClick: false
                }).then(() => {
                    window.location.href = 'index.php';
                });
                return;
            }

            // 2. Fetch Orders from Database
            fetch('api_get_my_orders.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ email: loggedInEmail })
            })
            .then(res => res.json())
            .then(data => {
                if (data.status === 'error') {
                    ordersContainer.innerHTML = `<div class="empty-state"><p style="color: red;">${data.message}</p></div>`;
                    setTimeout(() => { const st = ordersContainer.querySelector('.empty-state'); if (st) st.classList.add('visible'); }, 30);
                    return;
                }

                const orders = data.orders;

                if (orders.length === 0) {
                    ordersContainer.innerHTML = `
                        <div class="empty-state">
                            <h3>No Orders Yet</h3>
                            <p>You haven't placed any orders. Time to grab a drink!</p>
                            <a href="index.php" class="btn-shop">Start Shopping</a>
                        </div>
                    `;
                    setTimeout(() => { const st = ordersContainer.querySelector('.empty-state'); if (st) st.classList.add('visible'); }, 30);
                    return;
                }

                // 3. Render Orders
                let html = '';
                orders.forEach(order => {
                    let itemsHtml = '';
                    order.items.forEach(item => {
                        // SỬA LỖI Ở ĐÂY: Thêm chữ 'uploads/' vào trước đường dẫn ảnh
                        itemsHtml += `
                            <div class="order-item">
                                <img src="uploads/${item.image}" alt="${item.product_name}" class="item-img" onerror="this.src='img/placeholder.png'">
                                <div class="item-details">
                                    <h4 class="item-name">${item.product_name}</h4>
                                    <p class="item-qty">Quantity: ${item.quantity}</p>
                                </div>
                                <div class="item-price">${Number(item.price * item.quantity).toLocaleString('vi-VN')}đ</div>
                            </div>
                        `;
                    });

                    html += `
                        <div class="order-card">
                            <div class="order-header">
                                <div>
                                    <div class="order-id">Order #ORD-${order.id}</div>
                                    <div class="order-date">Placed on: ${new Date(order.order_date).toLocaleString('en-US')}</div>
                                </div>
                                <span class="status-badge status-${order.status}">${order.status}</span>
                            </div>
                            
                            <div class="item-list">
                                ${itemsHtml}
                            </div>

                            <div style="font-size: 13px; color: #888; margin-top: 10px;">
                                <strong>Shipping to:</strong> ${order.shipping_address}
                            </div>

                            <div class="order-footer">
                                <span class="order-total-label">Total Amount (incl. shipping):</span>
                                <span class="order-total-price">${Number(order.total_amount).toLocaleString('vi-VN')}đ</span>
                            </div>
                        </div>
                    `;
                });

                ordersContainer.innerHTML = html;
                const orderCards = ordersContainer.querySelectorAll('.order-card');
                orderCards.forEach((card, idx) => {
                    setTimeout(() => {
                        card.classList.add('visible');
                    }, idx * 80);
                });
            })
            .catch(err => {
                console.error(err);
                ordersContainer.innerHTML = `<div class="empty-state"><p>Connection error. Could not load orders.</p></div>`;
                setTimeout(() => { const st = ordersContainer.querySelector('.empty-state'); if (st) st.classList.add('visible'); }, 30);
            });
        });
    </script>
</body>
</html>