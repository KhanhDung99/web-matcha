
const modal = document.getElementById('authModal');
const userIcon = document.getElementById('userIcon');
const closeModal = document.querySelector('.close-modal');

const tabLogin = document.getElementById('tabLogin');
const tabRegister = document.getElementById('tabRegister');
const formLogin = document.getElementById('formLogin');
const formRegister = document.getElementById('formRegister');

// 1. HÀM CẬP NHẬT GIAO DIỆN ICON (KHI ĐÃ ĐĂNG NHẬP)
function setLoggedInUI() {
    userIcon.innerHTML = '<path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>';
    userIcon.setAttribute('fill', 'currentColor');
    userIcon.setAttribute('stroke', 'none');
    userIcon.style.color = '#4B6B4A';
}

// 2. KIỂM TRA TRẠNG THÁI NGAY KHI VỪA MỞ TRANG WEB
if (localStorage.getItem('isLoggedIn') === 'true') {
    setLoggedInUI();
}

// 3. XỬ LÝ KHI BẤM VÀO ICON USER
userIcon.addEventListener('click', () => {
    if (localStorage.getItem('isLoggedIn') === 'true') {
        // Sử dụng SweetAlert2 cho hộp thoại Xác nhận Đăng xuất
        Swal.fire({
            title: 'Đăng xuất?',
            text: "Bạn có chắc chắn muốn đăng xuất tài khoản không?",
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#4B6B4A', // Màu xanh Modtra
            cancelButtonColor: '#8C8C8C',  // Màu xám
            confirmButtonText: 'Đăng xuất',
            cancelButtonText: 'Hủy'
        }).then((result) => {
            if (result.isConfirmed) {
                localStorage.removeItem('isLoggedIn'); // Xóa trạng thái
                window.location.reload(); // Tải lại trang
            }
        });
    } else {
        modal.style.display = 'flex';
    }
});
// 4. ĐÓNG MODAL
closeModal.addEventListener('click', () => { modal.style.display = 'none'; });
window.addEventListener('click', (e) => { if (e.target === modal) modal.style.display = 'none'; });

// 5. CHUYỂN ĐỔI TAB ĐĂNG KÝ / ĐĂNG NHẬP
tabRegister.addEventListener('click', () => {
    tabRegister.classList.add('active'); tabLogin.classList.remove('active');
    formRegister.classList.add('active-form'); formLogin.classList.remove('active-form');
});

tabLogin.addEventListener('click', () => {
    tabLogin.classList.add('active'); tabRegister.classList.remove('active');
    formLogin.classList.add('active-form'); formRegister.classList.remove('active-form');
});

// 6. XỬ LÝ NÚT ĐĂNG KÝ
formRegister.addEventListener('submit', function (e) {
    e.preventDefault();
    const registeredEmail = formRegister.querySelector('input[type="email"]').value;
    // Thông báo Đăng ký thành công bằng SweetAlert2
    Swal.fire({
        title: 'Thành công!',
        text: 'Đăng ký tài khoản thành công! Vui lòng đăng nhập để tiếp tục.',
        icon: 'success',
        confirmButtonColor: '#4B6B4A'
    });

    // Chuyển sang tab đăng nhập và điền sẵn email
    tabLogin.click();
    formLogin.querySelector('input[type="email"]').value = registeredEmail;
    formLogin.querySelector('input[type="password"]').focus();
    formRegister.reset();
});

// 7. XỬ LÝ NÚT ĐĂNG NHẬP
formLogin.addEventListener('submit', function (e) {
    e.preventDefault();

    // Lưu cờ "Đã đăng nhập" vào bộ nhớ trình duyệt
    localStorage.setItem('isLoggedIn', 'true');

    setLoggedInUI();
    modal.style.display = 'none';
    // Thông báo Đăng nhập thành công bằng SweetAlert2
    Swal.fire({
        title: 'Xin chào!',
        text: 'Đăng nhập thành công! Chào mừng bạn đến với Modtra.',
        icon: 'success',
        confirmButtonColor: '#4B6B4A',
        timer: 2000, // Tự động đóng sau 2 giây
        showConfirmButton: false // Ẩn nút OK cho mượt
    });
    formLogin.reset();
});

const searchOverlay = document.getElementById('searchModalOverlay');
const searchIcon = document.getElementById('searchIcon');
const closeSearch = document.querySelector('.close-search');
const searchInput = document.getElementById('searchInput');
const searchResults = document.getElementById('searchResults');

// 2. MỞ BẢNG TÌM KIẾM
searchIcon.addEventListener('click', () => {
    searchOverlay.style.display = 'flex';
    setTimeout(() => searchInput.focus(), 100); // Tự động trỏ con trỏ chuột vào ô nhập liệu
});

// 3. ĐÓNG BẢNG TÌM KIẾM
const hideSearch = () => {
    searchOverlay.style.display = 'none';
    searchInput.value = ''; // Xóa chữ cũ
    searchResults.innerHTML = '<p class="search-hint">Gợi ý: Matcha Latte, Cold Brew, Bạc Xỉu...</p>';
};
closeSearch.addEventListener('click', hideSearch);
searchOverlay.addEventListener('click', (e) => { if (e.target === searchOverlay) hideSearch(); });

// 4. LỌC KẾT QUẢ KHI NGƯỜI DÙNG GÕ PHÍM (LIVE SEARCH)
searchInput.addEventListener('input', function () {
    const keyword = this.value.toLowerCase().trim(); // Lấy từ khóa, chuyển thành chữ thường

    // Nếu xóa hết chữ, hiển thị lại gợi ý
    if (keyword === '') {
        searchResults.innerHTML = '<p class="search-hint">Gợi ý: Matcha Latte, Cold Brew, Bạc Xỉu...</p>';
        return;
    }

    // Tìm kiếm trong mảng productsDB xem tên món có chứa từ khóa không
    const filteredProducts = productsDB.filter(product => product.name.toLowerCase().includes(keyword));

    // Nếu không tìm thấy
    if (filteredProducts.length === 0) {
        searchResults.innerHTML = '<p class="search-hint" style="color:#E74C3C;">Không tìm thấy sản phẩm nào phù hợp.</p>';
        return;
    }

    // Nếu tìm thấy, vẽ kết quả ra HTML
    let htmlResult = '';
    filteredProducts.forEach(product => {
        htmlResult += `
                    <a href="${product.link}" class="search-item">
                        <img src="${product.img}" alt="${product.name}">
                        <div class="search-item-info">
                            <h4>${product.name}</h4>
                            <p>${product.price}</p>
                        </div>
                    </a>
                `;
    });
    searchResults.innerHTML = htmlResult;
});



document.addEventListener('DOMContentLoaded', function () {
    let cart = JSON.parse(localStorage.getItem('modtraCart')) || [];

    const cartOverlay = document.getElementById('cartSidebarOverlay');
    const cartSidebar = document.querySelector('.cart-sidebar');
    const cartIcon = document.getElementById('cartIcon');
    const closeCartBtn = document.querySelector('.close-cart');
    const cartBadge = document.querySelector('.cart-badge'); // Cục chấm đỏ hiển thị số lượng

    // Hàm in giỏ hàng ra màn hình
    window.renderCart = function () {
        const container = document.getElementById('cartItemsContainer');
        if (!container) return;

        let totalPrice = 0; let totalItems = 0;
        container.innerHTML = '';

        if (cart.length === 0) {
            container.innerHTML = '<p style="text-align:center; color:#8c8c8c; margin-top:30px;">Giỏ hàng trống.</p>';
        } else {
            cart.forEach((item, index) => {
                totalPrice += item.price * item.qty;
                totalItems += item.qty;
                container.innerHTML += `
                            <div class="cart-item" style="display: flex; gap: 15px; margin-bottom: 15px; align-items: center;">
                                <img src="${item.img}" style="width: 60px; height: 60px; border-radius: 10px; object-fit: cover;">
                                <div style="flex: 1;">
                                    <h4 style="font-size: 14px; margin-bottom: 5px;">${item.name}</h4>
                                    <p style="color: #4B6B4A; font-weight: bold; margin-bottom: 5px;">${item.price.toLocaleString('vi-VN')}đ</p>
                                    <div style="display: flex; gap: 10px; align-items: center;">
                                        <button onclick="updateQty(${index}, -1)" style="width: 25px; height: 25px; border: 1px solid #ddd; background: white; cursor: pointer;">-</button>
                                        <span style="font-size: 14px;">${item.qty}</span>
                                        <button onclick="updateQty(${index}, 1)" style="width: 25px; height: 25px; border: 1px solid #ddd; background: white; cursor: pointer;">+</button>
                                    </div>
                                </div>
                                <button onclick="removeItem(${index})" style="background: none; border: none; color: #E74C3C; font-weight: bold; cursor: pointer; font-size: 16px;">X</button>
                            </div>`;
            });
        }

        // Cập nhật số lượng trên icon và tổng tiền
        if (cartBadge) {
            cartBadge.innerText = totalItems;
            cartBadge.style.display = totalItems > 0 ? 'flex' : 'none';
        }
        const totalPriceEl = document.getElementById('cartTotalPrice');
        if (totalPriceEl) totalPriceEl.innerText = totalPrice.toLocaleString('vi-VN') + 'đ';

        localStorage.setItem('modtraCart', JSON.stringify(cart));
    };

    // Các hàm tăng giảm xóa sản phẩm
    window.updateQty = function (index, change) {
        cart[index].qty += change;
        if (cart[index].qty <= 0) cart.splice(index, 1);
        renderCart();
    };

    window.removeItem = function (index) {
        cart.splice(index, 1);
        renderCart();
    };

    // Hàm Mở & Đóng giỏ hàng bằng CSS Transform
    window.openCart = function () {
        if (!cartOverlay) return;
        cartOverlay.style.visibility = 'visible';
        cartOverlay.style.opacity = '1';
        cartSidebar.style.transform = 'translateX(0)';
    };

    const closeCart = () => {
        if (!cartSidebar) return;
        cartSidebar.style.transform = 'translateX(100%)';
        cartOverlay.style.opacity = '0';
        setTimeout(() => cartOverlay.style.visibility = 'hidden', 300);
    };

    // Gắn sự kiện click
    if (cartIcon) cartIcon.addEventListener('click', openCart);
    if (closeCartBtn) closeCartBtn.addEventListener('click', closeCart);
    if (cartOverlay) cartOverlay.addEventListener('click', (e) => { if (e.target === cartOverlay) closeCart(); });

    // Chạy hàm in giỏ hàng ngay khi tải trang xong
    renderCart();
});

