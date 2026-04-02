<?php
session_start();
include 'connect.php'; // Móc nối với nhà kho MySQL
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modtra - Premium Japanese Tea</title>
    <style>
               /* Thiết lập font chữ và reset cơ bản */
       @import url('https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:ital,wght@0,400;0,600;0,700;1,700&display=swap');

       * {
           margin: 0;
           padding: 0;
           box-sizing: border-box;
           font-family: 'Be Vietnam Pro', sans-serif;
       }

       body {
           background-color: #F9F9F4;
           /* Màu nền kem nhạt */
           color: #2D2D2D;
           scroll-behavior: smooth; /* Thêm smooth scrolling */
       }

       /* Container chính */
       .container {
           max-width: 1200px;
           margin: 0 auto;
           padding: 20px 40px;
       }

       /* Thanh điều hướng (Header) */
       header {
           display: flex;
           justify-content: space-between;
           align-items: center;
           padding: 20px 0;
       }

       .logo {
           font-size: 24px;
           font-weight: 700;
           color: #4B6B4A;
           /* Màu xanh đậm */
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

       /* Phần Hero (Nội dung chính) */
       .hero {
           display: flex;
           align-items: center;
           justify-content: space-between;
           margin-top: 60px;
           gap: 50px;
           position: relative;
           overflow: hidden;
       }

       .hero::before {
           content: '';
           position: absolute;
           top: 0;
           left: 0;
           right: 0;
           bottom: 0;
           background-image: url('https://images.unsplash.com/photo-1559056199-641a0ac8b55e?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=80');
           background-size: cover;
           background-position: center;
           background-attachment: fixed;
           opacity: 0.05;
           z-index: -1;
       }

       .hero-content {
           flex: 1;
           max-width: 50%;
       }

       .badge {
           display: inline-block;
           background-color: #D3E7CE;
           /* Nền xanh nhạt */
           color: #3B5F39;
           /* Chữ xanh lá */
           padding: 6px 16px;
           border-radius: 20px;
           font-size: 12px;
           font-weight: 700;
           letter-spacing: 0.5px;
           margin-bottom: 25px;
       }

       .hero-content h1 {
           font-size: 56px;
           line-height: 1.1;
           font-weight: 700;
           color: #333333;
           margin-bottom: 25px;
           letter-spacing: -1px;
       }

       .hero-content h1 .highlight {
           color: #4B6B4A;
           /* Chữ Matcha màu xanh */
           font-style: italic;
       }

       .hero-content p {
           font-size: 16px;
           line-height: 1.6;
           color: #555555;
           margin-bottom: 40px;
           max-width: 90%;
       }

       /* Nút bấm */
       .buttons {
           display: flex;
           gap: 20px;
       }

       .btn {
           text-decoration: none;
           padding: 14px 32px;
           border-radius: 30px;
           font-weight: 600;
           font-size: 15px;
           transition: all 0.4s cubic-bezier(0.25, 0.8, 0.25, 1);
           cursor: pointer;
           transform: translateY(0);
       }

       .btn:hover {
           transform: translateY(-2px);
           box-shadow: 0 8px 25px rgba(75, 107, 74, 0.3);
       }

       .btn-primary {
           background-color: #4B6B4A;
           color: white;
           border: 2px solid #4B6B4A;
       }

       .btn-primary:hover {
           background-color: #3B5F39;
       }

       .btn-secondary {
           background-color: transparent;
           color: #333333;
           border: 1px solid #D0D0D0;
       }

       .btn-secondary:hover {
           border-color: #4B6B4A;
           color: #4B6B4A;
       }

       /* Hình ảnh bên phải */
       .hero-image {
           flex: 1;
           display: flex;
           justify-content: flex-end;
       }

       .hero-image img {
           width: 100%;
           max-width: 500px;
           border-radius: 40px;
           box-shadow: 0 20px 40px rgba(0, 0, 0, 0.05);
           object-fit: cover;
       }

       /* Responsive cho thiết bị di động */
       @media (max-width: 768px) {
           .hero {
               flex-direction: column;
               margin-top: 30px;
           }

           .hero-content {
               max-width: 100%;
               text-align: center;
           }

           nav {
               display: none;
               /* Ẩn menu trên mobile để gọn, có thể thay bằng hamburger menu sau */
           }

           .hero-content p {
               max-width: 100%;
           }

           .buttons {
               justify-content: center;
           }
       }

       /* --- SECTION VỀ MODTRA --- */
       .about-section {
           margin-top: 80px;
           margin-bottom: 80px;
       }

       .about-container {
           background-color: #F6F7F3;
           /* Màu nền xám/kem nhạt của khối */
           border-radius: 40px;
           padding: 60px 50px;
           display: flex;
           align-items: center;
           gap: 60px;
       }

       /* Phần hình ảnh so le */
       .about-images {
           flex: 1;
           display: flex;
           gap: 20px;
           justify-content: center;
       }

       .about-images img {
           width: 45%;
           border-radius: 30px;
           object-fit: cover;
           box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
       }

       .img-left {
           height: 320px;
           transform: translateY(20px);
           /* Kéo hình trái xuống một chút */
       }

       .img-right {
           height: 380px;
           transform: translateY(-20px);
           /* Kéo hình phải lên trên một chút */
       }

       /* Phần nội dung chữ */
       .about-content {
           flex: 1;
       }

       .about-content h2 {
           font-size: 32px;
           font-weight: 700;
           color: #2D3B2D;
           margin-bottom: 20px;
       }

       .about-content .desc {
           font-size: 15px;
           line-height: 1.7;
           color: #555555;
           margin-bottom: 40px;
       }

       /* Danh sách tính năng (Features) */
       .features-list {
           display: flex;
           flex-direction: column;
           gap: 25px;
       }

       .feature-item {
           display: flex;
           gap: 20px;
           align-items: flex-start;
       }

       .feature-icon {
           width: 48px;
           height: 48px;
           background-color: #D3E7CE;
           /* Màu nền xanh nhạt của icon */
           color: #3B5F39;
           /* Màu xanh đậm của icon */
           border-radius: 50%;
           display: flex;
           align-items: center;
           justify-content: center;
           flex-shrink: 0;
       }

       .feature-icon svg {
           width: 20px;
           height: 20px;
       }

       .feature-text h3 {
           font-size: 16px;
           font-weight: 700;
           color: #2D3B2D;
           margin-bottom: 8px;
       }

       .feature-text p {
           font-size: 14px;
           line-height: 1.6;
           color: #666666;
       }

       /* Responsive cho phần About */
       @media (max-width: 900px) {
           .about-container {
               flex-direction: column;
               padding: 40px 30px;
           }

           .about-images {
               width: 100%;
               margin-bottom: 40px;
           }

           .img-left,
           .img-right {
               transform: translateY(0);
               /* Bỏ hiệu ứng so le trên điện thoại */
               height: 250px;
           }
       }

       /* --- SECTION SẢN PHẨM --- */
       .products-section {
           margin-top: 80px;
           margin-bottom: 80px;
       }

       .products-header {
           display: flex;
           justify-content: space-between;
           align-items: flex-end;
           margin-bottom: 40px;
       }

       .header-text h2 {
           font-size: 32px;
           font-weight: 700;
           color: #2D3B2D;
           margin-bottom: 10px;
       }

       .header-text p {
           font-size: 16px;
           color: #666666;
       }

       .view-all {
           display: flex;
           align-items: center;
           gap: 8px;
           font-size: 15px;
           font-weight: 600;
           color: #4B6B4A;
           text-decoration: none;
           border-bottom: 2px solid #4B6B4A;
           padding-bottom: 4px;
           transition: opacity 0.3s ease;
       }

       .view-all:hover {
           opacity: 0.8;
       }

       /* Lưới sản phẩm */
       .products-grid {
           display: grid;
           grid-template-columns: repeat(3, 1fr);
           gap: 30px;
       }

       .product-card {
           display: flex;
           flex-direction: column;
       }

       .product-image {
           width: 100%;
           aspect-ratio: 1 / 1.1;
           /* Tỷ lệ khung hình ảnh gần vuông */
           overflow: hidden;
           border-radius: 40px;
           margin-bottom: 20px;
           background-color: #E8EBE4;
           /* Màu nền chờ cho ảnh */
       }

       .product-image img {
           width: 100%;
           height: 100%;
           object-fit: cover;
           transition: all 0.6s cubic-bezier(0.25, 0.8, 0.25, 1);
       }

       .product-card:hover .product-image img {
           transform: scale(1.08) rotate(1deg);
           /* Hiệu ứng zoom và xoay nhẹ khi di chuột vào ảnh */
       }

       .product-card h3 {
           font-size: 20px;
           font-weight: 700;
           color: #333333;
           margin-bottom: 12px;
       }

       .product-card p {
           font-size: 14px;
           line-height: 1.6;
           color: #666666;
           margin-bottom: 20px;
           flex-grow: 1;
           /* Đẩy giá tiền xuống dưới cùng nếu text ngắn dài khác nhau */
       }

       .product-card .price {
           font-size: 18px;
           font-weight: 700;
           color: #4B6B4A;
       }

       /* Responsive cho phần Sản phẩm */
       @media (max-width: 900px) {
           .products-grid {
               grid-template-columns: repeat(2, 1fr);
           }
       }

       @media (max-width: 600px) {
           .products-header {
               flex-direction: column;
               align-items: flex-start;
               gap: 15px;
           }

           .products-grid {
               grid-template-columns: 1fr;
           }

           .product-image {
               aspect-ratio: 1 / 1;
           }
       }

       /* --- SECTION CÀ PHÊ & ĐỒ UỐNG KHÁC --- */
       .other-drinks-section {
           margin-top: 100px;
           margin-bottom: 80px;
       }

       .section-header-center {
           text-align: center;
           margin-bottom: 50px;
       }

       .section-header-center h2 {
           font-size: 32px;
           font-weight: 700;
           color: #2D3B2D;
           margin-bottom: 15px;
       }

       .section-header-center p {
           font-size: 16px;
           color: #666666;
           max-width: 600px;
           margin: 0 auto;
           line-height: 1.6;
       }

       /* Lưới đồ uống */
       .drinks-grid {
           display: grid;
           grid-template-columns: repeat(3, 1fr);
           gap: 30px;
       }

       .drink-card {
           background-color: #FFFFFF;
           border-radius: 30px;
           padding: 20px;
           box-shadow: 0 10px 40px rgba(0, 0, 0, 0.03);
           display: flex;
           flex-direction: column;
           transition: all 0.5s cubic-bezier(0.25, 0.8, 0.25, 1);
           cursor: pointer;
       }

       .drink-card:hover {
           transform: translateY(-8px) scale(1.02);
           box-shadow: 0 20px 60px rgba(0, 0, 0, 0.1);
       }

       .drink-image {
           width: 100%;
           height: 220px;
           border-radius: 20px;
           overflow: hidden;
           margin-bottom: 20px;
       }

       .drink-image img {
           width: 100%;
           height: 100%;
           object-fit: cover;
       }

       /* Thẻ meta (Thể loại & Tag) */
       .drink-meta {
           display: flex;
           justify-content: space-between;
           align-items: center;
           margin-bottom: 12px;
       }

       .drink-meta .category {
           font-size: 13px;
           font-weight: 700;
           color: #4B6B4A;
           letter-spacing: 0.5px;
       }

       .drink-meta .tag {
           font-size: 13px;
           font-style: italic;
           color: #8C8C8C;
       }

       .drink-card h3 {
           font-size: 20px;
           font-weight: 700;
           color: #333333;
           margin-bottom: 10px;
       }

       .drink-card p {
           font-size: 14px;
           line-height: 1.6;
           color: #666666;
           margin-bottom: 10px;
       }

       /* Responsive */
       @media (max-width: 900px) {
           .drinks-grid {
               grid-template-columns: repeat(2, 1fr);
           }
       }

       @media (max-width: 600px) {
           .drinks-grid {
               grid-template-columns: 1fr;
           }

           .section-header-center p {
               padding: 0 15px;
           }
       }

       /* --- SECTION FOOTER --- */
       .site-footer {
           max-width: 1200px;
           margin: 0 auto;
           padding: 20px 40px 40px 40px;
       }

       .footer-container {
           background-color: #F6F7F3;
           /* Cùng tông màu nền với section Về Modtra */
           border-radius: 40px;
           padding: 60px 50px 30px 50px;
       }

       .footer-top {
           display: grid;
           grid-template-columns: 2fr 1fr 1fr 1fr;
           gap: 40px;
           margin-bottom: 60px;
       }

       .footer-brand h3 {
           font-size: 24px;
           font-weight: 700;
           color: #4B6B4A;
           margin-bottom: 20px;
       }

       .footer-brand p {
           font-size: 14px;
           line-height: 1.6;
           color: #666666;
           margin-bottom: 30px;
           max-width: 90%;
       }

       .social-icons {
           display: flex;
           gap: 15px;
       }

       .social-icons a {
           display: flex;
           align-items: center;
           justify-content: center;
           width: 40px;
           height: 40px;
           border: 1px solid #D0D0D0;
           border-radius: 50%;
           color: #333333;
           transition: all 0.4s cubic-bezier(0.25, 0.8, 0.25, 1);
           transform: scale(1);
       }

       .social-icons a:hover {
           border-color: #4B6B4A;
           color: #4B6B4A;
           transform: scale(1.1) rotate(5deg);
           box-shadow: 0 8px 25px rgba(75, 107, 74, 0.2);
       }

       .social-icons svg {
           width: 18px;
           height: 18px;
       }

       .footer-links h4,
       .footer-contact h4 {
           font-size: 16px;
           font-weight: 700;
           color: #2D3B2D;
           margin-bottom: 25px;
       }

       .footer-links ul {
           list-style: none;
           padding: 0;
           margin: 0;
       }

       .footer-links li {
           margin-bottom: 15px;
       }

       .footer-links a,
       .footer-contact p {
           text-decoration: none;
           font-size: 14px;
           color: #666666;
           transition: color 0.3s ease;
           line-height: 1.6;
       }

       .footer-links a:hover {
           color: #4B6B4A;
       }

       .footer-contact p {
           margin-bottom: 15px;
       }

       .footer-bottom {
           display: flex;
           justify-content: space-between;
           align-items: center;
           padding-top: 30px;
           border-top: 1px solid #E8EBE4;
           font-size: 13px;
           color: #8C8C8C;
       }

       .footer-bottom-right {
           display: flex;
           gap: 20px;
       }

       /* Responsive cho Footer */
       @media (max-width: 900px) {
           .footer-top {
               grid-template-columns: repeat(2, 1fr);
           }

           .footer-brand {
               grid-column: span 2;
               margin-bottom: 20px;
           }
       }

       @media (max-width: 600px) {
           .site-footer {
               padding: 10px 20px 20px 20px;
           }

           .footer-container {
               padding: 40px 30px 20px 30px;
           }

           .footer-top {
               grid-template-columns: 1fr;
           }

           .footer-brand {
               grid-column: span 1;
           }

           .footer-bottom {
               flex-direction: column;
               gap: 15px;
               text-align: center;
           }
       }

       /* --- CSS CHO MODAL ĐĂNG NHẬP/ĐĂNG KÝ --- */
       .modal-overlay {
           display: none;
           /* Mặc định ẩn */
           position: fixed;
           top: 0;
           left: 0;
           width: 100%;
           height: 100%;
           background-color: rgba(0, 0, 0, 0.5);
           /* Nền đen mờ */
           z-index: 1000;
           align-items: center;
           justify-content: center;
           backdrop-filter: blur(5px);
       }

       .modal-content {
           background-color: #FFFFFF;
           width: 100%;
           max-width: 400px;
           padding: 40px;
           border-radius: 30px;
           position: relative;
           box-shadow: 0 20px 50px rgba(0, 0, 0, 0.1);
           animation: slideUp 0.3s ease-out;
       }

       @keyframes slideUp {
           from {
               transform: translateY(30px);
               opacity: 0;
           }

           to {
               transform: translateY(0);
               opacity: 1;
           }
       }

       .close-modal {
           position: absolute;
           top: 20px;
           right: 25px;
           font-size: 28px;
           color: #8C8C8C;
           cursor: pointer;
           transition: color 0.3s;
       }

       .close-modal:hover {
           color: #333333;
       }

       .auth-tabs {
           display: flex;
           gap: 20px;
           margin-bottom: 30px;
           border-bottom: 2px solid #E8EBE4;
       }

       .tab-btn {
           background: none;
           border: none;
           font-size: 18px;
           font-weight: 700;
           color: #8C8C8C;
           padding-bottom: 10px;
           cursor: pointer;
           position: relative;
       }

       .tab-btn.active {
           color: #4B6B4A;
       }

       .tab-btn.active::after {
           content: '';
           position: absolute;
           bottom: -2px;
           left: 0;
           width: 100%;
           height: 2px;
           background-color: #4B6B4A;
       }

       .auth-form {
           display: none;
       }

       .auth-form.active-form {
           display: block;
       }

       .form-group {
           margin-bottom: 20px;
       }

       .form-group label {
           display: block;
           font-size: 14px;
           font-weight: 600;
           color: #333;
           margin-bottom: 8px;
       }

       .form-control {
           width: 100%;
           padding: 14px;
           border: 1px solid #E8EBE4;
           border-radius: 12px;
           font-size: 14px;
           background-color: #F9F9F4;
           outline: none;
           transition: all 0.4s cubic-bezier(0.25, 0.8, 0.25, 1);
           transform: scale(1);
       }

       .form-control:focus {
           border-color: #4B6B4A;
           background-color: #fff;
           transform: scale(1.02);
           box-shadow: 0 0 0 3px rgba(75, 107, 74, 0.1);
       }

       .form-options {
           display: flex;
           justify-content: space-between;
           align-items: center;
           font-size: 13px;
           margin-bottom: 20px;
       }

       .forgot-pw {
           color: #4B6B4A;
           text-decoration: none;
           font-weight: 600;
       }

       .btn-submit {
           width: 100%;
           background-color: #4B6B4A;
           color: white;
           border: none;
           padding: 14px;
           border-radius: 12px;
           font-size: 15px;
           font-weight: 700;
           cursor: pointer;
           transition: all 0.4s cubic-bezier(0.25, 0.8, 0.25, 1);
           transform: translateY(0);
           position: relative;
           overflow: hidden;
       }

       .btn-submit::before {
           content: '';
           position: absolute;
           top: 0;
           left: -100%;
           width: 100%;
           height: 100%;
           background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
           transition: left 0.6s;
       }

       .btn-submit:hover::before {
           left: 100%;
       }

       .btn-submit:hover {
           background-color: #3B5F39;
           transform: translateY(-2px);
           box-shadow: 0 8px 25px rgba(75, 107, 74, 0.3);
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
      /* KHUNG CỬA SỔ (Chỉ cho phép nhìn thấy 1 ảnh) */
        .hero-image-slider {
            flex: 1;
            width: 100%;
            max-width: 500px;
            height: 500px; /* Chiều cao cố định */
            border-radius: 40px;
            overflow: hidden; /* Cắt bỏ những ảnh bị tràn ra ngoài khung */
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.05);
        }

        /* ĐƯỜNG RAY (Chứa tất cả các ảnh nằm ngang) */
        .slider-track {
            display: flex;
            width: 100%;
            height: 100%;
            /* Hiệu ứng trượt mượt mà với easing tốt hơn */
            transition: transform 1.2s cubic-bezier(0.25, 0.8, 0.25, 1); 
        }

        /* TỪNG BỨC ẢNH */
        .slider-img {
            flex: 0 0 100%; /* Ép mỗi ảnh phải rộng đúng bằng 100% cái khung cửa sổ */
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        /* --- CSS CHO MENU DROP DOWN USER --- */
        .user-dropdown {
            position: absolute;
            top: 40px; /* Khoảng cách từ icon trở xuống */
            right: -10px; /* Canh lề phải */
            background-color: #FFFFFF;
            width: 220px;
            border-radius: 16px;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.1);
            padding: 10px 0;
            display: flex;
            flex-direction: column;
            
            /* Hiệu ứng ẩn và trượt mượt mà */
            opacity: 0;
            visibility: hidden;
            transform: translateY(15px);
            transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
            z-index: 2000;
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
            <a href="index.php" class="logo" style="text-decoration:none;">Modtra</a>
            <nav>
                <a href="index.php" class="active">Home</a>
                <a href="menu.php">Menu</a>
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

        <main class="hero" data-aos="fade-up" data-aos-duration="1000">
            <div class="hero-content" data-aos="fade-right" data-aos-delay="200">
                <span class="badge" data-aos="zoom-in" data-aos-delay="400">PREMIUM JAPANESE TEA</span>
                <h1>Find your zen<br>in every sip of<br><span class="highlight">Matcha</span></h1>
                <p>At Modtra, we bring the essence of Japanese tea blended with a modern lifestyle for an energized day.</p>
                <div class="buttons" data-aos="fade-up" data-aos-delay="600">
                    <a href="menu.php" class="btn btn-primary">Explore Menu</a>
                    <a href="#about" class="btn btn-secondary">About Us</a>
                </div>
            </div>

            <div class="hero-image-slider" data-aos="fade-left" data-aos-delay="300">
                <div class="slider-track" id="sliderTrack">
                    <img src="https://images.unsplash.com/photo-1515823064-d6e0c04616a7?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Matcha" class="slider-img active">
                    <img src="https://mostracoffee.com/cdn/shop/articles/Mostra_at_Home_-_Brewing_Basics_Vietnamese_Coffee_Landscape_2048x.jpg?v=1732476731" alt="Cold Brew" class="slider-img">
                    <img src="https://xukalovecake.com/thumbs/420x540x1/upload/product/anh-chup-man-hinh-2022-07-07-luc-150432-8418.png" alt="Salted Cream Matcha" class="slider-img">
                </div>
            </div>
        </main>

        <section id="about" class="about-section" data-aos="fade-up" data-aos-duration="1000">
            <div class="about-container">
                <div class="about-images" data-aos="fade-right" data-aos-delay="200">
                    <img src="https://cafebiz.cafebizcdn.vn/162123310254002176/2022/6/26/photo-1-1656228107294816976809.jpg" alt="Green Tea Leaves" class="img-left">
                    <img src="https://1phutsaigon.vn/wp-content/uploads/2024/06/DSC00908-scaled.jpg" alt="Rustic Space" class="img-right">
                </div>
                <div class="about-content" data-aos="fade-left" data-aos-delay="400">
                    <h2>About Modtra</h2>
                    <p class="desc">We believe every cup of tea is a journey back to tranquility. At Modtra, our strict ingredient selection from Uji, Kyoto, combined with artisanal craftsmanship, creates a cozy and refined tasting experience.</p>
                    <div class="features-list" data-aos="fade-up" data-aos-delay="600">
                        <div class="feature-item">
                            <div class="feature-icon">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z" /><path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12" /></svg>
                            </div>
                            <div class="feature-text">
                                <h3>Organic Ingredients</h3>
                                <p>100% pure green tea from Japan, no artificial flavors.</p>
                            </div>
                        </div>
                        <div class="feature-item">
                            <div class="feature-icon">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z" /></svg>
                            </div>
                            <div class="feature-text">
                                <h3>Handcrafted Brewing</h3>
                                <p>Every cup of matcha is traditionally whisked using a bamboo Chasen.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

       <section class="products-section" data-aos="fade-up" data-aos-duration="1000">
            <div class="products-header" data-aos="fade-down" data-aos-delay="200">
                <div class="header-text">
                    <h2>Signature Matcha</h2>
                    <p>The most loved beverages at Modtra</p>
                </div>
                <a href="matcha.php" class="view-all">
                    View All
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"></path><path d="m12 5 7 7-7 7"></path></svg>
                </a>
            </div>
            <div class="products-grid" data-aos="fade-up" data-aos-delay="400">
                <?php
                // SỬA LỖI 1: Đổi status = 1 thành status = 'Active'
                $sql_matcha = "SELECT * FROM products WHERE category_id = 0 AND status = 'Active' LIMIT 3";
                $result_matcha = $conn->query($sql_matcha);

                if ($result_matcha && $result_matcha->num_rows > 0) {
                    $delay = 200;
                    while($row = $result_matcha->fetch_assoc()) {
                ?>
                        <div class="product-card" data-aos="zoom-in" data-aos-delay="<?php echo $delay; ?>">
                            <div class="product-image">
                                <img src="uploads/<?php echo $row['image']; ?>" alt="<?php echo $row['name']; ?>">
                            </div>
                            <h3><?php echo $row['name']; ?></h3>
                            <p><?php echo $row['description'] ? $row['description'] : 'Exquisite flavor from Modtra.'; ?></p>
                            <div style="display:flex; justify-content:space-between; align-items:center;">
                                <span class="price"><?php echo number_format($row['price'], 0, ',', '.'); ?>đ</span>
                                <button class="btn-order" style="background:#4B6B4A; color:white; border:none; padding:8px 15px; border-radius:10px; cursor:pointer;">Add</button>
                            </div>
                        </div>
                <?php
                        $delay += 100;
                    }
                } else {
                    echo "<p style='grid-column: span 3; text-align: center; color: #8c8c8c;'>No Matcha products found.</p>";
                }
                ?>
            </div>
        </section>

        <section class="other-drinks-section" data-aos="fade-up" data-aos-duration="1000">
            <div class="section-header-center" data-aos="fade-down" data-aos-delay="200">
                <h2>Coffee & Other Beverages</h2>
                <p>Beyond matcha, we take pride in our artisan roasted coffee and seasonal fruit teas.</p>
            </div>
            <div class="drinks-grid" data-aos="fade-up" data-aos-delay="400">
                <?php
                // SỬA LỖI 1: Đổi p.status = 1 thành p.status = 'Active'
                $sql_other = "SELECT p.*, c.name as category_name FROM products p JOIN categories c ON p.category_id = c.id WHERE p.category_id != 1 AND p.status = 'Active' LIMIT 3";
                $result_other = $conn->query($sql_other);

                if ($result_other && $result_other->num_rows > 0) {
                    $delay = 200;
                    while($row = $result_other->fetch_assoc()) {
                ?>
                        <div class="drink-card" data-aos="flip-left" data-aos-delay="<?php echo $delay; ?>">
                            <div class="drink-image">
                                <img src="uploads/<?php echo $row['image']; ?>" alt="<?php echo $row['name']; ?>">
                            </div>
                            <div class="drink-meta">
                                <span class="category"><?php echo strtoupper($row['category_name']); ?></span>
                                <span class="tag">Signature</span>
                            </div>
                            <h3><?php echo $row['name']; ?></h3>
                            <p><?php echo $row['description'] ? $row['description'] : 'Signature drink from Modtra.'; ?></p>
                            <div style="display:flex; justify-content:space-between; align-items:center; margin-top:10px;">
                                <span class="price" style="font-weight:bold; color:#4B6B4A; font-size:16px;"><?php echo number_format($row['price'], 0, ',', '.'); ?>đ</span>
                                <button class="btn-order" style="background:#4B6B4A; color:white; border:none; padding:8px 15px; border-radius:10px; cursor:pointer;">Add</button>
                            </div>
                        </div>
                <?php
                        $delay += 100;
                    }
                } else {
                    echo "<p style='grid-column: span 3; text-align: center; color: #8c8c8c;'>No other drinks found.</p>";
                }
                ?>
            </div>
        </section>

        <footer class="site-footer" data-aos="fade-up" data-aos-duration="1000">
            <div class="footer-container">
                <div class="footer-top" data-aos="fade-up" data-aos-delay="200">
                    <div class="footer-brand">
                        <h3>Modtra</h3>
                        <p>Bringing the tranquil atmosphere of Kyoto into modern life. We are dedicated to crafting original values from green tea.</p>
                        <div class="social-icons">
                            <a href="#"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="2" y1="12" x2="22" y2="12"></line><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path></svg></a>
                            <a href="#"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="4" width="20" height="16" rx="2"></rect><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"></path></svg></a>
                        </div>
                    </div>
                    <div class="footer-links">
                        <h4>Menu</h4>
                        <ul>
                            <li><a href="matcha.php">Matcha Latte</a></li>
                            <li><a href="matcha.php">Pure Matcha</a></li>
                            <li><a href="cafe.php">Artisan Coffee</a></li>
                        </ul>
                    </div>
                    <div class="footer-links">
                        <h4>Support</h4>
                        <ul>
                            <li><a href="#">About Us</a></li>
                            <li><a href="#">Privacy Policy</a></li>
                            <li><a href="#">Terms of Use</a></li>
                        </ul>
                    </div>
                    <div class="footer-contact">
                        <h4>Store</h4>
                        <p>Pham Nhu Tang, Thanh Khe, Da Nang</p>
                        <p>Hotline: 0387823514</p>
                    </div>
                </div>
                <div class="footer-bottom" data-aos="fade-in" data-aos-delay="400">
                    <p>&copy; 2024 Modtra Coffee & Matcha. The essence of Japanese tea.</p>
                    <div class="footer-bottom-right">
                        <span>Designed for Zen</span>
                        <span>Vietnam 2026</span>
                    </div>
                </div>
            </div>
        </footer>
    </div> <div id="authModal" class="modal-overlay">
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
     <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    
    <script src="https://cdn.jsdelivr.net/npm/@emailjs/browser@3/dist/email.min.js"></script>
  <script>
        document.addEventListener('DOMContentLoaded', function() {
            
            // --- INITIALIZE EMAILJS ---
            emailjs.init("rjz4hZ1-ywK25t-J2"); 

            // --- LOADING ANIMATION ---
            const loadingOverlay = document.getElementById('loadingOverlay');
            if (loadingOverlay) {
                setTimeout(() => {
                    loadingOverlay.classList.add('hide');
                    setTimeout(() => { loadingOverlay.style.display = 'none'; }, 800);
                }, 1000);
            }

            // --- HERO IMAGE SLIDER ---
            const track = document.getElementById('sliderTrack');
            const slides = document.querySelectorAll('.slider-img');
            let currentSlide = 0;
            let isTransitioning = false;

            if (track && slides.length > 0) {
                setInterval(() => {
                    if (isTransitioning) return;
                    isTransitioning = true;
                    currentSlide = (currentSlide + 1) % slides.length;
                    track.style.transform = `translateX(-${currentSlide * 100}%)`;
                    setTimeout(() => { isTransitioning = false; }, 1200);
                }, 5000);
            }

            // --- SEARCH API LOGIC ---
            const searchOverlay = document.getElementById('searchModalOverlay');
            const searchInput = document.getElementById('searchInput');
            const resultsBox = document.getElementById('searchResults');

            document.getElementById('searchIcon').addEventListener('click', () => {
                searchOverlay.style.display = 'flex';
                setTimeout(() => searchInput.focus(), 100);
            });

            const hideSearch = () => { searchOverlay.style.display = 'none'; };
            document.querySelector('.close-search').addEventListener('click', hideSearch);
            searchOverlay.addEventListener('click', (e) => { if (e.target === searchOverlay) hideSearch(); });

            searchInput.addEventListener('input', function () {
                const keyword = this.value.trim();
                if (keyword === '') {
                    resultsBox.innerHTML = '<p class="search-hint">Hint: Matcha Latte, Cold Brew...</p>';
                    return;
                }
                fetch(`search_api.php?keyword=${encodeURIComponent(keyword)}`)
                    .then(res => res.json())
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
                    }).catch(err => console.log(err));
            });

            // --- CART LOGIC ---
            let cart = JSON.parse(localStorage.getItem('modtraCart')) || [];
            const cartSidebar = document.querySelector('.cart-sidebar');
            const cartOverlaySidebar = document.getElementById('cartSidebarOverlay');
            const cartBadge = document.querySelector('.cart-badge');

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
                cartOverlaySidebar.style.visibility = 'visible';
                cartOverlaySidebar.style.opacity = '1';
                cartSidebar.style.transform = 'translateX(0)';
            };

            const closeCart = () => {
                cartSidebar.style.transform = 'translateX(100%)';
                cartOverlaySidebar.style.opacity = '0';
                setTimeout(() => cartOverlaySidebar.style.visibility = 'hidden', 300);
            };

            document.getElementById('cartIcon').addEventListener('click', openCart);
            document.querySelector('.close-cart').addEventListener('click', closeCart);
            cartOverlaySidebar.addEventListener('click', (e) => { if (e.target === cartOverlaySidebar) closeCart(); });

            // Add to Cart Event Delegation
            document.addEventListener('click', function (e) {
                const btn = e.target.closest('.btn-order');
                if (!btn) return;
                e.preventDefault();

                btn.style.transform = 'scale(0.95)';
                setTimeout(() => { btn.style.transform = ''; }, 150);

                const card = btn.closest('.product-card') || btn.closest('.drink-card');
                if (!card) return;

                const name = card.querySelector('h3').innerText;
                const img = card.querySelector('img').src;
                const priceText = card.querySelector('.price').innerText;
                const price = parseInt(priceText.replace(/\D/g, ''));

                const existingItem = cart.find(item => item.name === name);
                if (existingItem) existingItem.qty += 1;
                else cart.push({ name, img, price, qty: 1 });

                renderCart();
                openCart();

                Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: 'Added to cart!', showConfirmButton: false, timer: 1500, background: '#2d3748', color: '#fff' });
            });

            // --- AUTH & MODAL LOGIC ---
            const authModal = document.getElementById('authModal');
            const userIcon = document.getElementById('userIcon');
            const closeAuthBtn = document.querySelector('#authModal .close-modal');
            const userDropdown = document.getElementById('userDropdown');
            const userNameDisplay = document.getElementById('userNameDisplay');

            userIcon.addEventListener('click', (e) => {
                e.stopPropagation();
                const loggedInUser = localStorage.getItem('modtra_current_user');
                if (loggedInUser) {
                    if (authModal) authModal.style.display = 'none'; 
                    userDropdown.classList.toggle('show');
                } else {
                    if (userDropdown) userDropdown.classList.remove('show');
                    if (authModal) authModal.style.display = 'flex';
                }
            });

            document.addEventListener('click', function(e) {
                if (userDropdown && !userDropdown.contains(e.target) && e.target !== userIcon) {
                    userDropdown.classList.remove('show');
                }
            });

            const closeAuthModal = () => { if (authModal) authModal.style.display = 'none'; };
            if (closeAuthBtn) closeAuthBtn.addEventListener('click', closeAuthModal);
            if (authModal) authModal.addEventListener('click', (e) => { if (e.target === authModal) closeAuthModal(); });

            const tabLogin = document.getElementById('tabLogin');
            const tabRegister = document.getElementById('tabRegister');
            const formLogin = document.getElementById('formLogin');
            const formRegister = document.getElementById('formRegister');

            if (tabLogin) tabLogin.addEventListener('click', () => {
                tabLogin.classList.add('active');
                tabRegister.classList.remove('active');
                formLogin.classList.add('active-form');
                formRegister.classList.remove('active-form');
            });

            if (tabRegister) tabRegister.addEventListener('click', () => {
                tabRegister.classList.add('active');
                tabLogin.classList.remove('active');
                formRegister.classList.add('active-form');
                formLogin.classList.remove('active-form');
            });

            // --- LOGIN API ---
            if (formLogin) {
                formLogin.addEventListener('submit', function(e) {
                    e.preventDefault(); 
                    const emailInput = this.querySelector('input[type="email"]').value;
                    const passwordInput = this.querySelector('input[type="password"]').value;
                    const submitBtn = this.querySelector('.btn-submit');
                    const originalText = submitBtn.innerText;
                    
                    submitBtn.innerText = 'Logging in...';
                    submitBtn.disabled = true;

                    fetch('login_api.php', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({ email: emailInput, password: passwordInput })
                    })
                    .then(response => response.json())
                    .then(data => {
                        submitBtn.innerText = originalText;
                        submitBtn.disabled = false;
                        if (data.status === 'success') {
                            localStorage.setItem('modtra_current_user', data.data.email);
                            localStorage.setItem('modtra_user_name', data.data.name);
                            Swal.fire({ icon: 'success', title: 'Login Successful!', text: 'Welcome back!', timer: 1500, showConfirmButton: false });
                            closeAuthModal();
                            checkUserLogin();
                            this.reset();
                        } else {
                            Swal.fire({ icon: 'error', title: 'Login Failed', text: data.message, confirmButtonColor: '#4B6B4A' });
                        }
                    })
                    .catch(error => {
                        submitBtn.innerText = originalText;
                        submitBtn.disabled = false;
                        Swal.fire({ icon: 'error', title: 'Error', text: 'Could not connect to the server.', confirmButtonColor: '#4B6B4A' });
                    });
                });
            }

            // --- REGISTER API ---
            if (formRegister) {
                formRegister.addEventListener('submit', function(e) {
                    e.preventDefault(); 
                    const newName = document.getElementById('regName').value.trim();
                    const newEmail = document.getElementById('regEmail').value.trim();
                    const newPassword = document.getElementById('regPassword').value;
                    const submitBtn = this.querySelector('button[type="submit"]');
                    const originalBtnText = submitBtn.innerText;
                    
                    // --- STRICT PASSWORD VALIDATION ---
                    const passwordRegex = /^[A-Z](?=.*\d)(?=.*[@#!$%*]).{7,}$/;
                    if (!passwordRegex.test(newPassword)) {
                        Swal.fire({
                            title: 'Weak Password',
                            text: 'Password must be at least 8 characters long, start with a Capital letter, and include at least one number and one special character (@#!$%*).',
                            icon: 'warning',
                            confirmButtonColor: '#4B6B4A'
                        });
                        return; // Stops the form from submitting!
                    }
                    // ----------------------------------

                    submitBtn.innerText = "Processing...";
                    submitBtn.disabled = true;

                    fetch('register_api.php', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({ fullName: newName, email: newEmail, password: newPassword })
                    })
                    .then(response => response.json()) 
                    .then(data => {
                        submitBtn.innerText = originalBtnText;
                        submitBtn.disabled = false;
                        if (data.status === 'success') {
                            Swal.fire({ icon: 'success', title: 'Registration Successful!', text: data.message, timer: 2000, showConfirmButton: false })
                            .then(() => {
                                if (tabLogin) tabLogin.click();
                                if (formLogin) {
                                    const loginEmailInput = formLogin.querySelector('input[type="email"]');
                                    if (loginEmailInput) loginEmailInput.value = newEmail;
                                }
                                formRegister.reset();
                            });
                        } else {
                            Swal.fire({ icon: 'error', title: 'Registration Failed', text: data.message, confirmButtonColor: '#4B6B4A' });
                        }
                    })
                    .catch(error => {
                        submitBtn.innerText = originalBtnText;
                        submitBtn.disabled = false;
                        Swal.fire({ icon: 'error', title: 'Connection Error', text: 'Could not connect to the server.', confirmButtonColor: '#4B6B4A' });
                    });
                });
            }

            // --- FORGOT PASSWORD LOGIC ---
            const btnForgotPass = document.querySelector('.forgot-pw');
            if (btnForgotPass) {
                btnForgotPass.addEventListener('click', async (e) => {
                    e.preventDefault();
                    closeAuthModal(); // Hide the login modal to focus on resetting

                    // 1. Ask the user for their email address
                    const { value: email } = await Swal.fire({
                        title: 'Reset Password',
                        input: 'email',
                        inputLabel: 'Enter your registered email address',
                        inputPlaceholder: 'yourname@example.com',
                        showCancelButton: true,
                        confirmButtonColor: '#4B6B4A'
                    });

                    if (!email) return;

                    Swal.fire({ title: 'Checking Database...', allowOutsideClick: false, didOpen: () => { Swal.showLoading(); } });

                    try {
                        // 2. Ask Backend to generate an OTP
                        const response = await fetch('api_forgot_password.php', {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json' },
                            body: JSON.stringify({ action: 'request_reset', email: email })
                        });
                        const data = await response.json();

                        if (data.dev_otp) {
                            Swal.fire({ title: 'Sending Secure Code...', allowOutsideClick: false, didOpen: () => { Swal.showLoading(); } });
                            
                            // 3. Send OTP using your existing EmailJS setup
                            await emailjs.send("service_tl6pkcc", "template_nwz3tld", {
                                to_email: email,
                                passcode: data.dev_otp,
                                time: new Date(new Date().getTime() + 10 * 60000).toLocaleTimeString('en-US')
                            });
                            console.log("DEV OTP:", data.dev_otp); // For testing
                        } else if (data.status === 'error') {
                            Swal.fire('Notice', data.message, 'info');
                            return;
                        }

                        // 4. Prompt user to enter the OTP and their New Secure Password
                        const { value: formValues } = await Swal.fire({
                            title: 'Check your email',
                            html: `
                                <p style="font-size: 14px; margin-bottom: 15px;">We sent a 6-digit code to <strong>${email}</strong>.</p>
                                <input id="swal-otp" class="swal2-input" placeholder="Enter 6-digit OTP" maxlength="6" style="text-align: center; letter-spacing: 5px; font-weight: bold; font-size: 20px;">
                                <input id="swal-new-pass" type="password" class="swal2-input" placeholder="Create New Password" style="margin-top: 10px;">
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
                                
                                // Strict frontend password validation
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

                            // 5. Send OTP and New Password to Backend to save
                            const resetRes = await fetch('api_forgot_password.php', {
                                method: 'POST',
                                headers: { 'Content-Type': 'application/json' },
                                body: JSON.stringify({ action: 'reset_password', email: email, otp: formValues.otp, newPassword: formValues.newPass })
                            });
                            const resetData = await resetRes.json();

                            if (resetData.status === 'success') {
                                Swal.fire('Success!', resetData.message, 'success').then(() => {
                                    if (authModal) authModal.style.display = 'flex'; // Open the login window so they can test it!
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
            }

            // --- LOGOUT ---
            document.getElementById('btnLogout').addEventListener('click', function(e) {
                e.preventDefault();
                localStorage.removeItem('modtra_current_user');
                localStorage.removeItem('modtra_user_name');
                window.location.reload();
            });

            // --- CHECK UI STATE ---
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

            // Init
            checkUserLogin();
            renderCart();
            AOS.init({ duration: 800, once: true, offset: 100, easing: 'cubic-bezier(0.25, 0.8, 0.25, 1)' });
        });
    </script>
</body>