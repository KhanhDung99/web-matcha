<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hồ sơ Quản trị viên - Modtra Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700&display=swap"
        rel="stylesheet">
    <style>
        /* --- DÙNG CHUNG CSS VỚI TRANG DASHBOARD --- */
        :root {
            --primary: #4B6B4A;
            --bg-body: #F9F9F4;
            --bg-card: #FFFFFF;
            --text-main: #2D2D2D;
            --text-gray: #8C8C8C;
            --border: #E8EBE4;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Be Vietnam Pro', sans-serif;
        }

        body {
            display: flex;
            height: 100vh;
            background-color: var(--bg-body);
            color: var(--text-main);
        }

        /* Sidebar */
        .sidebar {
            width: 250px;
            background-color: var(--bg-card);
            border-right: 1px solid var(--border);
            display: flex;
            flex-direction: column;
            padding: 30px 20px;
        }

        .logo {
            font-size: 24px;
            font-weight: 700;
            color: var(--primary);
            text-decoration: none;
            margin-bottom: 40px;
            text-align: center;
        }

        .nav-menu {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 10px;
            flex-grow: 1;
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 12px 20px;
            color: var(--text-gray);
            text-decoration: none;
            font-weight: 600;
            font-size: 15px;
            border-radius: 12px;
            transition: 0.3s;
        }

        .nav-item:hover,
        .nav-item.active {
            background-color: #F0F3EF;
            color: var(--primary);
        }

        /* Main Content */
        .main-content {
            flex-grow: 1;
            padding: 40px;
            overflow-y: auto;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 40px;
        }

        .header h1 {
            font-size: 28px;
            font-weight: 700;
        }

        /* Layout Hồ sơ */
        .profile-container {
            display: flex;
            gap: 30px;
            align-items: flex-start;
        }

        .profile-card {
            background-color: var(--bg-card);
            border-radius: 16px;
            padding: 30px;
            border: 1px solid var(--border);
            text-align: center;
            flex: 1;
        }

        .profile-avatar {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            margin-bottom: 20px;
            border: 4px solid var(--border);
        }

        .profile-card h3 {
            font-size: 20px;
            color: var(--text-main);
            margin-bottom: 5px;
        }

        .profile-card p {
            color: var(--text-gray);
            font-size: 14px;
            margin-bottom: 20px;
        }

        .badge-role {
            background-color: #F0F3EF;
            color: var(--primary);
            padding: 6px 15px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
            display: inline-block;
        }

        .settings-card {
            background-color: var(--bg-card);
            border-radius: 16px;
            padding: 30px;
            border: 1px solid var(--border);
            flex: 2;
        }

        .settings-card h2 {
            font-size: 18px;
            margin-bottom: 25px;
            border-bottom: 1px solid var(--border);
            padding-bottom: 15px;
        }

        .form-group {
            margin-bottom: 20px;
            text-align: left;
        }

        .form-group label {
            display: block;
            font-size: 14px;
            font-weight: 600;
            color: var(--text-main);
            margin-bottom: 8px;
        }

        .form-control {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid var(--border);
            border-radius: 10px;
            font-size: 14px;
            background-color: var(--bg-body);
            outline: none;
            transition: 0.3s;
        }

        .form-control:focus {
            border-color: var(--primary);
            background-color: #fff;
        }

        .form-control:disabled {
            background-color: #E8EBE4;
            color: var(--text-gray);
            cursor: not-allowed;
        }

        .btn-save {
            background-color: var(--primary);
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 10px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.3s;
            margin-top: 10px;
        }

        .btn-save:hover {
            background-color: #3B5F39;
        }

        /* CSS CHO HIỆU ỨNG THAY ĐỔI ẢNH */
        .avatar-wrapper {
            position: relative;
            display: inline-block;
            cursor: pointer;
            margin-bottom: 20px;
            border-radius: 50%;
        }

        .avatar-wrapper .profile-avatar {
            margin-bottom: 0;
            /* Xóa margin cũ vì đã chuyển sang wrapper */
            display: block;
        }

        .avatar-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            font-weight: 600;
            opacity: 0;
            /* Mặc định ẩn đi */
            transition: opacity 0.3s ease;
            border: 4px solid transparent;
            /* Khớp với viền avatar */
        }

        .avatar-wrapper:hover .avatar-overlay {
            opacity: 1;
            /* Hiện lên khi di chuột vào */
        }
    </style>
</head>

<body>

    <aside class="sidebar">
        <a href="#" class="logo">Modtra Admin</a>
        <ul class="nav-menu">
            <li><a href="admin-dashboard.php" class="nav-item">📦 Sản phẩm</a></li>
            <li><a href="admin-orders.php" class="nav-item">🛒 Đơn hàng</a></li>
            <li><a href="admin-profile.php" class="nav-item active">👤 Hồ sơ</a></li>
            <li><a href="#" class="nav-item" id="btnLogout">🚪 Đăng xuất</a></li>
        </ul>
    </aside>

    <main class="main-content">

        <div class="header">
            <h1>Hồ sơ Quản trị viên</h1>
        </div>

        <div class="profile-container">
            <div class="profile-card">
                <div class="avatar-wrapper" title="Bấm để thay đổi ảnh">
                    <img src="https://images.unsplash.com/photo-1535713875002-d1d0cf377fde?q=80&w=200&auto=format&fit=crop"
                        alt="Admin Avatar" class="profile-avatar" id="adminAvatarImg">
                    <div class="avatar-overlay">
                        <span>📷 Thay ảnh</span>
                    </div>
                    <input type="file" id="avatarUpload" accept="image/png, image/jpeg, image/jpg"
                        style="display: none;">
                </div>
                <h3 id="adminDisplayName">Quản trị viên Modtra</h3>
                <p>admin@modtra.com</p>
                <span class="badge-role">Super Admin</span>
            </div>

            <div class="settings-card">
                <h2>Cập nhật thông tin</h2>
                <form id="profileForm">
                    <div class="form-group">
                        <label>Tên hiển thị</label>

                        <input type="text" id="inputDisplayName" class="form-control" value="Quản trị viên Modtra"
                            required>

                    </div>
                    <div class="form-group">
                        <label>Email đăng nhập (Không thể thay đổi)</label>
                        <input type="email" class="form-control" value="admin@modtra.com" disabled>
                    </div>
                    <button type="submit" class="btn-save">Lưu thay đổi</button>
                </form>

                <h2 style="margin-top: 40px;">Đổi mật khẩu</h2>
                <form id="passwordForm">
                    <div class="form-group">
                        <label>Mật khẩu hiện tại</label>
                        <input type="password" class="form-control" placeholder="Nhập mật khẩu cũ" required>
                    </div>
                    <div class="form-group">
                        <label>Mật khẩu mới</label>
                        <input type="password" class="form-control" placeholder="Nhập mật khẩu mới" required>
                    </div>
                    <div class="form-group">
                        <label>Xác nhận mật khẩu mới</label>
                        <input type="password" class="form-control" placeholder="Nhập lại mật khẩu mới" required>
                    </div>
                    <button type="submit" class="btn-save">Cập nhật mật khẩu</button>
                </form>
            </div>
        </div>

    </main>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // --- XỬ LÝ ĐỔI ẢNH ĐẠI DIỆN ---
            const avatarWrapper = document.querySelector('.avatar-wrapper');
            const avatarUpload = document.getElementById('avatarUpload');
            const avatarImg = document.getElementById('adminAvatarImg');

            // 1. Kiểm tra xem trước đó có lưu ảnh nào chưa, nếu có thì load lên
            const savedAvatar = localStorage.getItem('modtraAdminAvatar');
            if (savedAvatar) {
                avatarImg.src = savedAvatar;
            }

            // 2. Bấm vào hình ảnh -> Kích hoạt thẻ input file bị ẩn
            avatarWrapper.addEventListener('click', () => {
                avatarUpload.click();
            });

            // 3. Xử lý khi người dùng chọn xong 1 file ảnh
            avatarUpload.addEventListener('change', function (e) {
                const file = e.target.files[0];

                if (file) {
                    // Dùng FileReader để chuyển file ảnh thành chuỗi Base64
                    const reader = new FileReader();

                    reader.onload = function (event) {
                        const base64Image = event.target.result;

                        // Đổi src của ảnh trên màn hình
                        avatarImg.src = base64Image;

                        // Lưu chuỗi đó vào LocalStorage
                        localStorage.setItem('modtraAdminAvatar', base64Image);

                        // Thông báo thành công mượt mà
                        Swal.fire({
                            toast: true,
                            position: 'top-end',
                            icon: 'success',
                            title: 'Đã cập nhật ảnh đại diện!',
                            showConfirmButton: false,
                            timer: 2000
                        });
                    };

                    // Tiến hành đọc file
                    reader.readAsDataURL(file);
                }
            });

            // --- 1. XỬ LÝ FORM CẬP NHẬT TÊN HIỂN THỊ ---
            const displayNameEl = document.getElementById('adminDisplayName');
            const inputDisplayName = document.getElementById('inputDisplayName');

            // A. Khi vừa mở trang: Kiểm tra xem có tên nào lưu trước đó chưa
            const savedName = localStorage.getItem('modtraAdminName');
            if (savedName) {
                displayNameEl.innerText = savedName; // Đổi chữ ở cột trái
                inputDisplayName.value = savedName;  // Điền sẵn vào ô input
            }

            // B. Khi bấm nút "Lưu thay đổi"
            document.getElementById('profileForm').addEventListener('submit', function (e) {
                e.preventDefault(); // Ngăn load lại trang

                // Lấy cái tên mới mà bạn vừa gõ
                const newName = inputDisplayName.value;

                // 1. Lưu ngay vào bộ nhớ trình duyệt
                localStorage.setItem('modtraAdminName', newName);

                // 2. Cập nhật ngay lập tức lên thẻ <h3> ở cột trái
                displayNameEl.innerText = newName;

                // 3. Hiện thông báo mượt mà
                Swal.fire({
                    title: 'Đã lưu!',
                    text: 'Tên hiển thị của bạn đã được cập nhật thành công.',
                    icon: 'success',
                    confirmButtonColor: '#4B6B4A',
                    timer: 2000,
                    showConfirmButton: false
                });
            });

            // 2. Xử lý form đổi mật khẩu
            document.getElementById('passwordForm').addEventListener('submit', function (e) {
                e.preventDefault();

                // Giả lập kiểm tra 2 ô mật khẩu mới có khớp nhau không
                const inputs = this.querySelectorAll('input[type="password"]');
                const newPass = inputs[1].value;
                const confirmPass = inputs[2].value;

                if (newPass !== confirmPass) {
                    Swal.fire({
                        title: 'Lỗi!',
                        text: 'Mật khẩu xác nhận không khớp. Vui lòng thử lại.',
                        icon: 'error',
                        confirmButtonColor: '#E74C3C'
                    });
                    return;
                }

                Swal.fire({
                    title: 'Thành công!',
                    text: 'Mật khẩu của bạn đã được thay đổi an toàn.',
                    icon: 'success',
                    confirmButtonColor: '#4B6B4A',
                    timer: 2000,
                    showConfirmButton: false
                });

                this.reset(); // Xóa trắng form sau khi đổi xong
            });

            // 3. Nút Đăng xuất
            document.getElementById('btnLogout').addEventListener('click', function (e) {
                e.preventDefault();
                Swal.fire({
                    title: 'Đăng xuất?',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#4B6B4A',
                    confirmButtonText: 'Đăng xuất',
                    cancelButtonText: 'Hủy'
                }).then((result) => {
                    if (result.isConfirmed) {
                        localStorage.removeItem('isAdminLoggedIn');
                        window.location.href = 'admin-login.html';
                    }
                });
            });

        });
    </script>
</body>

</html>