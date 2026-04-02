<?php
session_start();
include 'connect.php'; // Connect to database
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact - Modtra Premium Tea & Coffee</title>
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

  /* --- CONTACT SECTION --- */
  .contact-section {
      display: flex;
      gap: 60px;
      margin-bottom: 80px;
      align-items: flex-start;
      position: relative;
      overflow: hidden;
      animation: sectionGlide 0.9s ease-out 0.2s forwards;
      opacity: 0;
      transform: translateY(20px);
  }

  @keyframes sectionGlide {
      to { opacity: 1; transform: translateY(0); }
  }

  .contact-section::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background-image: url('https://images.unsplash.com/photo-1559056199-641a0ac8b55e?q=80&w=800&auto=format&fit=crop');
      background-size: cover;
      background-position: center;
      background-attachment: fixed;
      opacity: 0.03;
      z-index: 1;
  }

  /* Cột Thông tin */
  .contact-info {
      flex: 1;
      position: relative;
      z-index: 2;
  }

  .contact-info h1 {
      font-size: 40px;
      font-weight: 700;
      background: linear-gradient(120deg, #4B6B4A, #19A3A3, #4B6B4A);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      text-shadow: 0 4px 25px rgba(75, 107, 74, 0.3);
      margin-bottom: 20px;
      line-height: 1.2;
      opacity: 0;
      transform: translateY(15px);
      animation: titleEntrance 0.8s ease forwards;
  }

  @keyframes titleEntrance {
      to { opacity: 1; transform: translateY(0); }
  }

  .contact-info>p {
      font-size: 16px;
      line-height: 1.7;
      color: #666666;
      margin-bottom: 40px;
      max-width: 90%;
  }

  .info-list {
      display: flex;
      flex-direction: column;
      gap: 30px;
  }

  .info-item {
      display: flex;
      align-items: flex-start;
      gap: 20px;
      transition: all 0.4s cubic-bezier(0.25, 0.8, 0.25, 1);
      cursor: pointer;
  }

  .info-item:hover {
      transform: translateX(10px);
  }

  .info-item:hover .icon-box {
      transform: scale(1.1);
      background-color: #4B6B4A;
      color: white;
  }

  .icon-box {
      width: 50px;
      height: 50px;
      background-color: #D3E7CE;
      color: #3B5F39;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
      transition: all 0.4s cubic-bezier(0.25, 0.8, 0.25, 1);
  }

  .icon-box svg {
      width: 24px;
      height: 24px;
  }

  .info-text h4 {
      font-size: 16px;
      font-weight: 700;
      color: #333333;
      margin-bottom: 5px;
  }

  .info-text p {
      font-size: 15px;
      color: #666666;
      line-height: 1.5;
  }

  /* Cột Form điền thông tin */
  .contact-form-wrapper {
      flex: 1;
      background-color: #FFFFFF;
      padding: 50px 40px;
      border-radius: 40px;
      box-shadow: 0 20px 40px rgba(0, 0, 0, 0.03);
      position: relative;
      z-index: 2;
      opacity: 0;
      transform: translateX(30px);
      transition: all 0.8s ease;
      animation: formFadeIn 0.9s ease forwards 0.3s;
  }

  @keyframes formFadeIn {
      to { opacity: 1; transform: translateX(0); }
  }

  .contact-form-wrapper h3 {
      font-size: 24px;
      color: #2D3B2D;
      margin-bottom: 30px;
  }

  .form-group {
      margin-bottom: 20px;
  }

  .form-group label {
      display: block;
      font-size: 14px;
      font-weight: 600;
      color: #333333;
      margin-bottom: 8px;
  }

  .form-control {
      width: 100%;
      padding: 15px 20px;
      border: 1px solid #E8EBE4;
      border-radius: 16px;
      font-size: 15px;
      color: #333333;
      background-color: #F9F9F4;
      transition: all 0.4s cubic-bezier(0.25, 0.8, 0.25, 1);
  }

  .form-control:focus {
      outline: none;
      border-color: #4B6B4A;
      background-color: #FFFFFF;
  }

  textarea.form-control {
      resize: vertical;
      min-height: 120px;
  }

  .btn-submit {
      width: 100%;
      background-color: #4B6B4A;
      color: white;
      border: none;
      padding: 16px;
      border-radius: 16px;
      font-size: 16px;
      font-weight: 700;
      cursor: pointer;
      transition: all 0.4s cubic-bezier(0.25, 0.8, 0.25, 1);
      position: relative;
      overflow: hidden;
      margin-top: 10px;
  }

  .btn-submit::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.4), transparent);
      transition: left 0.6s cubic-bezier(0.25, 0.8, 0.25, 1);
  }

  .btn-submit:hover::before {
      left: 100%;
  }

  .btn-submit:hover {
      background-color: #3B5F39;
      transform: translateY(-2px);
      box-shadow: 0 5px 15px rgba(75, 107, 74, 0.3);
  }

  /* --- MAP PLACEHOLDER --- */
  .map-container {
      width: 100%;
      height: 400px;
      border-radius: 40px;
      overflow: hidden;
      margin-bottom: 80px;
      background-color: #E8EBE4;
  }

  .map-container iframe {
      width: 100%;
      height: 100%;
      border: none;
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
      .contact-section {
          flex-direction: column;
      }

      .contact-info,
      .contact-form-wrapper {
          width: 100%;
      }

      nav {
          display: none;
      }
  }

  @media (max-width: 600px) {
      .contact-form-wrapper {
          padding: 30px 20px;
      }

      .map-container {
          height: 300px;
          border-radius: 20px;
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

        @keyframes fadeInPage {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
</head>

<body>

    <!-- Loading Screen -->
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
                <a href="cafe.php">Coffee</a>
                <a href="contact.php" class="active">Contact</a>
            </nav>
            <div class="icons">
                <svg id="searchIcon" style="cursor: pointer;" fill="none" stroke="currentColor" stroke-width="2"
                    viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>

                <div style="position: relative; display: flex; align-items: center;">
                    <svg id="cartIcon" style="cursor: pointer; width: 20px; height: 20px;" fill="none"
                        stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                    </svg>
                    <span class="cart-badge" style="display: none;">0</span>
                </div>
                <svg id="userIcon" style="cursor: pointer;" fill="none" stroke="currentColor" stroke-width="2"
                    viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2">
                    </path>
                    <circle cx="12" cy="7" r="4"></circle>
                </svg>

            </div>
        </header>

        <main>
            <section class="contact-section" data-aos="fade-up" data-aos-duration="1000">
                <div class="contact-info" data-aos="fade-right" data-aos-delay="200">
                    <h1 data-aos="fade-down" data-aos-delay="300">Visit the World<br>of Modtra</h1>
                    <p data-aos="fade-up" data-aos-delay="400">Have questions, feedback, or want to reserve a table? Leave us a message or reach out directly via the channels below. Modtra is always ready to listen.</p>

                    <div class="info-list" data-aos="fade-up" data-aos-delay="500">
                        <div class="info-item" data-aos="slide-right" data-aos-delay="200">
                            <div class="icon-box">
                                <svg fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" viewBox="0 0 24 24">
                                    <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                                    <circle cx="12" cy="10" r="3"></circle>
                                </svg>
                            </div>
                            <div class="info-text">
                                <h4>Address</h4>
                                <p>Pham Nhu Tang, Thanh Khe, Da Nang</p>
                            </div>
                        </div>

                        <div class="info-item" data-aos="slide-right" data-aos-delay="300">
                            <div class="icon-box">
                                <svg fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" viewBox="0 0 24 24">
                                    <path
                                        d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z">
                                    </path>
                                </svg>
                            </div>
                            <div class="info-text">
                                <h4>Phone</h4>
                                <p>+84 387 823 514</p>
                            </div>
                        </div>

                        <div class="info-item" data-aos="slide-right" data-aos-delay="400">
                            <div class="icon-box">
                                <svg fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" viewBox="0 0 24 24">
                                    <path
                                        d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z">
                                    </path>
                                    <polyline points="22,6 12,13 2,6"></polyline>
                                </svg>
                            </div>
                            <div class="info-text">
                                <h4>Email</h4>
                                <p>Richard104d@gmail.com</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="contact-form-wrapper" data-aos="fade-left" data-aos-delay="300">
                    <h3 data-aos="fade-down" data-aos-delay="400">Send us a Message</h3>
                    <form action="#" method="POST" data-aos="fade-up" data-aos-delay="500">
                        <div class="form-group">
                            <label for="name">Full Name</label>
                            <input type="text" id="name" class="form-control" placeholder="Enter your name" required>
                        </div>
                        <div class="form-group">
                            <label for="phone">Phone Number</label>
                            <input type="tel" id="phone" class="form-control" placeholder="Enter your phone number" required>
                        </div>
                        <div class="form-group">
                            <label for="message">Message</label>
                            <textarea id="message" class="form-control" placeholder="What would you like to tell us?"
                                required></textarea>
                        </div>
                        <button type="submit" class="btn-submit">Send Message</button>
                    </form>
                </div>
            </section>

            <div class="map-container" data-aos="zoom-in" data-aos-delay="200">
                <iframe
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d15335.882483121517!2d108.17290805!3d16.0669149!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x31421903c7ea1b51%3A0x67605e552c64b638!2zVGhhbmggS2jDqiwgxJDDoCBO4bq1bmcsIFZp4buHdCBOYW0!5e0!3m2!1svi!2s!4v1700000000000!5m2!1svi!2s"
                    allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
        </main>
    </div>
    <script src="../js/index.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <div id="searchModalOverlay" class="search-overlay">
        <div class="search-modal-content">
            <div class="search-header">
                <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
                <input type="text" id="searchInput" placeholder="Search beverages, desserts..." autocomplete="off">
                <span class="close-search">&times;</span>
            </div>
            <div class="search-results" id="searchResults">
                <p class="search-hint">Try: Matcha Latte, Cold Brew, Bac Xiu...</p>
            </div>
        </div>
    </div>

    <div id="cartSidebarOverlay" class="cart-overlay">
        <div class="cart-sidebar">
            <div class="cart-header">
                <h3>Your Cart</h3>
                <span class="close-cart">&times;</span>
            </div>
            <div class="cart-items" id="cartItemsContainer">
            </div>
            <div class="cart-footer">
                <div class="cart-total">
                    <span>Total:</span>
                    <span class="total-price" id="cartTotalPrice">0đ</span>
                </div>
                <p class="cart-note">Shipping will be calculated at checkout.</p>
                <button class="btn-checkout"
                    onclick="Swal.fire({title: 'Checkout', text: 'Redirecting to payment gateway...', icon: 'info', confirmButtonColor: '#4B6B4A'})">Proceed
                    to Checkout</button>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        // --- A. XỬ LÝ TÌM KIẾM ---
        const productsDB = [
            { name: "Matcha Latte Đá", price: "65.000đ", img: "https://images.unsplash.com/photo-1515823662972-da6a2e4d3002?q=80&w=200&auto=format&fit=crop", link: "menu.html" },
            { name: "Matcha Kem Muối", price: "72.000đ", img: "https://images.unsplash.com/photo-1596803244618-8dbee441d70b?q=80&w=200&auto=format&fit=crop", link: "menu.html" },
            { name: "Matcha Socola", price: "75.000đ", img: "https://images.unsplash.com/photo-1620589125156-fd5028c5e05b?q=80&w=200&auto=format&fit=crop", link: "menu.html" },
            { name: "Cold Brew Sữa Hạnh Nhân", price: "55.000đ", img: "https://images.unsplash.com/photo-1517701550927-30cfcb64ac45?q=80&w=200&auto=format&fit=crop", link: "cafe.html" },
            { name: "Trà Đào Cam Sả", price: "50.000đ", img: "https://images.unsplash.com/photo-1556679343-c7306c1976bc?q=80&w=200&auto=format&fit=crop", link: "menu.html" },
            { name: "Bạc Xỉu Modtra", price: "45.000đ", img: "https://images.unsplash.com/photo-1572442388796-11668aa44f7b?q=80&w=200&auto=format&fit=crop", link: "cafe.html" }
        ];

        const searchOverlay = document.getElementById('searchModalOverlay');
        document.getElementById('searchIcon').addEventListener('click', () => {
            searchOverlay.style.display = 'flex';
            setTimeout(() => document.getElementById('searchInput').focus(), 100);
        });

        const hideSearch = () => { searchOverlay.style.display = 'none'; };
        document.querySelector('.close-search').addEventListener('click', hideSearch);
        searchOverlay.addEventListener('click', (e) => { if (e.target === searchOverlay) hideSearch(); });

        document.getElementById('searchInput').addEventListener('input', function () {
            const keyword = this.value.toLowerCase().trim();
            const resultsBox = document.getElementById('searchResults');

            if (keyword === '') {
                resultsBox.innerHTML = '<p class="search-hint">Try: Matcha Latte, Cold Brew, Bac Xiu...</p>';
                return;
            }

            const filtered = productsDB.filter(p => p.name.toLowerCase().includes(keyword));
            if (filtered.length === 0) {
                resultsBox.innerHTML = '<p class="search-hint" style="color:#E74C3C;">No matching products found.</p>';
            } else {
                resultsBox.innerHTML = filtered.map(p => `
                    <a href="${p.link}" class="search-item">
                        <img src="${p.img}" alt="${p.name}">
                        <div class="search-item-info">
                            <h4>${p.name}</h4><p>${p.price}</p>
                        </div>
                    </a>`).join('');
            }
        });

        // --- B. XỬ LÝ GIỎ HÀNG ĐỒNG BỘ LOCALSTORAGE ---
        let cart = JSON.parse(localStorage.getItem('modtraCart')) || [];
        const cartOverlay = document.getElementById('cartSidebarOverlay');
        const cartSidebar = document.querySelector('.cart-sidebar');
        const cartBadge = document.querySelector('.cart-badge');

        function renderCart() {
            const container = document.getElementById('cartItemsContainer');
            let totalPrice = 0; let totalItems = 0;
            container.innerHTML = '';

            if (cart.length === 0) {
                container.innerHTML = '<p style="text-align:center; color:#8c8c8c; margin-top:30px;">Your cart is empty.</p>';
            } else {
                cart.forEach((item, index) => {
                    totalPrice += item.price * item.qty;
                    totalItems += item.qty;
                    container.innerHTML += `
                        <div class="cart-item">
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
                            <button class="remove-item" onclick="removeItem(${index})"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg></button>
                        </div>`;
                });
            }

            cartBadge.innerText = totalItems;
            cartBadge.style.display = totalItems > 0 ? 'flex' : 'none';
            document.getElementById('cartTotalPrice').innerText = totalPrice.toLocaleString('vi-VN') + 'đ';
            localStorage.setItem('modtraCart', JSON.stringify(cart));
        }

        window.updateQty = function (index, change) {
            cart[index].qty += change;
            if (cart[index].qty <= 0) cart.splice(index, 1);
            renderCart();
        };

        window.removeItem = function (index) {
            cart.splice(index, 1);
            renderCart();
        };

        const openCart = () => {
            cartOverlay.style.visibility = 'visible';
            cartOverlay.style.opacity = '1';
            cartSidebar.style.transform = 'translateX(0)';
        };

        const closeCart = () => {
            cartSidebar.style.transform = 'translateX(100%)';
            cartOverlay.style.opacity = '0';
            setTimeout(() => cartOverlay.style.visibility = 'hidden', 300);
        };

        document.getElementById('cartIcon').addEventListener('click', openCart);
        document.querySelector('.close-cart').addEventListener('click', closeCart);
        cartOverlay.addEventListener('click', (e) => { if (e.target === cartOverlay) closeCart(); });

        // Ủy quyền sự kiện (Thêm vào giỏ) hoạt động trên mọi trang
        document.addEventListener('click', function (e) {
            const btn = e.target.closest('.add-to-cart, .btn-order');
            if (!btn) return;
            e.preventDefault();

            const card = btn.closest('.menu-item') || btn.closest('.product-card');
            if (!card) return;

            const name = card.querySelector('h3, .item-name').innerText;
            const img = card.querySelector('img').src;
            const priceText = card.querySelector('.price, .item-price').innerText;
            const price = parseInt(priceText.replace(/\D/g, ''));

            const existingItem = cart.find(item => item.name === name);
            if (existingItem) existingItem.qty += 1;
            else cart.push({ name, img, price, qty: 1 });

            renderCart();
            openCart();

            Swal.fire({
                title: 'Added to cart!',
                text: name,
                icon: 'success',
                timer: 1500,
                showConfirmButton: false
            });
        });

        // Render giỏ hàng ngay khi tải trang
        renderCart();
        
    </script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        // Khởi tạo AOS với cấu hình nâng cao
        AOS.init({
            duration: 800,
            once: true,
            offset: 100,
            easing: 'cubic-bezier(0.25, 0.8, 0.25, 1)'
        });

        // Ẩn loading screen khi trang đã load
        window.addEventListener('load', function() {
            const loading = document.getElementById('loadingOverlay');
            if (loading) {
                setTimeout(() => {
                    loading.style.opacity = '0';
                    setTimeout(() => {
                        loading.style.display = 'none';
                    }, 500);
                }, 1000);
            }
        });

        // Thêm hiệu ứng cho form submit
        document.addEventListener('DOMContentLoaded', function() {
            const contactForm = document.querySelector('.contact-form-wrapper form');
            
            if (contactForm) {
                contactForm.addEventListener('submit', function(e) {
                    e.preventDefault();
                    
                    const btnSubmit = this.querySelector('.btn-submit');
                    const originalText = btnSubmit.textContent;
                    
                    // Loading effect
                    btnSubmit.textContent = 'Sending...';
                    btnSubmit.disabled = true;
                    btnSubmit.style.transform = 'scale(0.95)';
                    
                    // Simulate form sending
                    setTimeout(() => {
                        btnSubmit.textContent = originalText;
                        btnSubmit.disabled = false;
                        btnSubmit.style.transform = '';
                        
                        // Hiển thị thông báo thành công
                        Swal.fire({
                            title: 'Thank you!',
                            text: 'We have received your message and will contact you as soon as possible.',
                            icon: 'success',
                            timer: 3000,
                            showConfirmButton: false,
                            toast: true,
                            position: 'top-end',
                            background: '#2d3748',
                            color: '#fff'
                        });
                        
                        // Reset form
                        this.reset();
                    }, 2000);
                });
            }
        });

        // Smooth scroll cho các liên kết nội bộ
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
    </script>
</body>
</html>