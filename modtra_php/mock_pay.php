<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ModtraPay | Secure Checkout</title>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;600;800&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Be Vietnam Pro', sans-serif; }
        body { background-color: #f4f7f6; display: flex; justify-content: center; align-items: center; min-height: 100vh; }
        .wallet-card { background: white; width: 100%; max-width: 400px; border-radius: 20px; padding: 30px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); text-align: center; }
        .brand { font-size: 24px; font-weight: 800; color: #4B6B4A; margin-bottom: 30px; }
        .amount { font-size: 36px; font-weight: 800; color: #2D3B2D; margin-bottom: 10px; }
        .details { background: #f9f9f9; padding: 15px; border-radius: 12px; margin-bottom: 30px; text-align: left; font-size: 14px; color: #555; }
        .btn-pay { background: #4B6B4A; color: white; border: none; padding: 16px; border-radius: 12px; font-size: 18px; font-weight: 700; width: 100%; cursor: pointer; transition: 0.3s; }
        .btn-pay:active { transform: scale(0.98); }
        .success-mark { display: none; color: #27AE60; font-size: 60px; margin-bottom: 20px; }
    </style>
</head>
<body>

    <div class="wallet-card" id="payScreen">
        <div class="brand">💳 ModtraPay Wallet</div>
        <p style="color: #888; margin-bottom: 5px;">Payment to Modtra Coffee</p>
        <div class="amount"><?php echo number_format($_GET['amount'] ?? 0, 0, ',', '.'); ?>đ</div>
        
        <div class="details">
            <p><strong>Order Ref:</strong> #<?php echo $_GET['txn'] ?? 'UNKNOWN'; ?></p>
            <p style="margin-top: 10px;"><strong>Status:</strong> Awaiting Payment</p>
        </div>

        <button class="btn-pay" id="btnConfirmPay">Confirm Payment</button>
    </div>

    <div class="wallet-card" id="successScreen" style="display: none;">
        <div class="success-mark">✅</div>
        <h2 style="color: #2D3B2D;">Payment Successful!</h2>
        <p style="color: #888; margin-top: 10px;">You can now look at your computer screen.</p>
    </div>

    <script>
        document.getElementById('btnConfirmPay').addEventListener('click', function() {
            this.innerText = "Processing...";
            const txn = "<?php echo $_GET['txn'] ?? ''; ?>";
            
            // Gửi tín hiệu thanh toán thành công về máy tính
            fetch(`api_payment_sync.php?action=pay&txn=${txn}`)
            .then(res => res.json())
            .then(data => {
                if(data.status === 'success') {
                    document.getElementById('payScreen').style.display = 'none';
                    document.getElementById('successScreen').style.display = 'block';
                }
            });
        });
    </script>
</body>
</html>