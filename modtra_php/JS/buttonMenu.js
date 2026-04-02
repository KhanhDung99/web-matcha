
// 1. DỮ LIỆU SẢN PHẨM (Bạn có thể dễ dàng thêm/sửa món ở đây)
const menuItems = [
    { name: "Matcha Latte Đá", category: "matcha", price: 65000, desc: "Sự kết hợp hoàn hảo giữa vị chát nhẹ của matcha và sữa tươi.", img: "https://images.unsplash.com/photo-1515823662972-da6a2e4d3002?q=80&w=400&auto=format&fit=crop" },
    { name: "Matcha Kem Muối", category: "matcha", price: 72000, desc: "Vị kem muối đậm đà hòa quyện cùng cốt trà xanh thanh mát.", img: "https://images.unsplash.com/photo-1596803244618-8dbee441d70b?q=80&w=400&auto=format&fit=crop" },
    { name: "Cold Brew Sữa Hạnh Nhân", category: "coffee", price: 55000, desc: "Cà phê ủ lạnh 16 tiếng, kết hợp sữa hạt tự nấu.", img: "https://images.unsplash.com/photo-1517701550927-30cfcb64ac45?q=80&w=400&auto=format&fit=crop" },
    { name: "Trà Đào Cam Sả", category: "tea", price: 50000, desc: "Thanh lọc cơ thể với vị đào miếng giòn tan và hương sả.", img: "https://images.unsplash.com/photo-1556679343-c7306c1976bc?q=80&w=400&auto=format&fit=crop" },
    { name: "Matcha Socola", category: "matcha", price: 75000, desc: "Dành cho những tâm hồn hảo ngọt với lớp socola đen.", img: "https://images.unsplash.com/photo-1620589125156-fd5028c5e05b?q=80&w=400&auto=format&fit=crop" },
    { name: "Bạc Xỉu Modtra", category: "coffee", price: 45000, desc: "Biến tấu từ thức uống truyền thống với 3 tầng hương vị.", img: "https://images.unsplash.com/photo-1572442388796-11668aa44f7b?q=80&w=400&auto=format&fit=crop" },
    // Tôi đã thêm 2 món Bánh ngọt để bạn test tính năng lọc:
    { name: "Bánh Mousse Matcha", category: "cake", price: 45000, desc: "Cốt bánh mềm mịn phủ lớp kem mousse matcha thơm lừng.", img: "https://images.unsplash.com/photo-1551024601-bec78aea704b?q=80&w=400&auto=format&fit=crop" },
    { name: "Tiramisu Cà Phê", category: "cake", price: 50000, desc: "Hương vị cà phê nồng nàn quyện cùng phô mai Mascarpone.", img: "https://images.unsplash.com/photo-1571115177098-24ec42ed204d?q=80&w=400&auto=format&fit=crop" }
];

const menuGrid = document.getElementById('menuGrid');
const filterBtns = document.querySelectorAll('.filter-btn');

// 2. HÀM HIỂN THỊ SẢN PHẨM RA MÀN HÌNH
function renderMenu(category) {
    menuGrid.innerHTML = ''; // Xóa sạch lưới cũ

    // Lọc ra các món có danh mục tương ứng
    const filteredItems = category === 'all' ? menuItems : menuItems.filter(item => item.category === category);

    if (filteredItems.length === 0) {
        menuGrid.innerHTML = '<p style="grid-column: 1/-1; text-align: center; color: #8c8c8c; padding: 40px; font-size: 16px;">Đang cập nhật sản phẩm cho danh mục này...</p>';
        return;
    }

    // Tạo mã HTML cho từng món và nhét vào lưới
    filteredItems.forEach(item => {
        menuGrid.innerHTML += `
                    <div class="menu-item">
                        <div class="item-image">
                            <img src="${item.img}" alt="${item.name}">
                        </div>
                        <div class="item-info">
                            <h3 class="item-name">${item.name}</h3>
                            <p class="item-desc">${item.desc}</p>
                            <div class="item-bottom">
                                <span class="item-price">${item.price.toLocaleString('vi-VN')}đ</span>
                                <div class="add-to-cart" style="cursor: pointer;">
                                    <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"></path></svg>
                                </div>
                            </div>
                        </div>
                    </div>
                `;
    });
}

// 3. XỬ LÝ KHI BẤM NÚT LỌC TRÊN MENU
filterBtns.forEach(btn => {
    btn.addEventListener('click', () => {
        // Xóa màu xanh ở nút cũ, gán màu xanh cho nút vừa bấm
        document.querySelector('.filter-btn.active').classList.remove('active');
        btn.classList.add('active');

        // Hiển thị lại thực đơn theo danh mục
        renderMenu(btn.getAttribute('data-category'));
    });
});

// 4. HIỂN THỊ TOÀN BỘ KHI VỪA VÀO TRANG
renderMenu('all');
// 5. BẮT SỰ KIỆN THÊM VÀO GIỎ (HỖ TRỢ SẢN PHẨM ĐỘNG)
document.addEventListener('click', function (e) {
    // Kiểm tra xem chỗ vừa click có phải là nút thêm vào giỏ không
    const btn = e.target.closest('.add-to-cart, .btn-order');
    if (!btn) return; // Không phải thì bỏ qua

    e.preventDefault();

    // Tìm thẻ cha chứa tên và giá tiền
    const card = btn.closest('.menu-item') || btn.closest('.product-card');
    if (!card) return;

    // Lấy thông tin món
    const name = card.querySelector('h3, .item-name').innerText;
    const img = card.querySelector('img').src;
    const priceText = card.querySelector('.price, .item-price').innerText;
    const price = parseInt(priceText.replace(/\D/g, ''));

    // Đẩy vào giỏ
    const existingItem = cart.find(item => item.name === name);
    if (existingItem) {
        existingItem.qty += 1;
    } else {
        cart.push({ name, img, price, qty: 1 });
    }

    // Gọi hàm vẽ lại giỏ hàng và bật giỏ hàng trượt ra
    renderCart();

    // Thông báo mượt mà bằng SweetAlert2
    Swal.fire({
        title: 'Đã thêm vào giỏ!',
        text: name,
        icon: 'success',
        timer: 1500,
        showConfirmButton: false
    });

    cartOverlay.style.visibility = 'visible';
    cartOverlay.style.opacity = '1';
    cartSidebar.style.transform = 'translateX(0)';
});