<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile - Modtra</title>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Be Vietnam Pro', sans-serif; }
        body { background-color: #F9F9F4; color: #333; }

        /* BASIC HEADER (Allows quick return to home page) */
        header { background-color: #fff; padding: 20px 40px; box-shadow: 0 4px 15px rgba(0,0,0,0.03); display: flex; justify-content: space-between; align-items: center; }
        .logo { font-size: 24px; font-weight: 700; color: #4B6B4A; text-decoration: none; }
        .back-home { color: #8C8C8C; text-decoration: none; font-weight: 600; font-size: 15px; transition: 0.3s; }
        .back-home:hover { color: #4B6B4A; }

        /* PROFILE LAYOUT */
        .profile-container { max-width: 1000px; margin: 50px auto; padding: 0 20px; display: flex; gap: 40px; align-items: flex-start; }

        /* CỘT TRÁI: SIDEBAR MENU */
        .profile-sidebar { background: #fff; width: 280px; border-radius: 24px; padding: 30px 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.03); opacity: 0; transform: translateX(-20px); transition: all 0.6s ease; }
        .profile-sidebar.visible { opacity: 1; transform: translateX(0); }
        .user-brief { text-align: center; margin-bottom: 30px; border-bottom: 1px solid #E8EBE4; padding-bottom: 20px; }
        .avatar-circle { width: 80px; height: 80px; background-color: #D3E7CE; color: #4B6B4A; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 32px; font-weight: 700; margin: 0 auto 15px auto; }
        .user-brief h3 { font-size: 18px; color: #2D3B2D; margin-bottom: 5px; }
        .user-brief p { font-size: 13px; color: #8C8C8C; }

        .sidebar-menu { display: flex; flex-direction: column; gap: 10px; }
        .menu-item { display: flex; align-items: center; gap: 12px; padding: 14px 20px; text-decoration: none; color: #666; font-weight: 600; border-radius: 12px; transition: 0.3s; }
        .menu-item svg { width: 20px; height: 20px; }
        .menu-item:hover { background-color: #F9F9F4; color: #4B6B4A; transform: translateX(3px); }
        .menu-item.active { background-color: #4B6B4A; color: #fff; }

        /* RIGHT COLUMN: CONTENT FORM */
        .profile-content { flex: 1; background: #fff; border-radius: 24px; padding: 40px; box-shadow: 0 10px 30px rgba(0,0,0,0.03); opacity: 0; transform: translateY(20px); transition: all 0.6s ease; }
        .profile-content.visible { opacity: 1; transform: translateY(0); }
        .content-header { margin-bottom: 30px; }
        .content-header h2 { font-size: 24px; color: #2D3B2D; margin-bottom: 8px; background: linear-gradient(120deg, #4B6B4A, #0E9CCA); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
        .content-header p { color: #8C8C8C; font-size: 15px; }

        /* FORM GRID */
        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 30px; }
        .form-group { display: flex; flex-direction: column; gap: 8px; }
        .form-group.full-width { grid-column: span 2; }
        .form-group label { font-size: 14px; font-weight: 600; color: #333; }
        .form-control { width: 100%; padding: 14px 20px; border: 1px solid #E8EBE4; border-radius: 12px; font-size: 15px; background-color: #F9F9F4; outline: none; transition: 0.3s; }
        .form-control:focus { border-color: #4B6B4A; background-color: #fff; }
        .form-control:disabled { background-color: #E8EBE4; cursor: not-allowed; color: #8C8C8C; }

        .btn-save { background-color: #4B6B4A; color: white; border: none; padding: 16px 32px; border-radius: 16px; font-size: 16px; font-weight: 700; cursor: pointer; transition: 0.3s; }
        .btn-save:hover { background-color: #3B5F39; }

        /* Responsive cho Mobile */
        @media (max-width: 768px) {
            .profile-container { flex-direction: column; }
            .profile-sidebar { width: 100%; }
            .form-grid { grid-template-columns: 1fr; }
            .form-group.full-width { grid-column: span 1; }
        }
        /* Address select control styling */
        select.form-control {
            appearance: none;
            background-image: url("data:image/svg+xml;charset=US-ASCII,%3Csvg%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%20width%3D%22292.4%22%20height%3D%22292.4%22%3E%3Cpath%20fill%3D%22%234B6B4A%22%20d%3D%22M287%2069.4a17.6%2017.6%200%200%200-13-5.4H18.4c-5%200-9.3%201.8-12.9%205.4A17.6%2017.6%200%200%200%200%2082.2c0%205%201.8%209.3%205.4%2012.9l128%20127.9c3.6%203.6%207.8%205.4%2012.8%205.4s9.2-1.8%2012.8-5.4L287%2095c3.5-3.5%205.4-7.8%205.4-12.8%200-5-1.9-9.2-5.5-12.8z%22%2F%3E%3C%2Fsvg%3E");
            background-repeat: no-repeat;
            background-position: right 15px top 50%;
            background-size: 12px auto;
            cursor: pointer;
        }
        select.form-control:disabled {
            background-color: #E8EBE4;
            cursor: not-allowed;
            color: #8C8C8C;
        }
        /* Smooth page transition effect */
        body {
            animation: fadeInPage 0.8s ease-in-out;
        }

        @keyframes fadeInPage {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
</head>
<body>

    <header>
        <a href="index.php" class="logo">Modtra</a>
        <a href="index.php" class="back-home">← Back to Store</a>
    </header>

    <div class="profile-container">
        <aside class="profile-sidebar">
            <div class="user-brief">
                <div class="avatar-circle" id="userInitial">K</div>
                <h3 id="displayFullName">Customer</h3>
                <p id="displayEmail">Loading...</p>
            </div>
            
            <nav class="sidebar-menu">
                <a href="profile.php" class="menu-item active">
                    <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                    My Profile
                </a>
                <a href="orders.php" class="menu-item">
                    <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M21 16V8a2 2 0 00-1-1.73l-7-4a2 2 0 00-2 0l-7 4A2 2 0 003 8v8a2 2 0 001 1.73l7 4a2 2 0 002 0l7-4A2 2 0 0021 16z"></path><polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline><line x1="12" y1="22.08" x2="12" y2="12"></line></svg>
                    My Orders
                </a>
                <a href="#" class="menu-item" style="color: #E74C3C; margin-top: 20px;" id="btnLogoutProfile">
                    <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4"></path><polyline points="16 17 21 12 16 7"></polyline><line x1="21" y1="12" x2="9" y2="12"></line></svg>
                    Log out
                </a>
            </nav>
        </aside>

        <main class="profile-content">
            <div class="content-header">
                <h2>My Profile</h2>
                <p>Manage your account information and privacy settings</p>
            </div>

            <form id="profileForm">
                <div class="form-grid">
                    <div class="form-group">
                        <label>Full Name</label>
                        <input type="text" id="fullName" class="form-control" placeholder="Enter your full name..." required>
                    </div>
                    <div class="form-group">
                        <label>Email (unchangeable)</label>
                        <input type="email" id="emailAdd" class="form-control" disabled>
                    </div>

                    <div class="form-group">
                        <label>Phone Number</label>
                        <input type="tel" id="phone" class="form-control" placeholder="e.g., +84 387 823 514" required>
                    </div>
                    <div class="form-group">
                        <label>Date of Birth</label>
                        <input type="date" id="dob" class="form-control">
                    </div>

                    <div class="form-group full-width">
                    
                        <div class="form-group full-width">
                        <label>Default Delivery Address</label>
                        
                        <div style="display: flex; gap: 10px; margin-bottom: 12px;">
                            <select id="province" class="form-control" required>
                                <option value="">Select Province/City</option>
                            </select>
                            
                            <select id="district" class="form-control" required disabled>
                                <option value="">Select District</option>
                            </select>
                            
                            <select id="ward" class="form-control" required disabled>
                                <option value="">Select Ward</option>
                            </select>
                        </div>

                        <input type="text" id="street" class="form-control" placeholder="House No, Street, Alley..." required>
                    </div>
                    </div>
                </div>

                <button type="submit" class="btn-save">Save Changes</button>
            </form>
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
   <script>
        document.addEventListener('DOMContentLoaded', async function() {
            // Hiệu ứng xuất hiện
            document.querySelector('.profile-sidebar').classList.add('visible');
            document.querySelector('.profile-content').classList.add('visible');

            // 1. KIỂM TRA ĐĂNG NHẬP
            const loggedInUser = localStorage.getItem('modtra_current_user');
            if (!loggedInUser) {
                window.location.href = 'index.php';
                return;
            }

            document.getElementById('emailAdd').value = loggedInUser;
            document.getElementById('displayEmail').innerText = loggedInUser;
            document.getElementById('userInitial').innerText = loggedInUser.charAt(0).toUpperCase();

            // ==========================================
            // HÀM GỌI API ĐỊA CHỈ (ASYNC/AWAIT CHUẨN)
            // ==========================================
            const host = "https://provinces.open-api.vn/api/";
            const provinceSel = document.getElementById('province');
            const districtSel = document.getElementById('district');
            const wardSel = document.getElementById('ward');

            async function loadProvinces() {
                const res = await fetch(`${host}?depth=1`);
                const data = await res.json();
                let options = '<option value="">Select Province/City</option>';
                data.forEach(item => { options += `<option value="${item.code}">${item.name}</option>`; });
                provinceSel.innerHTML = options;
            }

            async function loadDistricts(provinceCode) {
                const res = await fetch(`${host}p/${provinceCode}?depth=2`);
                const data = await res.json();
                let options = '<option value="">Select District</option>';
                data.districts.forEach(item => { options += `<option value="${item.code}">${item.name}</option>`; });
                districtSel.innerHTML = options;
                districtSel.disabled = false;
            }

            async function loadWards(districtCode) {
                const res = await fetch(`${host}d/${districtCode}?depth=2`);
                const data = await res.json();
                let options = '<option value="">Select Ward</option>';
                data.wards.forEach(item => { options += `<option value="${item.code}">${item.name}</option>`; });
                wardSel.innerHTML = options;
                wardSel.disabled = false;
            }

            // ==========================================
            // LẤY DỮ LIỆU TỪ DATABASE & PHỤC HỒI FORM
            // ==========================================
            try {
                // Tải danh sách tỉnh thành trước
                await loadProvinces();

                // Gọi Database lấy thông tin
                const response = await fetch(`api_profile.php?email=${loggedInUser}`);
                const db = await response.json();

                if (db.status === 'success' && db.data) {
                    const savedData = db.data;
                    
                    if (savedData.full_name) {
                        document.getElementById('fullName').value = savedData.full_name;
                        document.getElementById('displayFullName').innerText = savedData.full_name;
                    }
                    if (savedData.phone) document.getElementById('phone').value = savedData.phone;
                    if (savedData.dob) document.getElementById('dob').value = savedData.dob;
                    if (savedData.street) document.getElementById('street').value = savedData.street;

                    // Phục hồi tuần tự Địa chỉ tránh lỗi giật lag
                    if (savedData.province) {
                        provinceSel.value = savedData.province;
                        await loadDistricts(savedData.province);
                        
                        if (savedData.district) {
                            districtSel.value = savedData.district;
                            await loadWards(savedData.district);
                            
                            if (savedData.ward) {
                                wardSel.value = savedData.ward;
                            }
                        }
                    }
                }
            } catch (error) {
                console.error("Failed to load profile data:", error);
            }

            // Xử lý sự kiện khi User chọn đổi địa chỉ
            provinceSel.addEventListener('change', async function() {
                districtSel.innerHTML = '<option value="">Select District</option>';
                wardSel.innerHTML = '<option value="">Select Ward</option>';
                wardSel.disabled = true; districtSel.disabled = true;
                if(this.value) await loadDistricts(this.value);
            });

            districtSel.addEventListener('change', async function() {
                wardSel.innerHTML = '<option value="">Select Ward</option>';
                wardSel.disabled = true;
                if(this.value) await loadWards(this.value);
            });

            // ==========================================
            // LƯU DỮ LIỆU VÀO DATABASE KHI BẤM SAVE
            // ==========================================
            document.getElementById('profileForm').addEventListener('submit', function(e) {
                e.preventDefault();
                const btnSave = document.querySelector('.btn-save');
                btnSave.innerText = 'Saving...';
                btnSave.disabled = true;

                const profileData = {
                    email: loggedInUser,
                    fullName: document.getElementById('fullName').value,
                    phone: document.getElementById('phone').value,
                    dob: document.getElementById('dob').value,
                    street: document.getElementById('street').value,
                    province: provinceSel.value,
                    district: districtSel.value,
                    ward: wardSel.value
                };

                // Gửi dữ liệu về Database
                fetch('api_profile.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(profileData)
                })
                .then(res => res.json())
                .then(data => {
                    btnSave.innerText = 'Save Changes';
                    btnSave.disabled = false;

                    if(data.status === 'success') {
                        document.getElementById('displayFullName').innerText = profileData.fullName;
                        Swal.fire({
                            icon: 'success', title: 'Profile Updated!',
                            text: 'Your information has been securely saved to the database.',
                            timer: 2000, showConfirmButton: false
                        });
                    } else {
                        Swal.fire('Error', data.message, 'error');
                    }
                })
                .catch(err => {
                    btnSave.innerText = 'Save Changes';
                    btnSave.disabled = false;
                    Swal.fire('Error', 'Connection failed.', 'error');
                });
            });

            // Đăng xuất
            document.getElementById('btnLogoutProfile').addEventListener('click', function(e) {
                e.preventDefault();
                localStorage.removeItem('modtra_current_user');
                window.location.href = 'index.php';
            });
        });
    </script>
</body>
</html>