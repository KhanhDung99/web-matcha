<?php
session_start();
include 'connect.php'; // Connect to the database
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thực đơn - Modtra</title>
   <style>
            @import url('https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:ital,wght@0,400;0,600;0,700;1,700&display=swap');

        /* --- RESET & BIẾN CƠ BẢN --- */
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

        /* --- HEADER (Giống trang chủ) --- */
        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 0;
            margin-bottom: 40px;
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

        /* --- TIÊU ĐỀ TRANG THỰC ĐƠN --- */
        .page-header {
            text-align: center;
            margin-bottom: 50px;
        }

        .page-header h1 {
            font-size: 40px;
            font-weight: 700;
            color: #2D3B2D;
            margin-bottom: 15px;
        }

        .page-header p {
            font-size: 16px;
            color: #666666;
            max-width: 500px;
            margin: 0 auto;
        }

        /* --- THANH PHÂN LOẠI (FILTER) --- */
        .menu-filters {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-bottom: 50px;
            flex-wrap: wrap;
        }

        .filter-btn {
            background-color: transparent;
            border: 1px solid #D0D0D0;
            color: #666666;
            padding: 10px 24px;
            border-radius: 30px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.4s cubic-bezier(0.25, 0.8, 0.25, 1);
            transform: scale(1);
            position: relative;
            overflow: hidden;
        }

        .filter-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(75, 107, 74, 0.1), transparent);
            transition: left 0.6s;
        }

        .filter-btn:hover::before {
            left: 100%;
        }

        .filter-btn:hover {
            border-color: #4B6B4A;
            color: #4B6B4A;
            transform: scale(1.05);
        }

        .filter-btn.active {
            background-color: #4B6B4A;
            color: white;
            border-color: #4B6B4A;
            transform: scale(1.05);
            box-shadow: 0 8px 25px rgba(75, 107, 74, 0.3);
        }

        /* --- LƯỚI SẢN PHẨM (MENU GRID) --- */
        .menu-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 30px;
            margin-bottom: 80px;
        }

        .menu-item {
            background-color: #FFFFFF;
            border-radius: 24px;
            padding: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.02);
            display: flex;
            flex-direction: column;
            transition: all 0.5s cubic-bezier(0.25, 0.8, 0.25, 1);
            cursor: pointer;
            transform: translateY(0);
        }

        .menu-item:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.1);
        }
        

        .menu-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.06);
        }

        .item-image {
            width: 100%;
            aspect-ratio: 1 / 1;
            border-radius: 16px;
            overflow: hidden;
            margin-bottom: 15px;
            background-color: #F6F7F3;
        }

        .item-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: all 0.6s cubic-bezier(0.25, 0.8, 0.25, 1);
        }

        .menu-item:hover .item-image img {
            transform: scale(1.08) rotate(1deg);
        }

        .item-info {
            display: flex;
            flex-direction: column;
            flex-grow: 1;
        }

        .item-name {
            font-size: 16px;
            font-weight: 700;
            color: #333333;
            margin-bottom: 8px;
            line-height: 1.4;
        }

        .item-desc {
            font-size: 13px;
            color: #8C8C8C;
            margin-bottom: 15px;
            line-height: 1.5;
            flex-grow: 1;
        }

        .item-bottom {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .item-price {
            font-size: 16px;
            font-weight: 700;
            color: #4B6B4A;
        }

        .add-to-cart {
            width: 32px;
            height: 32px;
            background-color: #F6F7F3;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #4B6B4A;
            transition: all 0.4s cubic-bezier(0.25, 0.8, 0.25, 1);
            transform: scale(1);
        }

        .menu-item:hover .add-to-cart {
            background-color: #4B6B4A;
            color: white;
            transform: scale(1.1) rotate(5deg);
        }

        .add-to-cart svg {
            width: 16px;
            height: 16px;
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .menu-grid {
                grid-template-columns: repeat(3, 1fr);
            }
        }

        @media (max-width: 768px) {
            .menu-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            nav {
                display: none;
            }
        }

        @media (max-width: 480px) {
            .menu-grid {
                grid-template-columns: 1fr;
            }

            .container {
                padding: 20px;
            }

            .menu-filters {
                gap: 10px;
            }

            .filter-btn {
                font-size: 13px;
                padding: 8px 16px;
            }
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

        .loading-overlay.hide {
            opacity: 0;
            pointer-events: none;
        }

        .loading-content {
            text-align: center;
            color: #4B6B4A;
        }

        .loading-spinner {
            width: 60px;
            height: 60px;
            border: 4px solid #D3E7CE;
            border-top: 4px solid #4B6B4A;
            border-radius: 50%;
            animation: spin 1.2s linear infinite;
            margin: 0 auto 20px;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .loading-text {
            font-size: 18px;
            font-weight: 600;
            letter-spacing: 1px;
        }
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

        @keyframes fadeInPage {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes slideInUp {
            from {
                transform: translateY(30px);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        @keyframes slideInFromRight {
            from {
                transform: translateX(50px);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }

        @keyframes bounce {
            0%, 20%, 50%, 80%, 100% {
                transform: translateY(0);
            }
            40% {
                transform: translateY(-10px);
            }
            60% {
                transform: translateY(-5px);
            }
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        /* Class này được JS thêm vào khi bấm icon */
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
            background-color: #FDEDEC; /* Nền đỏ nhạt khi hover nút Đăng xuất */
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
                <a href="menu.php" class="active">Menu</a>
                <a href="matcha.php">Matcha</a>
                <a href="cafe.php">Coffee</a>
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
            <div class="page-header" data-aos="fade-down" data-aos-duration="1000">
                <h1>Our Menu</h1>
                <p>Discover our exclusive collection of pure green tea and premium coffee.</p>
            </div>

            <div class="menu-filters" data-aos="fade-up" data-aos-delay="200" data-aos-duration="800" style="display: flex; gap: 15px; justify-content: center; margin-bottom: 40px; flex-wrap: wrap;">
                <button class="filter-btn active" data-filter="all" style="padding: 10px 25px; border-radius: 20px; border: 1px solid #4B6B4A; cursor: pointer; font-weight: bold; transition: 0.3s;">All Menu</button>
                
                <?php
                // Fetch categories to create dynamic filter buttons
                $sql_categories = "SELECT * FROM categories";
                $result_categories = $conn->query($sql_categories);
                
                if ($result_categories && $result_categories->num_rows > 0) {
                    while($cat = $result_categories->fetch_assoc()) {
                        echo '<button class="filter-btn" data-filter="cat-'.$cat['id'].'" style="padding: 10px 25px; border-radius: 20px; border: 1px solid #4B6B4A; background: transparent; color: #4B6B4A; cursor: pointer; font-weight: bold; transition: 0.3s;">'.$cat['name'].'</button>';
                    }
                }
                ?>
            </div>

            <div class="menu-grid" id="menuGrid" data-aos="fade-up" data-aos-delay="400" data-aos-duration="1000" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 30px;">
                <?php
                // SỬA LỖI 1: Đổi p.status = 1 thành p.status = 'Active'
                $sql_products = "SELECT p.*, c.name as category_name 
                                 FROM products p 
                                 JOIN categories c ON p.category_id = c.id 
                                 WHERE p.status = 'Active' 
                                 ORDER BY p.category_id ASC, p.id DESC";
                $result_products = $conn->query($sql_products);

                if (!$result_products) {
                    echo "<p style='grid-column: 1/-1; color: #E74C3C; text-align: center;'>Database Error: " . $conn->error . "</p>";
                } 
                else if ($result_products->num_rows > 0) {
                    $delay = 100;
                    while($row = $result_products->fetch_assoc()) {
                        $filter_class = "cat-" . $row['category_id'];
                ?>
                        <div class="menu-item <?php echo $filter_class; ?>" data-aos="zoom-in" data-aos-delay="<?php echo $delay; ?>" style="background: white; padding: 20px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.03);">
                            <div class="item-image" style="width: 100%; height: 250px; border-radius: 15px; overflow: hidden; margin-bottom: 15px;">
                                <img src="uploads/<?php echo $row['image']; ?>" alt="<?php echo $row['name']; ?>" style="width: 100%; height: 100%; object-fit: cover;">
                            </div>
                            
                            <div class="item-info">
                                <h3 class="item-name" style="font-size: 20px; color: #333; margin-bottom: 5px;"><?php echo $row['name']; ?></h3>
                                <p class="item-desc" style="font-size: 13px; color: #8c8c8c; margin-bottom: 15px; line-height: 1.5;">
                                    <?php echo $row['description'] ? $row['description'] : 'Premium quality from Modtra.'; ?>
                                </p>
                                
                                <div class="item-bottom" style="display: flex; justify-content: space-between; align-items: center;">
                                    <span class="item-price" style="font-weight: 700; color: #4B6B4A; font-size: 16px;">
                                        <?php echo number_format($row['price'], 0, ',', '.'); ?>đ
                                    </span>
                                    
                                    <button class="add-to-cart" style="background: #4B6B4A; color: white; border: none; padding: 8px 16px; border-radius: 12px; cursor: pointer; font-weight: 600; transition: 0.3s;">
                                        Add
                                    </button>
                                </div>
                            </div>
                        </div>
                <?php
                        $delay += 50;
                        if($delay > 300) $delay = 100; 
                    }
                } else {
                    echo "<p style='grid-column: 1/-1; text-align: center; color: #8c8c8c;'>No products found.</p>";
                }
                ?>
            </div>
            
            </main>

        <div id="searchModalOverlay" class="search-overlay">
            <div class="search-modal-content">
                <div class="search-header">
                    <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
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
                
                <div class="cart-items" id="cartItemsContainer" style="max-height: 60vh; overflow-y: auto;">
                    </div>
                
                <div class="cart-footer" style="margin-top: 20px; border-top: 2px dashed #eee; padding-top: 15px;">
                    <div class="cart-total" style="display: flex; justify-content: space-between; font-size: 18px; font-weight: bold; margin-bottom: 15px;">
                        <span>Total:</span>
                        <span id="cartTotalPrice" style="color: #E74C3C;">0đ</span>
                    </div>
                    <p class="cart-note" style="font-size: 12px; color: #888; text-align: center; margin-bottom: 15px;">Shipping fee will be calculated at checkout.</p>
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

            // ==========================================
            // 1. LOADING ANIMATION
            // ==========================================
            const loadingOverlay = document.getElementById('loadingOverlay');
            if(loadingOverlay) {
                setTimeout(() => {
                    loadingOverlay.classList.add('hide');
                    setTimeout(() => { loadingOverlay.style.display = 'none'; }, 800);
                }, 1000);
            }

            // ==========================================
            // 2. CATEGORY FILTER LOGIC (DOM Filtering)
            // ==========================================
            const filterButtons = document.querySelectorAll('.filter-btn');
            const menuItems = document.querySelectorAll('.menu-item');

            const defaultActive = document.querySelector('.filter-btn.active');
            if(defaultActive) {
                defaultActive.style.background = '#4B6B4A';
                defaultActive.style.color = 'white';
            }

            filterButtons.forEach(button => {
                button.addEventListener('click', () => {
                    button.style.transform = 'scale(0.95)';
                    setTimeout(() => { button.style.transform = ''; }, 150);

                    filterButtons.forEach(btn => {
                        btn.classList.remove('active');
                        btn.style.background = 'transparent';
                        btn.style.color = '#4B6B4A';
                    });
                    button.classList.add('active');
                    button.style.background = '#4B6B4A';
                    button.style.color = 'white';

                    const filterValue = button.getAttribute('data-filter');
                    
                    menuItems.forEach(item => {
                        item.classList.remove('aos-animate');
                        
                        if (filterValue === 'all' || item.classList.contains(filterValue)) {
                            item.style.display = 'block';
                            setTimeout(() => { item.classList.add('aos-animate'); }, 50); 
                        } else {
                            item.style.display = 'none';
                        }
                    });
                });
            });

            // ==========================================
            // 3. LIVE SEARCH (API Integration)
            // ==========================================
            const searchOverlay = document.getElementById('searchModalOverlay');
            const searchIcon = document.getElementById('searchIcon');
            const closeSearchBtn = document.querySelector('.close-search');
            const searchInput = document.getElementById('searchInput');
            const resultsBox = document.getElementById('searchResults');

            if (searchIcon && searchOverlay) {
                searchIcon.addEventListener('click', () => {
                    searchOverlay.style.display = 'flex';
                    setTimeout(() => searchInput.focus(), 100);
                });

                closeSearchBtn.addEventListener('click', () => searchOverlay.style.display = 'none');
                searchOverlay.addEventListener('click', (e) => { if (e.target === searchOverlay) searchOverlay.style.display = 'none'; });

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

            // ==========================================
            // 4. CART LOGIC
            // ==========================================
            let cart = JSON.parse(localStorage.getItem('modtraCart')) || [];
            const cartOverlay = document.getElementById('cartSidebarOverlay');
            const cartSidebar = document.querySelector('.cart-sidebar');
            const cartBadge = document.querySelector('.cart-badge');
            const cartIconBtn = document.getElementById('cartIcon');
            const closeCartBtn = document.querySelector('.close-cart');

            window.renderCart = function () {
                const container = document.getElementById('cartItemsContainer');
                if (!container) return;

                let totalPrice = 0; let totalItems = 0;
                container.innerHTML = '';

                if (cart.length === 0) {
                    container.innerHTML = '<p style="text-align:center; color:#8c8c8c; margin-top:30px;">Your cart is empty.</p>';
                } else {
                    cart.forEach((item, index) => {
                        totalPrice += item.price * item.qty;
                        totalItems += item.qty;
                        const itemElement = document.createElement('div');
                        itemElement.className = 'cart-item';
                        itemElement.style.display = 'flex';
                        itemElement.style.gap = '15px';
                        itemElement.style.marginBottom = '15px';
                        itemElement.style.alignItems = 'center';
                        itemElement.innerHTML = `
                            <img src="${item.img}" alt="${item.name}" style="width: 60px; height: 60px; border-radius: 10px; object-fit: cover;">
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
                        `;
                        container.appendChild(itemElement);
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

            if (cartIconBtn) cartIconBtn.addEventListener('click', openCart);
            if (closeCartBtn) closeCartBtn.addEventListener('click', closeCart);
            if (cartOverlay) cartOverlay.addEventListener('click', (e) => { if (e.target === cartOverlay) closeCart(); });

            // Add to Cart Event Delegation
            document.addEventListener('click', function (e) {
                const btn = e.target.closest('.add-to-cart');
                if (!btn) return;

                btn.style.transform = 'scale(0.9)';
                setTimeout(() => { btn.style.transform = ''; }, 150);

                const card = btn.closest('.menu-item');
                if (!card) return;

                const name = card.querySelector('.item-name').innerText;
                const img = card.querySelector('img').src;
                const priceText = card.querySelector('.item-price').innerText;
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

            // ==========================================
            // 5. AUTH & USER DROPDOWN LOGIC
            // ==========================================
            const authModal = document.getElementById('authModal');
            const userIconBtn = document.getElementById('userIcon');
            const closeAuthBtn = document.querySelector('#authModal .close-modal');
            const userDropdown = document.getElementById('userDropdown');
            const userNameDisplay = document.getElementById('userNameDisplay');

            if(userIconBtn) {
                userIconBtn.addEventListener('click', (e) => {
                    e.stopPropagation();
                    const loggedInUser = localStorage.getItem('modtra_current_user');
                    if (loggedInUser) {
                        if (authModal) authModal.style.display = 'none'; 
                        if (userDropdown) userDropdown.classList.toggle('show');
                    } else {
                        if (userDropdown) userDropdown.classList.remove('show');
                        if (authModal) authModal.style.display = 'flex';
                    }
                });
            }

            document.addEventListener('click', function(e) {
                if (userDropdown && !userDropdown.contains(e.target) && e.target !== userIconBtn) {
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
                    if (userIconBtn) userIconBtn.style.color = '#4B6B4A'; 
                    if (userNameDisplay) userNameDisplay.innerText = loggedInName ? loggedInName : loggedInEmail.split('@')[0];
                } else {
                    if (userIconBtn) userIconBtn.style.color = 'currentColor'; 
                }
            }

            // Init Cart & Animations
            checkUserLogin();
            renderCart();
            AOS.init({ duration: 800, once: true, offset: 100, easing: 'cubic-bezier(0.25, 0.8, 0.25, 1)' });
        });
    </script>
</body>