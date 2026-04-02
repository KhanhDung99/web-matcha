
// 1. KHOI TẠO BIẾN VÀ LẤY DỮ LIỆU TỪ LOCALSTORAGE
let cart = JSON.parse(localStorage.getItem('modtraCart')) || [];

const cartOverlay = document.getElementById('cartSidebarOverlay');
const cartIcon = document.getElementById('cartIcon');
const closeCartBtn = document.querySelector('.close-cart');
const cartSidebar = document.querySelector('.cart-sidebar');
const cartBadge = document.querySelector('.cart-badge');

// 2. HÀM HIỂN THỊ GIỎ HÀNG RA MÀN HÌNH (RENDER)
function renderCart() {
    const container = document.getElementById('cartItemsContainer');
    const totalEl = document.getElementById('cartTotalPrice');

    container.innerHTML = ''; // Xóa rỗng trước khi vẽ lại
    let totalPrice = 0;
    let totalItems = 0;

    if (cart.length === 0) {
        container.innerHTML = '<p style="text-align:center; color:#8c8c8c; margin-top:30px; animation: fadeIn 0.5s ease;">Giỏ hàng của bạn đang trống.</p>';
    } else {
        cart.forEach((item, index) => {
            totalPrice += item.price * item.qty;
            totalItems += item.qty;

            const itemElement = document.createElement('div');
            itemElement.className = 'cart-item';
            itemElement.style.animation = `slideInFromRight 0.5s ease ${index * 0.1}s both`;
            itemElement.innerHTML = `
                        <img src="${item.img}" alt="${item.name}">
                        <div class="item-details">
                            <h4>${item.name}</h4>
                            <p class="item-price">${item.price.toLocaleString('vi-VN')}đ</p>
                            <div class="quantity-control">
                                <button class="qty-btn" onclick="updateQty(${index}, -1)">-</button>
                                <span class="qty-num">${item.qty}</span>
                                <button class="qty-btn" onclick="updateQty(${index}, 1)">+</button>
                            </div>
                        </div>
                        <button class="remove-item" onclick="removeItem(${index})">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg>
                        </button>
                    `;
            container.appendChild(itemElement);
        });
    }

    // Cập nhật số lượng trên icon chấm đỏ với animation
    if (cartBadge) {
        cartBadge.innerText = totalItems;
        cartBadge.style.display = totalItems > 0 ? 'flex' : 'none';
        if (totalItems > 0) {
            cartBadge.style.animation = 'bounce 0.6s ease';
        }
    }

    // Cập nhật tổng tiền
    totalEl.innerText = totalPrice.toLocaleString('vi-VN') + 'đ';

    // Lưu lại vào trình duyệt
    localStorage.setItem('modtraCart', JSON.stringify(cart));
}

// 3. HÀM TĂNG/GIẢM SỐ LƯỢNG
window.updateQty = function (index, change) {
    cart[index].qty += change;
    if (cart[index].qty <= 0) {
        cart.splice(index, 1); // Xóa luôn nếu số lượng tụt xuống 0
    }
    renderCart();
};

// 4. HÀM XÓA MÓN KHỎI GIỎ
window.removeItem = function (index) {
    cart.splice(index, 1);
    renderCart();
};

// 5. BẮT SỰ KIỆN KHI BẤM NÚT "THÊM VÀO GIỎ"
// (Tìm tất cả các nút có class .add-to-cart hoặc .btn-order trên trang)
const addToCartBtns = document.querySelectorAll('.add-to-cart, .btn-order');
addToCartBtns.forEach(btn => {
    btn.addEventListener('click', function (e) {
        e.preventDefault();

        // Tìm thẻ cha chứa sản phẩm này
        const card = this.closest('.menu-item') || this.closest('.product-card');

        // Lấy thông tin từ HTML
        const name = card.querySelector('h3').innerText;
        const img = card.querySelector('img').src;
        const priceText = card.querySelector('.price, .item-price').innerText;
        const price = parseInt(priceText.replace(/\D/g, '')); // Xóa chữ 'đ' và dấu chấm để lấy số

        // Kiểm tra xem món này đã có trong giỏ chưa
        const existingItem = cart.find(item => item.name === name);
        if (existingItem) {
            existingItem.qty += 1; // Nếu có rồi thì tăng số lượng
        } else {
            cart.push({ name, img, price, qty: 1 }); // Nếu chưa có thì thêm mới
        }

        renderCart();

        // Tự động trượt giỏ hàng ra cho khách xem
        cartOverlay.style.visibility = 'visible';
        cartOverlay.style.opacity = '1';
        cartSidebar.style.transform = 'translateX(0)';
    });
});

// 6. XỬ LÝ ẨN/HIỆN GIỎ HÀNG KHI BẤM ICON
cartIcon.addEventListener('click', () => {
    cartOverlay.style.visibility = 'visible';
    cartOverlay.style.opacity = '1';
    cartSidebar.style.transform = 'translateX(0)';
});

closeCartBtn.addEventListener('click', closeCart);
cartOverlay.addEventListener('click', (e) => { if (e.target === cartOverlay) closeCart(); });

function closeCart() {
    cartSidebar.style.transform = 'translateX(100%)';
    cartOverlay.style.opacity = '0';
    setTimeout(() => cartOverlay.style.visibility = 'hidden', 300);
}

// CHẠY HÀM HIỂN THỊ NGAY KHI VỪA MỞ TRANG
renderCart();
