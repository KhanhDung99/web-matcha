<?php
session_start();
include 'connect.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout | Modtra</title>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Be Vietnam Pro', sans-serif; }
        body { background-color: #F4F7F6; color: #333; animation: bodyFadeIn 0.6s ease-out; }
        
        @keyframes bodyFadeIn { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes headerSlideDown { from { opacity: 0; transform: translateY(-30px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes containerFadeIn { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }
        
        .header { background: #fff; padding: 20px 40px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); text-align: center; animation: headerSlideDown 0.5s ease-out; }
        .header h1 { color: #4B6B4A; font-weight: 800; }

        .checkout-container { max-width: 1000px; margin: 40px auto; display: grid; grid-template-columns: 1.5fr 1fr; gap: 30px; padding: 0 20px; animation: containerFadeIn 0.6s ease-out 0.2s both; }
        
        .box { background: #fff; padding: 30px; border-radius: 20px; box-shadow: 0 5px 20px rgba(0,0,0,0.03); transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); }
        .box h2 { font-size: 20px; color: #2D3B2D; margin-bottom: 25px; border-bottom: 2px solid #F0F5EF; padding-bottom: 15px; }
        
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; font-size: 14px; font-weight: 600; margin-bottom: 8px; color: #555; }
        .form-control { width: 100%; padding: 12px 15px; border: 1px solid #ddd; border-radius: 10px; font-size: 15px; outline: none; transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); }
        .form-control:focus { border-color: #4B6B4A; box-shadow: 0 0 0 3px rgba(75,107,74,0.15); transform: translateY(-2px); }
        
        .payment-methods { display: flex; flex-direction: column; gap: 15px; }
        .pay-method { border: 1px solid #ddd; border-radius: 10px; padding: 15px; display: flex; align-items: center; gap: 15px; cursor: pointer; transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); }
        .pay-method:hover { background: #F9FDF9; border-color: #4B6B4A; transform: translateX(5px); box-shadow: 0 4px 12px rgba(75,107,74,0.1); }
        .pay-method input[type="radio"] { width: 18px; height: 18px; accent-color: #4B6B4A; cursor: pointer; }
        .pay-method span { font-weight: 600; font-size: 15px; }

        .cart-item { display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px; padding-bottom: 15px; border-bottom: 1px dashed #eee; animation: fadeInUp 0.4s ease-out; }
        .cart-item img { width: 50px; height: 50px; border-radius: 8px; object-fit: cover; transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1); }
        .cart-item:hover img { transform: scale(1.05); }
        .cart-item-info { flex: 1; margin-left: 15px; }
        .cart-item-title { font-size: 14px; font-weight: 600; }
        .cart-item-qty { font-size: 13px; color: #888; }
        .cart-item-price { font-weight: 700; color: #4B6B4A; }
        
        @keyframes fadeInUp { from { opacity: 0; transform: translateY(15px); } to { opacity: 1; transform: translateY(0); } }
        
        .total-row { display: flex; justify-content: space-between; font-size: 18px; font-weight: 800; margin-top: 20px; color: #2D3B2D; }

        .btn-checkout { width: 100%; background: #4B6B4A; color: #fff; border: none; padding: 16px; border-radius: 12px; font-size: 16px; font-weight: 700; cursor: pointer; margin-top: 25px; transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); position: relative; overflow: hidden; }
        .btn-checkout:hover { background: #3B5F39; transform: translateY(-3px); box-shadow: 0 6px 20px rgba(75,107,74,0.2); }
        .btn-checkout:active { transform: translateY(-1px); }
        
        /* NÚT THOÁT MỚI */
        .btn-exit { width: 100%; background: #F1F2F6; color: #555; border: none; padding: 16px; border-radius: 12px; font-size: 16px; font-weight: 700; cursor: pointer; margin-top: 15px; transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); position: relative; }
        .btn-exit:hover { background: #E1E2E6; transform: translateY(-3px); box-shadow: 0 4px 15px rgba(0,0,0,0.1); }

        .qr-modal { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.6); z-index: 9999; justify-content: center; align-items: center; backdrop-filter: blur(5px); animation: fadeIn 0.3s ease-out; }
        .qr-content { background: #fff; padding: 30px; border-radius: 20px; text-align: center; max-width: 400px; width: 90%; box-shadow: 0 10px 30px rgba(0,0,0,0.2); animation: slideUp 0.4s cubic-bezier(0.4, 0, 0.2, 1); }
        
        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
        @keyframes slideUp { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }
        .qr-content h3 { color: #2D3B2D; margin-bottom: 10px; }
        .qr-image-wrapper { background: #F9F9F9; padding: 15px; border-radius: 15px; display: inline-block; margin: 20px 0; border: 2px dashed #4B6B4A; }
        .qr-image { width: 250px; height: 250px; object-fit: contain; }
        .qr-amount { font-size: 24px; font-weight: 800; color: #E74C3C; margin-bottom: 20px; }
        
        .btn-simulate { background: #3498DB; color: white; border: none; padding: 12px 20px; border-radius: 8px; font-weight: 600; cursor: pointer; width: 100%; transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); margin-bottom: 10px; position: relative; }
        .btn-simulate:hover { background: #2980B9; transform: translateY(-2px); box-shadow: 0 4px 12px rgba(52,152,219,0.3); }
        
        .btn-cancel { background: #F1F2F6; color: #555; border: none; padding: 12px 20px; border-radius: 8px; font-weight: 600; cursor: pointer; width: 100%; transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); }
        .btn-cancel:hover { background: #E1E2E6; transform: translateY(-2px); box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
        
        .loader-spinner { border: 4px solid #f3f3f3; border-top: 4px solid #4B6B4A; border-radius: 50%; width: 30px; height: 30px; animation: spin 1s linear infinite; margin: 0 auto 15px; display: none; }
        @keyframes spin { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }
        
        /* Ripple effect */
        .ripple { position: absolute; border-radius: 50%; background: rgba(255,255,255,0.5); transform: scale(0); animation: rippleEffect 0.6s ease-out; pointer-events: none; }
        @keyframes rippleEffect { to { transform: scale(4); opacity: 0; } }

        @media (max-width: 768px) { .checkout-container { grid-template-columns: 1fr; } }
    </style>
</head>
<body>

    <header class="header">
        <a href="index.php" style="text-decoration: none;"><h1>MODTRA.</h1></a>
    </header>

    <div class="checkout-container">
        <div class="box">
            <h2>Shipping Information</h2>
            <form id="checkoutForm">
                <div class="form-group">
                    <label for="fullName">Full Name</label>
                    <input type="text" id="fullName" class="form-control" required placeholder="Enter your full name">
                </div>
                
                <div class="form-group">
                    <label for="phone">Phone Number</label>
                    <input type="tel" id="phone" class="form-control" required placeholder="09xxxxxxxxx" maxlength="11">
                    <small id="phoneError" style="color: #E74C3C; display: none; margin-top: 5px; font-weight: 600;">
                        ⚠️ Phone number must contain digits only!
                    </small>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                    <div class="form-group">
                        <label for="province">Province / City</label>
                        <select id="province" class="form-control" required>
                            <option value="">Select Province</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="district">District</label>
                        <select id="district" class="form-control" required disabled>
                            <option value="">Select District</option>
                        </select>
                    </div>
                </div>
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                    <div class="form-group">
                        <label for="ward">Ward / Commune</label>
                        <select id="ward" class="form-control" required disabled>
                            <option value="">Select Ward</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="street">Street & House No.</label>
                        <input type="text" id="street" class="form-control" required placeholder="123 ABC Street...">
                    </div>
                </div>

                <h2 style="margin-top: 30px;">Payment Method</h2>
                <div class="payment-methods">
                    <label class="pay-method">
                        <input type="radio" name="paymentMethod" value="COD" checked>
                        <span>Cash on Delivery (COD)</span>
                    </label>
                    <label class="pay-method">
                        <input type="radio" name="paymentMethod" value="QR">
                        <span>Bank Transfer (Scan QR Code)</span>
                    </label>
                </div>

                <button type="submit" class="btn-checkout" id="btnPlaceOrder">Place Order</button>
                <button type="button" class="btn-exit" onclick="window.location.href='index.php'">Cancel & Return to Store</button>
            </form>
        </div>

        <div class="box" style="height: fit-content;">
            <h2>Order Summary</h2>
            <div id="orderItemsContainer"></div>
            <div class="total-row">
                <span>Total Payment:</span>
                <span id="finalTotal">0đ</span>
            </div>
        </div>
    </div>

    <div class="qr-modal" id="qrModal">
        <div class="qr-content">
            <h3>Scan QR to Pay</h3>
            <p style="font-size: 14px; color: #666;">Open your banking app to scan. This is a demo payment.</p>
            
            <div class="qr-image-wrapper">
                <img id="qrCodeImage" class="qr-image" src="" alt="VietQR">
            </div>
            
            <div class="qr-amount" id="qrDisplayAmount">0đ</div>
            
            <div id="paymentProcessing" style="display: none;">
                <div class="loader-spinner" style="display: block;"></div>
                <p style="color: #4B6B4A; font-weight: bold; margin-bottom: 15px;">Connecting to Bank API...</p>
                <p style="font-size: 13px; color: #888;">Please wait while we verify your transaction.</p>
            </div>

            <div id="qrActions">
                <button type="button" class="btn-simulate" id="btnConfirmTransfer" style="background: #27AE60; color: white;">I have completed the transfer</button>
                <button type="button" class="btn-cancel" onclick="closeQRModal()" style="margin-top: 10px;">Cancel</button>
            </div>
        </div>
    </div>

    <script>
        // Add ripple effect to buttons
        function addRippleEffect(event) {
            const button = event.currentTarget;
            const ripple = document.createElement('span');
            const rect = button.getBoundingClientRect();
            const size = Math.max(rect.width, rect.height);
            const x = event.clientX - rect.left - size / 2;
            const y = event.clientY - rect.top - size / 2;
            
            ripple.style.width = ripple.style.height = size + 'px';
            ripple.style.left = x + 'px';
            ripple.style.top = y + 'px';
            ripple.classList.add('ripple');
            
            button.appendChild(ripple);
            setTimeout(() => ripple.remove(), 600);
        }

        document.addEventListener('DOMContentLoaded', function() {
            // Add ripple effect to all buttons
            const buttons = document.querySelectorAll('.btn-checkout, .btn-cancel, .btn-simulate');
            buttons.forEach(btn => {
                btn.addEventListener('click', addRippleEffect);
            });

            // 1. VALIDATE SỐ ĐIỆN THOẠI
            const phoneInput = document.getElementById('phone');
            const phoneError = document.getElementById('phoneError');

            phoneInput.addEventListener('input', function(e) {
                if (/[^0-9]/.test(this.value)) {
                    phoneError.style.display = 'block';
                    this.style.borderColor = '#E74C3C';
                    this.value = this.value.replace(/[^0-9]/g, '');
                } else {
                    phoneError.style.display = 'none';
                    this.style.borderColor = '#ddd';
                }
            });

            // 2. FETCH API ĐỊA CHỈ
            const host = "https://provinces.open-api.vn/api/";
            const callAPI = (api) => fetch(api).then(response => response.json());
            const renderData = (array, selectBox) => {
                let row = '<option value="">Select an option</option>';
                array.forEach(element => {
                    row += `<option data-code="${element.code}" value="${element.name}">${element.name}</option>`;
                });
                document.querySelector("#" + selectBox).innerHTML = row;
            }

            callAPI('https://provinces.open-api.vn/api/?depth=1').then(res => { renderData(res, "province"); });

            document.querySelector("#province").addEventListener("change", (e) => {
                const code = e.target.options[e.target.selectedIndex].dataset.code;
                if (code) {
                    callAPI(host + "p/" + code + "?depth=2").then(res => {
                        renderData(res.districts, "district");
                        document.querySelector("#district").disabled = false;
                        document.querySelector("#ward").innerHTML = '<option value="">Select Ward</option>';
                        document.querySelector("#ward").disabled = true;
                    });
                } else {
                    document.querySelector("#district").disabled = true;
                    document.querySelector("#ward").disabled = true;
                }
            });

            document.querySelector("#district").addEventListener("change", (e) => {
                const code = e.target.options[e.target.selectedIndex].dataset.code;
                if (code) {
                    callAPI(host + "d/" + code + "?depth=2").then(res => {
                        renderData(res.wards, "ward");
                        document.querySelector("#ward").disabled = false;
                    });
                } else {
                    document.querySelector("#ward").disabled = true;
                }
            });

            // 3. LOAD GIỎ HÀNG
            let cart = JSON.parse(localStorage.getItem('modtraCart')) || [];
            let totalAmount = 0;

            if (cart.length === 0) {
                Swal.fire({
                    icon: 'warning', title: 'Your cart is empty',
                    text: 'Please add some products before checking out.',
                    confirmButtonColor: '#4B6B4A'
                }).then(() => { window.location.href = 'index.php'; });
                return;
            }

            const container = document.getElementById('orderItemsContainer');
            cart.forEach((item, index) => {
                let itemTotal = item.price * item.qty;
                totalAmount += itemTotal;
                const itemDiv = document.createElement('div');
                itemDiv.className = 'cart-item';
                itemDiv.style.animationDelay = (index * 0.1) + 's';
                itemDiv.innerHTML = `
                    <img src="${item.img}" alt="${item.name}">
                    <div class="cart-item-info">
                        <div class="cart-item-title">${item.name}</div>
                        <div class="cart-item-qty">Qty: ${item.qty}</div>
                    </div>
                    <div class="cart-item-price">${itemTotal.toLocaleString('vi-VN')}đ</div>`;
                container.appendChild(itemDiv);
            });

            document.getElementById('finalTotal').innerText = totalAmount.toLocaleString('vi-VN') + 'đ';

            // 4. XỬ LÝ SUBMIT FORM
            const checkoutForm = document.getElementById('checkoutForm');
            const qrModal = document.getElementById('qrModal');
            
            checkoutForm.addEventListener('submit', function(e) {
                e.preventDefault();
                const paymentMethod = document.querySelector('input[name="paymentMethod"]:checked').value;
                if (paymentMethod === 'COD') {
                    submitOrderToDatabase('COD');
                } else if (paymentMethod === 'QR') {
                    openQRModal(totalAmount);
                }
            });

            // 5. HIỂN THỊ MÃ QR ẢO
            window.openQRModal = function(amount) {
                const BANK_ID = "TCB"; 
                const ACCOUNT_NO = "19073943453010"; 
                const ACCOUNT_NAME = "TRAN KHANH DUNG"; 
                const MEMO = "Thanh toan don hang Modtra"; 

                const qrUrl = `https://img.vietqr.io/image/${BANK_ID}-${ACCOUNT_NO}-compact2.png?amount=${amount}&addInfo=${encodeURIComponent(MEMO)}&accountName=${encodeURIComponent(ACCOUNT_NAME)}`;
                
                document.getElementById('qrCodeImage').src = qrUrl;
                document.getElementById('qrDisplayAmount').innerText = amount.toLocaleString('vi-VN') + ' VND';
                
                qrModal.style.display = 'flex';
                document.getElementById('qrActions').style.display = 'block';
                document.getElementById('paymentProcessing').style.display = 'none';
            };

            window.closeQRModal = function() { qrModal.style.display = 'none'; };

            // 6. XÁC NHẬN THANH TOÁN ẢO
            document.getElementById('btnConfirmTransfer').addEventListener('click', function() {
                document.getElementById('qrActions').style.display = 'none';
                document.getElementById('paymentProcessing').style.display = 'block';

                setTimeout(() => {
                    closeQRModal(); 
                    Swal.fire({
                        icon: 'success', title: 'Payment Verified!',
                        text: 'Your transfer has been confirmed by the system.',
                        timer: 2000, showConfirmButton: false
                    }).then(() => {
                        submitOrderToDatabase('Bank Transfer (Paid)');
                    });
                }, 3000); 
            });

            // 7. GỬI DATA LÊN DATABASE (Bắt buộc phải có)
            function submitOrderToDatabase(paymentStatus) {
                const btn = document.getElementById('btnPlaceOrder');
                btn.innerText = 'Processing Order...';
                btn.disabled = true;

                const fullAddressString = `${document.getElementById('street').value}, ${document.getElementById('ward').value}, ${document.getElementById('district').value}, ${document.getElementById('province').value}`;

                // Lấy email khách hàng nếu đang đăng nhập (từ LocalStorage)
                const userEmail = localStorage.getItem('modtra_current_user') || '';

                const orderData = {
                    fullName: document.getElementById('fullName').value,
                    phone: document.getElementById('phone').value,
                    address: fullAddressString,
                    paymentMethod: paymentStatus,
                    totalAmount: totalAmount,
                    customerEmail: userEmail, // Bắn email lên DB để định danh
                    cartItems: cart
                };

               fetch('api_place_order.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(orderData)
                })
                .then(res => res.json())
                .then(data => {
                    if (data.status === 'success') {
                        localStorage.removeItem('modtraCart'); // Dọn dẹp giỏ hàng
                        
                        Swal.fire({
                            icon: 'success', title: 'Order Placed Successfully!',
                            text: 'Thank you for your purchase. Redirecting to home...',
                            timer: 2500, showConfirmButton: false
                        }).then(() => {
                            window.location.href = 'index.php'; // Trở về trang chủ
                        });
                    } else {
                        btn.innerText = 'Place Order';
                        btn.disabled = false;
                        Swal.fire('Error', data.message || 'Something went wrong.', 'error');
                    }
                })
                .catch(err => {
                    console.error(err);
                    btn.innerText = 'Place Order';
                    btn.disabled = false;
                    Swal.fire('Error', 'Failed to connect to the server.', 'error');
                });
            }
        });
    </script>
</body>
</html>