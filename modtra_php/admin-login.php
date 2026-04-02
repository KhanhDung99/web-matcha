<?php
session_start();
include 'connect.php'; // Connect to database
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập Quản trị - Modtra</title>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Be Vietnam Pro', sans-serif; }
        body { background-color: #2D3B2D; display: flex; align-items: center; justify-content: center; min-height: 100vh; }
        .login-card { background-color: #FFFFFF; width: 100%; max-width: 420px; padding: 50px 40px; border-radius: 30px; box-shadow: 0 20px 60px rgba(0,0,0,0.3); text-align: center; }
        .logo { font-size: 32px; font-weight: 700; color: #4B6B4A; margin-bottom: 10px; text-decoration: none; display: inline-block; }
        .subtitle { font-size: 15px; color: #8C8C8C; margin-bottom: 30px; line-height: 1.5; }
        
        .form-group { margin-bottom: 25px; text-align: left; }
        .form-group label { display: block; font-size: 14px; font-weight: 600; color: #333333; margin-bottom: 8px; }
        .form-control { width: 100%; padding: 15px 20px; border: 1px solid #E8EBE4; border-radius: 16px; font-size: 15px; background-color: #F9F9F4; transition: all 0.3s ease; }
        .form-control:focus { outline: none; border-color: #4B6B4A; background-color: #FFFFFF; }
        
        .btn-login { width: 100%; background-color: #4B6B4A; color: white; border: none; padding: 16px; border-radius: 16px; font-size: 16px; font-weight: 700; cursor: pointer; transition: 0.3s ease; }
        .btn-login:hover { background-color: #3B5F39; }
        .btn-login:disabled { background-color: #A9BCA8; cursor: not-allowed; }
        
        .forgot-password { display: block; text-align: right; font-size: 13px; color: #4B6B4A; margin-bottom: 20px; text-decoration: none; cursor: pointer; font-weight: 600; }
        .back-to-home { display: block; margin-top: 25px; color: #8C8C8C; text-decoration: none; font-size: 14px; transition: color 0.3s; }
        
        /* --- NEW OTP STYLES --- */
        #step2 { display: none; } /* Hidden by default */
        .otp-inputs { display: flex; justify-content: space-between; gap: 8px; margin-bottom: 25px; }
        .otp-box { width: 45px; height: 55px; text-align: center; font-size: 24px; font-weight: bold; border: 1px solid #E8EBE4; border-radius: 12px; background-color: #F9F9F4; transition: 0.3s; }
        .otp-box:focus { border-color: #4B6B4A; background-color: #FFF; outline: none; }
        
        .btn-resend { background: none; border: none; color: #4B6B4A; font-weight: 600; font-size: 14px; cursor: pointer; margin-top: 20px; text-decoration: underline; }
        .btn-resend:disabled { color: #8C8C8C; cursor: not-allowed; text-decoration: none; }
    </style>
</head>
<body>

    <div class="login-card">
        <a href="index.php" class="logo">Modtra</a>
        
        <div id="step1">
            <p class="subtitle">Two-Factor Authentication (2FA)<br>Security System</p>
            <form id="adminLoginForm">
                <div class="form-group">
                    <label for="adminEmail">Admin Email</label>
                    <input type="email" id="adminEmail" name="email" class="form-control" autocomplete="email" placeholder="Enter admin email..." required>
                </div>
                <div class="form-group">
                    <label for="adminPassword">Password</label>
                    <input type="password" id="adminPassword" name="password" class="form-control" autocomplete="current-password" placeholder="••••••••" required>
                </div>
                <a class="forgot-password" id="btnForgotPass">Forgot password?</a>
                <button type="submit" class="btn-login" id="btnAuth">Secure Login</button>
            </form>
        </div>

        <div id="step2">
            <p class="subtitle" id="otpSubtitle">We sent a 6-digit code to your email. Enter it below to verify your identity.</p>
            <form id="otpForm">
               <div class="otp-inputs" id="otpContainer">
                    <input type="text" name="otp1" aria-label="OTP Digit 1" class="otp-box" maxlength="1" required autofocus>
                    <input type="text" name="otp2" aria-label="OTP Digit 2" class="otp-box" maxlength="1" required>
                    <input type="text" name="otp3" aria-label="OTP Digit 3" class="otp-box" maxlength="1" required>
                    <input type="text" name="otp4" aria-label="OTP Digit 4" class="otp-box" maxlength="1" required>
                    <input type="text" name="otp5" aria-label="OTP Digit 5" class="otp-box" maxlength="1" required>
                    <input type="text" name="otp6" aria-label="OTP Digit 6" class="otp-box" maxlength="1" required>
                </div>
                <button type="submit" class="btn-login" id="btnVerify">Verify & Access</button>
            </form>
            <button type="button" class="btn-resend" id="btnResend" disabled>Resend Code (60s)</button>
        </div>

        <a href="index.php" class="back-to-home">← Back to Store</a>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/@emailjs/browser@3/dist/email.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            
            // 1. INITIALIZE EMAILJS
            emailjs.init("rjz4hZ1-ywK25t-J2"); // Your Public Key

            const step1 = document.getElementById('step1');
            const step2 = document.getElementById('step2');
            let currentAdminEmail = '';
            let currentAdminPass = ''; // Temporary hold for resend logic

            // --- OTP Input Auto-Tab Logic ---
            const otpBoxes = document.querySelectorAll('.otp-box');
            otpBoxes.forEach((box, index) => {
                box.addEventListener('input', (e) => {
                    if (e.target.value.length === 1 && index < 5) otpBoxes[index + 1].focus();
                });
                box.addEventListener('keydown', (e) => {
                    if (e.key === 'Backspace' && !e.target.value && index > 0) otpBoxes[index - 1].focus();
                });
            });

            // --- 60-Second Timer Logic ---
            let timerInterval;
            function startResendTimer() {
                const btnResend = document.getElementById('btnResend');
                let timeLeft = 60;
                btnResend.disabled = true;
                
                clearInterval(timerInterval);
                timerInterval = setInterval(() => {
                    timeLeft--;
                    btnResend.innerText = `Resend Code (${timeLeft}s)`;
                    if (timeLeft <= 0) {
                        clearInterval(timerInterval);
                        btnResend.innerText = "Resend Code Now";
                        btnResend.disabled = false;
                    }
                }, 1000);
            }

            // ==========================================
            // STEP 1: REQUEST OTP (Verify DB & Send Email)
            // ==========================================
            document.getElementById('adminLoginForm').addEventListener('submit', function(e) {
                e.preventDefault();
                
                currentAdminEmail = document.getElementById('adminEmail').value.trim();
                currentAdminPass = document.getElementById('adminPassword').value;
                const btnAuth = document.getElementById('btnAuth');
                
                btnAuth.innerText = 'Verifying Credentials...';
                btnAuth.disabled = true;

                // Call our secure Backend API to verify credentials and check lock status
                fetch('api_admin_auth.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ action: 'request_otp', email: currentAdminEmail, password: currentAdminPass })
                })
                .then(res => res.json())
                .then(data => {
                    btnAuth.innerText = 'Secure Login';
                    btnAuth.disabled = false;

                    if (data.status === 'success') {
                        // DB is happy. Now we use EmailJS to send the generated OTP!
                        sendLoginOTP(currentAdminEmail, data.dev_otp);
                    } else {
                        // Handle errors (e.g., Wrong password, or Account Locked)
                        Swal.fire({ title: 'Access Denied', text: data.message, icon: 'error', confirmButtonColor: '#E74C3C' });
                    }
                })
                .catch(err => {
                    btnAuth.innerText = 'Secure Login';
                    btnAuth.disabled = false;
                    Swal.fire('Error', 'Could not connect to the database server.', 'error');
                });
            });

            // Function to dispatch email via EmailJS
            function sendLoginOTP(email, generatedOTP) {
                Swal.fire({
                    title: 'Sending Secure Code...',
                    allowOutsideClick: false,
                    didOpen: () => { Swal.showLoading(); }
                });

                emailjs.send("service_tl6pkcc", "template_nwz3tld", {
                    to_email: email,
                    passcode: generatedOTP,
                    time: new Date(new Date().getTime() + 15 * 60000).toLocaleTimeString('en-US')
                }).then(() => {
                    Swal.close();
                    
                    // Hide Step 1, Show Step 2
                    step1.style.display = 'none';
                    step2.style.display = 'block';
                    document.getElementById('otpSubtitle').innerHTML = `We sent a 6-digit code to <strong>${email}</strong>.`;
                    
                    startResendTimer(); // Start the 60s countdown
                    otpBoxes[0].focus(); // Auto focus first box
                    
                    console.log("DEV MODE OTP:", generatedOTP); // For local testing
                }).catch((err) => {
                    console.error("EmailJS Error:", err);
                    Swal.fire('Error', 'Failed to send verification code. Check your internet or EmailJS quota.', 'error');
                });
            }

            // ==========================================
            // STEP 2: VERIFY OTP (Check 5 attempts logic)
            // ==========================================
            document.getElementById('otpForm').addEventListener('submit', function(e) {
                e.preventDefault();
                let otpCode = '';
                otpBoxes.forEach(box => otpCode += box.value);
                const btnVerify = document.getElementById('btnVerify');

                btnVerify.innerText = "Checking...";
                btnVerify.disabled = true;

                // Send OTP to backend to verify and track attempts
                fetch('api_admin_auth.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ action: 'verify_otp', email: currentAdminEmail, otp: otpCode })
                })
                .then(res => res.json())
                .then(data => {
                    btnVerify.innerText = "Verify & Access";
                    btnVerify.disabled = false;

                    if (data.status === 'success') {
                        // OTP Correct! Access Granted.
                        localStorage.setItem('isAdminLoggedIn', 'true');
                        window.location.href = 'admin-dashboard.php';
                    } else {
                        // OTP Incorrect! (Backend handles the attempt tracking and locking)
                        Swal.fire('Verification Failed', data.message, 'error').then(() => {
                            // If account locked, refresh page to reset UI
                            if (data.message.includes('locked')) {
                                window.location.reload();
                            }
                        });
                        
                        // Clear boxes for retry
                        otpBoxes.forEach(box => box.value = '');
                        otpBoxes[0].focus();
                    }
                });
            });

            // ==========================================
            // RESEND OTP BUTTON
            // ==========================================
            document.getElementById('btnResend').addEventListener('click', () => {
                fetch('api_admin_auth.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ action: 'request_otp', email: currentAdminEmail, password: currentAdminPass })
                })
                .then(res => res.json())
                .then(data => {
                    if (data.status === 'success') {
                        sendLoginOTP(currentAdminEmail, data.dev_otp);
                    } else {
                        Swal.fire('Error', data.message, 'error');
                    }
                });
            });

            // ==========================================
            // FORGOT PASSWORD LOGIC FOR ADMIN
            // ==========================================
            document.getElementById('btnForgotPass').addEventListener('click', async function() {
                
                // Lấy email nếu admin đã gõ sẵn vào ô đăng nhập
                const currentTypedEmail = document.getElementById('adminEmail').value.trim();

                const { value: email } = await Swal.fire({
                    title: 'Admin Password Reset',
                    input: 'email',
                    inputValue: currentTypedEmail, 
                    inputLabel: 'Enter your Admin email address',
                    inputPlaceholder: 'admin@modtra.com',
                    showCancelButton: true,
                    confirmButtonColor: '#4B6B4A'
                });

                if (!email) return;

                Swal.fire({ title: 'Verifying Admin...', allowOutsideClick: false, didOpen: () => { Swal.showLoading(); } });

                try {
                    // Yêu cầu Backend tạo OTP
                    const response = await fetch('api_admin_auth.php', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({ action: 'request_reset', email: email })
                    });
                    const data = await response.json();

                    if (data.status === 'error') {
                        Swal.fire('Error', data.message, 'error');
                        return;
                    }

                    // Gọi EmailJS để gửi mã
                    if (data.dev_otp) {
                        Swal.fire({ title: 'Sending Secure Code...', allowOutsideClick: false, didOpen: () => { Swal.showLoading(); } });
                        
                        await emailjs.send("service_tl6pkcc", "template_nwz3tld", {
                            to_email: email,
                            passcode: data.dev_otp,
                            time: new Date(new Date().getTime() + 10 * 60000).toLocaleTimeString('en-US')
                        });
                        console.log("ADMIN DEV OTP:", data.dev_otp); 
                    }

                    // Popup nhập OTP và Mật khẩu mới (chuẩn regex)
                    const { value: formValues } = await Swal.fire({
                        title: 'Check your email',
                        html: `
                            <p style="font-size: 14px; margin-bottom: 15px;">We sent a 6-digit code to <strong>${email}</strong>.</p>
                            <input id="swal-otp" class="swal2-input" placeholder="Enter 6-digit OTP" maxlength="6" style="text-align: center; letter-spacing: 5px; font-weight: bold; font-size: 20px;">
                            <input id="swal-new-pass" type="password" class="swal2-input" placeholder="Create New Admin Password" style="margin-top: 10px;">
                            <p style="font-size: 12px; color: #888; margin-top: 10px; text-align: left;">* Must start with a Capital letter, include 1 number, 1 special char (@#!$%*), and be 8+ chars long.</p>
                        `,
                        focusConfirm: false,
                        showCancelButton: true,
                        confirmButtonText: 'Reset Password',
                        confirmButtonColor: '#4B6B4A',
                        preConfirm: () => {
                            const otp = document.getElementById('swal-otp').value;
                            const newPass = document.getElementById('swal-new-pass').value;
                            
                            if (!otp || otp.length !== 6) {
                                Swal.showValidationMessage('Please enter a valid 6-digit OTP.');
                                return false;
                            }
                            
                            const passwordRegex = /^[A-Z](?=.*\d)(?=.*[@#!$%*]).{7,}$/;
                            if (!passwordRegex.test(newPass)) {
                                Swal.showValidationMessage('Password does not meet the strict security requirements.');
                                return false;
                            }

                            return { otp: otp, newPass: newPass };
                        }
                    });

                    if (formValues) {
                        Swal.fire({ title: 'Resetting Password...', allowOutsideClick: false, didOpen: () => { Swal.showLoading(); } });

                        const resetRes = await fetch('api_admin_auth.php', {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json' },
                            body: JSON.stringify({ action: 'reset_password', email: email, otp: formValues.otp, newPassword: formValues.newPass })
                        });
                        const resetData = await resetRes.json();

                        if (resetData.status === 'success') {
                            Swal.fire('Success!', resetData.message, 'success').then(() => {
                                // Điền sẵn email và xóa trắng password field để đăng nhập ngay
                                document.getElementById('adminEmail').value = email;
                                document.getElementById('adminPassword').value = '';
                            });
                        } else {
                            Swal.fire('Error', resetData.message, 'error');
                        }
                    }

                } catch (error) {
                    Swal.fire('Error', 'Failed to connect to the server.', 'error');
                    console.error(error);
                }
            });
        });
    </script>
</body>
</html>