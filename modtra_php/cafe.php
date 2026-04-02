<?php
session_start();
include 'connect.php'; // Connect to database
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cà phê - Modtra Premium Tea & Coffee</title>
   <style>
            @import url('https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:ital,wght@0,400;0,600;0,700;1,700&display=swap');

        /* --- RESET & CƠ BẢN --- */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Be Vietnam Pro', sans-serif;
        }

        body {
            background-color: #F9F9F4;
            color: #2D2D2D;
            scroll-behavior: smooth; /* Thêm smooth scrolling */
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px 40px;
        }

        /* --- HEADER --- */
        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 0;
            margin-bottom: 20px;
        }

        .logo {
            font-size: 24px;
            font-weight: 700;
            color: #4B6B4A;
            text-decoration: none;
        }

        nav {
            display: flex;
            gap: 40px;
        }

        nav a {
            text-decoration: none;
            color: #8C8C8C;
            font-size: 15px;
            font-weight: 600;
            padding-bottom: 5px;
            transition: all 0.4s cubic-bezier(0.25, 0.8, 0.25, 1);
        }

        nav a:hover,
        nav a.active {
            color: #4B6B4A;
        }

        nav a.active {
            border-bottom: 2px solid #4B6B4A;
        }

        .icons {
            display: flex;
            gap: 20px;
            align-items: center;
            color: #4B6B4A;
            cursor: pointer;
        }

        .icons svg {
            width: 20px;
            height: 20px;
        }

        /* --- COFFEE HERO SECTION --- */
        .coffee-hero {
            display: flex;
            align-items: center;
            gap: 60px;
            margin-top: 40px;
            margin-bottom: 80px;
            background-color: #E8EBE4;
            /* Nền xám xanh nhạt tôn lên màu cà phê */
            border-radius: 40px;
            padding: 60px;
            position: relative;
            overflow: hidden;
        }

        .coffee-hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-image: url('https://images.unsplash.com/photo-1497935586351-b67a49e012bf?q=80&w=800&auto=format&fit=crop');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            opacity: 0.05;
            z-index: 1;
        }

        .hero-text {
            flex: 1;
            position: relative;
            z-index: 2;
        }

        .hero-text .badge {
            display: inline-block;
            background-color: #333333;
            color: #FFFFFF;
            padding: 6px 16px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 1px;
            margin-bottom: 20px;
            text-transform: uppercase;
        }

        .hero-text h1 {
            font-size: 42px;
            font-weight: 700;
            color: #2D3B2D;
            line-height: 1.2;
            margin-bottom: 20px;
        }

        .hero-text p {
            font-size: 16px;
            line-height: 1.7;
            color: #555555;
            margin-bottom: 30px;
        }

        .hero-image {
            flex: 1;
            height: 400px;
            border-radius: 30px;
            overflow: hidden;
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
            position: relative;
            z-index: 2;
        }

        .hero-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* --- DANH SÁCH MÓN CÀ PHÊ --- */
        .coffee-menu {
            margin-bottom: 100px;
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            margin-bottom: 40px;
        }

        .section-header h2 {
            font-size: 32px;
            color: #2D3B2D;
            margin-bottom: 10px;
        }

        .section-header p {
            color: #666666;
            font-size: 16px;
        }

        .products-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 30px;
        }

        .product-card {
            background-color: #FFFFFF;
            border-radius: 30px;
            padding: 20px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.02);
            transition: all 0.5s cubic-bezier(0.25, 0.8, 0.25, 1);
            cursor: pointer;
            transform: translateY(0);
        }

        .product-card:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.1);
        }

        .product-image {
            width: 100%;
            aspect-ratio: 1 / 1;
            border-radius: 20px;
            overflow: hidden;
            margin-bottom: 20px;
        }

        .product-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: all 0.6s cubic-bezier(0.25, 0.8, 0.25, 1);
        }

        .product-card:hover .product-image img {
            transform: scale(1.08) rotate(1deg);
        }

        .product-card h3 {
            font-size: 20px;
            color: #333333;
            margin-bottom: 10px;
        }

        .product-card p {
            font-size: 14px;
            color: #666666;
            line-height: 1.6;
            margin-bottom: 15px;
            min-height: 45px;
            /* Giữ các card đều nhau */
        }

        .product-bottom {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .price {
            font-size: 18px;
            font-weight: 700;
            color: #4B6B4A;
        }

        .btn-order {
            background-color: transparent;
            color: #4B6B4A;
            border: 1px solid #4B6B4A;
            padding: 8px 16px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 13px;
            cursor: pointer;
            transition: all 0.4s cubic-bezier(0.25, 0.8, 0.25, 1);
            position: relative;
            overflow: hidden;
        }

        .btn-order::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.4), transparent);
            transition: left 0.6s cubic-bezier(0.25, 0.8, 0.25, 1);
        }

        .btn-order:hover::before {
            left: 100%;
        }

        .btn-order:hover {
            background-color: #4B6B4A;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(75, 107, 74, 0.3);
        }

        /* --- LOADING ANIMATION --- */
        .loading-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: #F9F9F4;
            z-index: 9999;
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 1;
            transition: opacity 0.8s ease-out;
        }

        .loading-content {
            text-align: center;
        }

        .loading-spinner {
            width: 60px;
            height: 60px;
            border: 4px solid #E8EBE4;
            border-top: 4px solid #4B6B4A;
            border-radius: 50%;
            animation: spin 1.5s linear infinite;
            margin: 0 auto 20px;
        }

        .loading-text {
            font-size: 18px;
            font-weight: 700;
            color: #4B6B4A;
            letter-spacing: 2px;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        /* Hiệu ứng chuyển trang mượt mà */
        body {
            animation: fadeInPage 0.8s ease-in-out;
        }

        @keyframes fadeInPage {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Responsive */
        @media (max-width: 900px) {
            .coffee-hero {
                flex-direction: column;
                padding: 40px;
            }

            .hero-image {
                height: 350px;
                width: 100%;
            }

            .products-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            nav {
                display: none;
            }
        }

        @media (max-width: 600px) {
            .coffee-hero {
                padding: 30px 20px;
            }

            .products-grid {
                grid-template-columns: 1fr;
            }

            .section-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 10px;
            }
        }

        /* --- CSS CHO BADGE SỐ LƯỢNG GIỎ HÀNG --- */
        .cart-badge {
            position: absolute;
            top: -8px;
            right: -8px;
            background-color: #E74C3C;
            color: white;
            font-size: 10px;
            font-weight: 700;
            width: 16px;
            height: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
        }

        /* --- CSS CHO GIỎ HÀNG SLIDE-OUT --- */
        .cart-overlay {
            visibility: hidden;
            opacity: 0;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.4);
            z-index: 2000;
            transition: all 0.3s ease;
        }

        .cart-sidebar {
            position: fixed;
            top: 0;
            right: 0;
            width: 400px;
            max-width: 100%;
            height: 100vh;
            background-color: #FFFFFF;
            box-shadow: -5px 0 30px rgba(0, 0, 0, 0.1);
            transform: translateX(100%);
            /* Giấu sang bên phải mặc định */
            transition: transform 0.4s cubic-bezier(0.25, 0.8, 0.25, 1);
            display: flex;
            flex-direction: column;
        }

        .cart-header {
            padding: 20px 30px;
            border-bottom: 1px solid #E8EBE4;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .cart-header h3 {
            font-size: 20px;
            color: #2D3B2D;
        }

        .close-cart {
            font-size: 30px;
            color: #8C8C8C;
            cursor: pointer;
            transition: 0.3s;
        }

        .close-cart:hover {
            color: #333333;
        }

        /* Vùng chứa sản phẩm có thể cuộn (scroll) */
        .cart-items {
            padding: 20px 30px;
            flex-grow: 1;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .cart-item {
            display: flex;
            gap: 15px;
            align-items: center;
        }

        .cart-item img {
            width: 80px;
            height: 80px;
            border-radius: 16px;
            object-fit: cover;
        }

        .item-details {
            flex-grow: 1;
        }

        .item-details h4 {
            font-size: 15px;
            color: #333;
            margin-bottom: 5px;
        }

        .item-price {
            font-size: 14px;
            font-weight: 700;
            color: #4B6B4A;
            margin-bottom: 10px;
        }

        .quantity-control {
            display: flex;
            align-items: center;
            gap: 10px;
            border: 1px solid #E8EBE4;
            border-radius: 8px;
            width: fit-content;
            padding: 2px 5px;
        }

        .qty-btn {
            background: none;
            border: none;
            font-size: 16px;
            color: #666;
            cursor: pointer;
            padding: 0 5px;
        }

        .qty-num {
            font-size: 13px;
            font-weight: 600;
            min-width: 15px;
            text-align: center;
        }

        .remove-item {
            background: none;
            border: none;
            color: #C0C0C0;
            cursor: pointer;
            padding: 5px;
            transition: color 0.3s;
        }

        .remove-item:hover {
            color: #E74C3C;
        }

        .remove-item svg {
            width: 18px;
            height: 18px;
        }

        .cart-footer {
            padding: 25px 30px;
            background-color: #F9F9F4;
            border-top: 1px solid #E8EBE4;
        }

        .cart-total {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 18px;
            font-weight: 700;
            color: #333;
            margin-bottom: 10px;
        }

        .cart-note {
            font-size: 13px;
            color: #8C8C8C;
            margin-bottom: 20px;
            text-align: center;
        }

        .btn-checkout {
            width: 100%;
            background-color: #4B6B4A;
            color: white;
            border: none;
            padding: 16px;
            border-radius: 16px;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            transition: 0.3s;
        }

        .btn-checkout:hover {
            background-color: #3B5F39;
        }

        /* --- CSS CHO MODAL TÌM KIẾM --- */
        .search-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.6);
            z-index: 3000;
            align-items: flex-start;
            justify-content: center;
            padding-top: 100px;
            /* Cách mép trên một chút */
            backdrop-filter: blur(8px);
        }

        .search-modal-content {
            background-color: #FFFFFF;
            width: 100%;
            max-width: 600px;
            border-radius: 24px;
            overflow: hidden;
            margin: 0 20px;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.15);
            animation: slideDownSearch 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
        }

        @keyframes slideDownSearch {
            from {
                transform: translateY(-30px);
                opacity: 0;
            }

            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        .search-header {
            display: flex;
            align-items: center;
            padding: 20px 30px;
            border-bottom: 1px solid #E8EBE4;
            background-color: #F9F9F4;
        }

        .search-header svg {
            width: 24px;
            height: 24px;
            color: #4B6B4A;
            margin-right: 15px;
        }

        .search-header input {
            flex-grow: 1;
            border: none;
            font-size: 18px;
            outline: none;
            color: #333;
            background: transparent;
            font-weight: 600;
        }

        .search-header input::placeholder {
            color: #A0A0A0;
            font-weight: 400;
        }

        .close-search {
            font-size: 30px;
            color: #8C8C8C;
            cursor: pointer;
            transition: 0.3s;
            margin-left: 15px;
        }

        .close-search:hover {
            color: #E74C3C;
        }

        .search-results {
            padding: 20px 30px;
            max-height: 50vh;
            overflow-y: auto;
        }

        .search-hint {
            color: #8C8C8C;
            font-size: 15px;
            text-align: center;
            margin: 20px 0;
        }

        /* Box từng kết quả tìm kiếm */
        .search-item {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 15px;
            border-bottom: 1px solid #F6F7F3;
            text-decoration: none;
            transition: 0.2s;
            border-radius: 16px;
            margin-bottom: 5px;
        }

        .search-item:hover {
            background-color: #F6F7F3;
        }

        .search-item:last-child {
            border-bottom: none;
            margin-bottom: 0;
        }

        .search-item img {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            object-fit: cover;
        }

        .search-item-info h4 {
            font-size: 16px;
            color: #333;
            margin-bottom: 5px;
        }

        .search-item-info p {
            font-size: 14px;
            color: #4B6B4A;
            font-weight: 700;
        }

        header {
            /* (Những dòng cũ của bạn giữ nguyên, ví dụ:) */
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 40px;

            /* --- THÊM 4 DÒNG NÀY VÀO DƯỚI CÙNG --- */
            position: sticky;
            top: 0;
            z-index: 1000;
            background-color: #F9F9F4;
            /* Trùng với màu nền web của bạn để không bị trong suốt */
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
            /* Tạo hiệu ứng bóng đổ mờ để tách biệt với nội dung bên dưới */
        }
        /* Hiệu ứng chuyển trang mượt mà */
        body {
            animation: fadeInPage 0.8s ease-in-out;
        }
/* ==========================================
           USER DROPDOWN MENU STYLES
           ========================================== */
        .user-dropdown {
            position: absolute;
            top: 40px; /* Position exactly below the user icon */
            right: -10px; /* Align neatly to the right */
            background-color: #FFFFFF;
            width: 220px;
            border-radius: 16px;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.1);
            padding: 10px 0;
            display: flex;
            flex-direction: column; /* This fixes the horizontal bug! */
            
            /* Smooth hidden state */
            opacity: 0;
            visibility: hidden;
            transform: translateY(15px);
            transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
            z-index: 2000;
        }

        .user-dropdown.show {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        .dropdown-header {
            padding: 10px 20px 15px 20px;
            font-size: 14px;
            color: #8C8C8C;
            border-bottom: 1px solid #E8EBE4;
            margin-bottom: 5px;
            line-height: 1.5;
        }

        .dropdown-item {
            padding: 12px 20px;
            text-decoration: none;
            color: #333333;
            font-size: 15px;
            font-weight: 600;
            transition: background 0.2s;
            display: block; /* Forces items to stack on top of each other */
        }

        .dropdown-item:hover {
            background-color: #F9F9F4;
            color: #4B6B4A;
        }

        .dropdown-divider {
            height: 1px;
            background-color: #E8EBE4;
            margin: 5px 0;
        }

        .text-danger {
            color: #E74C3C !important;
        }
        
        .text-danger:hover {
            background-color: #FDEDEC;
        }
        /* ==========================================
           MODAL & AUTH FORM STYLES
           ========================================== */
        .modal-overlay, .search-overlay {
            display: none; /* Hides the modal by default */
            position: fixed;
            top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 1000;
            align-items: center; justify-content: center;
            backdrop-filter: blur(5px);
        }

        .modal-content {
            background: white;
            width: 100%;
            max-width: 400px;
            padding: 30px;
            border-radius: 20px;
            position: relative;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }

        .close-modal, .close-search {
            position: absolute;
            top: 15px; right: 20px;
            font-size: 24px;
            cursor: pointer;
            color: #888;
        }

        .auth-tabs {
            display: flex;
            margin-bottom: 20px;
            border-bottom: 2px solid #eee;
        }

        .tab-btn {
            flex: 1; padding: 10px;
            background: none; border: none;
            font-size: 16px; font-weight: bold;
            color: #888; cursor: pointer;
        }

        .tab-btn.active {
            color: #4B6B4A;
            border-bottom: 2px solid #4B6B4A;
            margin-bottom: -2px;
        }

        .auth-form { display: none; }
        .auth-form.active-form { display: block; }

        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-size: 14px; font-weight: 600; }
        .form-control { 
            width: 100%; padding: 12px; 
            border: 1px solid #ddd; border-radius: 8px; 
            outline: none;
        }
        .form-control:focus { border-color: #4B6B4A; }

        .form-options {
            display: flex; justify-content: space-between;
            font-size: 13px; margin-bottom: 20px;
        }
        .form-options a { color: #4B6B4A; text-decoration: none; font-weight: 600; }

        .btn-submit {
            width: 100%; padding: 14px;
            background: #4B6B4A; color: white;
            border: none; border-radius: 10px;
            font-size: 16px; font-weight: bold;
            cursor: pointer; transition: 0.3s;
        }
        .btn-submit:hover { background: #3A5339; }

        /* Search Modal specific styles */
        .search-modal-content {
            background: white; width: 100%; max-width: 600px;
            border-radius: 20px; padding: 20px;
            position: absolute; top: 100px;
        }
        .search-header {
            display: flex; align-items: center; gap: 15px;
            border-bottom: 2px solid #4B6B4A; padding-bottom: 10px;
        }
        .search-header input {
            flex: 1; border: none; outline: none; font-size: 18px;
        }
        .search-results { margin-top: 15px; }
        .search-hint { color: #888; font-size: 14px; }
        @keyframes fadeInPage {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
   </style>
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
</head>

<body>

    <div id="loadingOverlay" class="loading-overlay">
        <div class="loading-content">
            <div class="loading-spinner"></div>
            <div class="loading-text">MODTRA</div>
        </div>
    </div>

    <div class="container">
        <header>
            <a href="index.php" class="logo">Modtra</a>
            <nav>
                <a href="index.php">Home</a>
                <a href="menu.php">Menu</a>
                <a href="matcha.php">Matcha</a>
                <a href="cafe.php" class="active">Coffee</a>
                <a href="contact.php">Contact</a>
            </nav>
            <div class="icons">
                <svg id="searchIcon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" style="cursor: pointer;">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>

                <div style="position: relative; display: flex; align-items: center;">
                    <svg id="cartIcon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" style="cursor: pointer; width: 20px; height: 20px;">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                    </svg>
                    <span class="cart-badge" style="display: none;">0</span>
                </div>

                <div style="position: relative; display: flex; align-items: center;">
                    <svg id="userIcon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" style="cursor: pointer; width: 20px; height: 20px;">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"></path>
                        <circle cx="12" cy="7" r="4"></circle>
                    </svg>

                    <div id="userDropdown" class="user-dropdown">
                        <div class="dropdown-header">
                            Hello,<br><strong id="userNameDisplay" style="color: #4B6B4A; font-size: 16px;">Guest</strong>
                        </div>
                        <a href="profile.php" class="dropdown-item">👤 My Profile</a>
                        <a href="orders.php" class="dropdown-item">📦 My Orders</a>
                        <div class="dropdown-divider"></div>
                        <a href="#" id="btnLogout" class="dropdown-item text-danger">🚪 Log Out</a>
                    </div>
                </div>
            </div>
        </header>

        <main>
            <section class="coffee-hero" data-aos="fade-up" data-aos-duration="1000">
                <div class="hero-text" data-aos="fade-right" data-aos-delay="200">
                    <span class="badge" data-aos="zoom-in" data-aos-delay="400">Artisan Roasted</span>
                    <h1>Awaken your senses<br>with artisan coffee</h1>
                    <p>Beyond our pride in Matcha, Modtra brings you premium Arabica and Robusta beans. 100% artisan roasted to preserve their authentic flavors, delivering a smooth bitterness and an unforgettable sweet finish.</p>
                </div>
                <div class="hero-image" data-aos="fade-left" data-aos-delay="300">
                    <img src="https://images.unsplash.com/photo-1497935586351-b67a49e012bf?q=80&w=800&auto=format&fit=crop"
                        alt="Modtra Artisan Coffee">
                </div>
            </section>

            <main>
            <section class="coffee-menu" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="200">
                <div class="section-header">
                    <div>
                        <h2 data-aos="fade-down" data-aos-delay="300">Coffee Collection</h2>
                        <p data-aos="fade-up" data-aos-delay="400">Special variations exclusively crafted for caffeine lovers.</p>
                    </div>
                </div>

                <div class="products-grid" data-aos="fade-up" data-aos-delay="500">
                    
                    <?php
                    // SỬA LỖI 1: Đổi status = 1 thành status = 'Active'
                    // LƯU Ý: Giả sử category_id của Coffee là 2 (nếu khác bạn tự đổi số 2 thành ID đúng nhé)
                    $sql_coffee = "SELECT * FROM products WHERE category_id = 2 AND status = 'Active'";
                    $result_coffee = $conn->query($sql_coffee);

                    if (!$result_coffee) {
                        echo "<p style='grid-column: 1/-1; color: #E74C3C; text-align: center;'>Database Error: " . $conn->error . "</p>";
                    } else if ($result_coffee->num_rows > 0) {
                        $delay = 200;
                        while($row = $result_coffee->fetch_assoc()) {
                    ?>
                            <div class="product-card" data-aos="zoom-in" data-aos-delay="<?php echo $delay; ?>">
                                <div class="product-image">
                                    <img src="uploads/<?php echo $row['image']; ?>" alt="<?php echo $row['name']; ?>">
                                </div>
                                <h3><?php echo $row['name']; ?></h3>
                                <p><?php echo $row['description'] ? $row['description'] : 'Premium roasted coffee.'; ?></p>
                                <div class="product-bottom" style="display:flex; justify-content:space-between; align-items:center;">
                                    <span class="price" style="font-weight: 700; color: #4B6B4A; font-size: 16px;"><?php echo number_format($row['price'], 0, ',', '.'); ?>đ</span>
                                    <button class="btn-order" style="background:#4B6B4A; color:white; border:none; padding:8px 15px; border-radius:10px; cursor:pointer; font-weight: bold;">Add</button>
                                </div>
                            </div>
                    <?php
                            $delay += 100;
                        }
                    } else {
                        echo "<p style='grid-column: 1/-1; text-align: center; color: #8c8c8c;'>No Coffee products found in the database.</p>";
                    }
                    ?>
                    
                </div>
            </section>
        </main>

    <div id="searchModalOverlay" class="search-overlay">
        <div class="search-modal-content">
            <div class="search-header">
                <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                <input type="text" id="searchInput" placeholder="Search for drinks, cakes..." autocomplete="off">
                <span class="close-search">&times;</span>
            </div>
            <div class="search-results" id="searchResults">
                <p class="search-hint">Hint: Matcha Latte, Cold Brew...</p>
            </div>
        </div>
    </div>

    <div id="cartSidebarOverlay" class="cart-overlay" style="visibility: hidden; opacity: 0; transition: all 0.3s ease;">
        <div class="cart-sidebar" style="transform: translateX(100%); transition: all 0.3s ease;">
            <div class="cart-header" style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #eee; padding-bottom: 15px; margin-bottom: 15px;">
                <h2 style="font-size: 20px; color: #4B6B4A;">Your Cart</h2>
                <button class="close-cart" style="background: none; border: none; font-size: 28px; cursor: pointer; color: #333;">&times;</button>
            </div>
            <div class="cart-items" id="cartItemsContainer" style="max-height: 60vh; overflow-y: auto;"></div>
            <div class="cart-footer" style="margin-top: 20px; border-top: 2px dashed #eee; padding-top: 15px;">
                <div class="cart-total" style="display: flex; justify-content: space-between; font-size: 18px; font-weight: bold; margin-bottom: 15px;">
                    <span>Total:</span>
                    <span id="cartTotalPrice" style="color: #E74C3C;">0đ</span>
                </div>
                <a href="checkout.php" class="btn-checkout" style="display: block; width: 100%; background: #4B6B4A; color: white; text-align: center; padding: 15px; border-radius: 12px; text-decoration: none; font-weight: bold;">Proceed to Checkout</a>
            </div>
        </div>
    </div>

    <div id="authModal" class="modal-overlay">
        <div class="modal-content">
            <span class="close-modal">&times;</span>
            <div class="auth-tabs">
                <button class="tab-btn active" id="tabLogin">Login</button>
                <button class="tab-btn" id="tabRegister">Register</button>
            </div>

            <form id="formLogin" class="auth-form active-form">
                <div class="form-group">
                    <label for="loginEmail">Email</label>
                    <input type="email" id="loginEmail" name="email" autocomplete="email" class="form-control" placeholder="Enter your email" required>
                </div>
                <div class="form-group">
                    <label for="loginPassword">Password</label>
                    <input type="password" id="loginPassword" name="password" autocomplete="current-password" class="form-control" placeholder="Enter your password" required>
                </div>
                <div class="form-options">
                    <label><input type="checkbox" name="remember"> Remember me</label>
                    <a href="#" class="forgot-pw">Forgot password?</a>
                </div>
                <button type="submit" class="btn-submit">Login</button>
            </form>

            <form id="formRegister" class="auth-form">
                <div class="form-group">
                    <label for="regName">Full Name</label>
                    <input type="text" id="regName" name="fullName" autocomplete="name" class="form-control" placeholder="Enter your full name" required>
                </div>
                <div class="form-group">
                    <label for="regEmail">Email</label>
                    <input type="email" id="regEmail" name="email" autocomplete="email" class="form-control" placeholder="Enter your email" required>
                </div>
                <div class="form-group">
                    <label for="regPassword">Password</label>
                    <input type="password" id="regPassword" name="password" autocomplete="new-password" class="form-control" placeholder="Create a strong password" required>
                </div>
                <button type="submit" class="btn-submit">Create Account</button>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            // --- A. LOADING ANIMATION ---
            const loadingOverlay = document.getElementById('loadingOverlay');
            if (loadingOverlay) {
                setTimeout(() => {
                    loadingOverlay.style.opacity = '0';
                    setTimeout(() => { loadingOverlay.style.display = 'none'; }, 500);
                }, 1000);
            }

            // --- B. LIVE SEARCH API ---
            const searchOverlay = document.getElementById('searchModalOverlay');
            const searchInput = document.getElementById('searchInput');
            const resultsBox = document.getElementById('searchResults');
            const searchIcon = document.getElementById('searchIcon');

            if(searchIcon) {
                searchIcon.addEventListener('click', () => {
                    searchOverlay.style.display = 'flex';
                    setTimeout(() => searchInput.focus(), 100);
                });
            }

            const hideSearch = () => { searchOverlay.style.display = 'none'; };
            const closeSearchBtn = document.querySelector('.close-search');
            if(closeSearchBtn) closeSearchBtn.addEventListener('click', hideSearch);
            searchOverlay.addEventListener('click', (e) => { if (e.target === searchOverlay) hideSearch(); });

            if(searchInput) {
                searchInput.addEventListener('input', function () {
                    const keyword = this.value.trim();

                    if (keyword === '') {
                        resultsBox.innerHTML = '<p class="search-hint">Hint: Matcha Latte, Cold Brew...</p>';
                        return;
                    }

                    fetch(`search_api.php?keyword=${encodeURIComponent(keyword)}`)
                        .then(response => response.json()) 
                        .then(data => {
                            if (data.length === 0) {
                                resultsBox.innerHTML = '<p class="search-hint" style="color:#E74C3C;">No products found.</p>';
                                return;
                            }

                            let htmlResult = '';
                            data.forEach(p => {
                                let formattedPrice = Number(p.price).toLocaleString('vi-VN') + 'đ';
                                htmlResult += `
                                    <a href="#" class="search-item" style="display: flex; gap: 10px; padding: 10px; text-decoration: none; border-bottom: 1px solid #eee;">
                                        <img src="uploads/${p.image}" style="width: 40px; height: 40px; border-radius: 8px; object-fit: cover;">
                                        <div style="color: #333;">
                                            <h4 style="font-size: 14px; margin-bottom: 3px;">${p.name}</h4>
                                            <p style="font-size: 13px; font-weight: bold; color: #4B6B4A;">${formattedPrice}</p>
                                        </div>
                                    </a>`;
                            });
                            resultsBox.innerHTML = htmlResult;
                        })
                        .catch(error => console.log("Search API Error: ", error));
                });
            }

            // --- C. CART LOGIC ---
            let cart = JSON.parse(localStorage.getItem('modtraCart')) || [];
            const cartSidebar = document.querySelector('.cart-sidebar');
            const cartOverlaySidebar = document.getElementById('cartSidebarOverlay');
            const cartBadge = document.querySelector('.cart-badge');
            const cartIconBtn = document.getElementById('cartIcon');
            const closeCartBtn = document.querySelector('.close-cart');

            window.renderCart = function() {
                const container = document.getElementById('cartItemsContainer');
                if(!container) return;
                
                let totalPrice = 0; let totalItems = 0;
                container.innerHTML = '';

                if (cart.length === 0) {
                    container.innerHTML = '<p style="text-align:center; color:#8c8c8c; margin-top:30px;">Your cart is empty.</p>';
                } else {
                    cart.forEach((item, index) => {
                        totalPrice += item.price * item.qty;
                        totalItems += item.qty;
                        container.innerHTML += `
                            <div class="cart-item" style="display: flex; gap: 15px; margin-bottom: 15px; align-items: center;">
                                <img src="${item.img}" style="width: 60px; height: 60px; border-radius: 10px; object-fit: cover;">
                                <div class="item-details" style="flex: 1;">
                                    <h4 style="font-size: 14px; margin-bottom: 5px;">${item.name}</h4>
                                    <p class="item-price" style="color: #4B6B4A; font-weight: bold; margin-bottom: 5px;">${item.price.toLocaleString('vi-VN')}đ</p>
                                    <div class="quantity-control" style="display: flex; gap: 10px; align-items: center; border: 1px solid #ddd; padding: 2px 5px; border-radius: 8px; width: fit-content;">
                                        <button onclick="updateQty(${index}, -1)" style="border: none; background: transparent; cursor: pointer;">-</button>
                                        <span style="font-size: 14px;">${item.qty}</span>
                                        <button onclick="updateQty(${index}, 1)" style="border: none; background: transparent; cursor: pointer;">+</button>
                                    </div>
                                </div>
                                <button class="remove-item" onclick="removeItem(${index})" style="background: none; border: none; color: #E74C3C; font-weight: bold; cursor: pointer; font-size: 16px;">X</button>
                            </div>`;
                    });
                }

                if (cartBadge) {
                    cartBadge.innerText = totalItems;
                    cartBadge.style.display = totalItems > 0 ? 'flex' : 'none';
                }
                const totalPriceEl = document.getElementById('cartTotalPrice');
                if (totalPriceEl) totalPriceEl.innerText = totalPrice.toLocaleString('vi-VN') + 'đ';

                localStorage.setItem('modtraCart', JSON.stringify(cart));
            };

            window.updateQty = function (index, change) {
                cart[index].qty += change;
                if (cart[index].qty <= 0) cart.splice(index, 1);
                renderCart();
            };

            window.removeItem = function (index) {
                cart.splice(index, 1);
                renderCart();
            };

            window.openCart = function () {
                if(!cartOverlaySidebar) return;
                cartOverlaySidebar.style.visibility = 'visible';
                cartOverlaySidebar.style.opacity = '1';
                if(cartSidebar) cartSidebar.style.transform = 'translateX(0)';
            };

            const closeCart = () => {
                if(!cartSidebar) return;
                cartSidebar.style.transform = 'translateX(100%)';
                cartOverlaySidebar.style.opacity = '0';
                setTimeout(() => cartOverlaySidebar.style.visibility = 'hidden', 300);
            };

            if(cartIconBtn) cartIconBtn.addEventListener('click', openCart);
            if(closeCartBtn) closeCartBtn.addEventListener('click', closeCart);
            if(cartOverlaySidebar) cartOverlaySidebar.addEventListener('click', (e) => { if (e.target === cartOverlaySidebar) closeCart(); });

            // Add to Cart Event Delegation for PHP generated buttons
            document.addEventListener('click', function (e) {
                const btn = e.target.closest('.btn-order');
                if (!btn) return;
                e.preventDefault();

                btn.style.transform = 'scale(0.95)';
                setTimeout(() => { btn.style.transform = ''; }, 150);

                const card = btn.closest('.product-card');
                if (!card) return;

                const name = card.querySelector('h3').innerText;
                const img = card.querySelector('img').src;
                const priceText = card.querySelector('.price').innerText;
                const price = parseInt(priceText.replace(/\D/g, ''));

                const existingItem = cart.find(item => item.name === name);
                if (existingItem) {
                    existingItem.qty += 1;
                } else {
                    cart.push({ name, img, price, qty: 1 });
                }

                renderCart();
                openCart();

                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: 'success',
                    title: 'Added to cart!',
                    showConfirmButton: false,
                    timer: 1500,
                    background: '#4B6B4A',
                    color: 'white'
                });
            });

            // --- D. AUTH & MODAL LOGIC ---
            const authModal = document.getElementById('authModal');
            const userIcon = document.getElementById('userIcon');
            const closeAuthBtn = document.querySelector('#authModal .close-modal');
            const userDropdown = document.getElementById('userDropdown');
            const userNameDisplay = document.getElementById('userNameDisplay');

            if(userIcon) {
                userIcon.addEventListener('click', (e) => {
                    e.stopPropagation();
                    const loggedInUser = localStorage.getItem('modtra_current_user');
                    if (loggedInUser) {
                        if (authModal) authModal.style.display = 'none'; 
                        if(userDropdown) userDropdown.classList.toggle('show');
                    } else {
                        if (userDropdown) userDropdown.classList.remove('show');
                        if (authModal) authModal.style.display = 'flex';
                    }
                });
            }

            document.addEventListener('click', function(e) {
                if (userDropdown && !userDropdown.contains(e.target) && e.target !== userIcon) {
                    userDropdown.classList.remove('show');
                }
            });

            const closeAuthModal = () => { if (authModal) authModal.style.display = 'none'; };
            if (closeAuthBtn) closeAuthBtn.addEventListener('click', closeAuthModal);
            if (authModal) authModal.addEventListener('click', (e) => { if (e.target === authModal) closeAuthModal(); });

            function checkUserLogin() {
                const loggedInEmail = localStorage.getItem('modtra_current_user');
                const loggedInName = localStorage.getItem('modtra_user_name');
                if (loggedInEmail) {
                    if (userIcon) userIcon.style.color = '#4B6B4A'; 
                    if (userNameDisplay) userNameDisplay.innerText = loggedInName ? loggedInName : loggedInEmail.split('@')[0];
                } else {
                    if (userIcon) userIcon.style.color = 'currentColor'; 
                }
            }

            // --- INIT ---
            checkUserLogin();
            renderCart();
            AOS.init({ duration: 800, once: true, offset: 100, easing: 'cubic-bezier(0.25, 0.8, 0.25, 1)' });

        });
    </script>
</body>