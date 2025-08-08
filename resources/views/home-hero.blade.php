<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DND COMPUTERS - Your Trusted Tech Shop</title>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />

    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <script src="https://unpkg.com/alpinejs" defer></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 0;
            background-color: #000;
            overflow-x: hidden;
        }

        /* Navigation Styles */
        .navbar-custom {
            background: transparent !important;
            transition: all 0.3s ease;
            padding: 1rem 0;
        }

        .navbar-custom.scrolled {
            background: rgba(0, 0, 0, 0.95) !important;
            backdrop-filter: blur(10px);
        }

        .navbar-brand {
            font-weight: 700;
            font-size: 1.8rem;
            color: #fff !important;
            text-decoration: none;
        }

        .navbar-nav .nav-link {
            color: #fff !important;
            font-weight: 500;
            margin: 0 0.5rem;
            padding: 0.5rem 1rem !important;
            border-radius: 25px;
            transition: all 0.3s ease;
            position: relative;
        }

        .navbar-nav .nav-link:hover,
        .navbar-nav .nav-link.active {
            color: #ffc107 !important;
            background-color: rgba(255, 193, 7, 0.1);
        }

        .navbar-nav .nav-link.active {
            background-color: rgba(255, 193, 7, 0.2);
        }

        .navbar-icons {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .navbar-icons span {
            color: #fff !important;
            cursor: pointer;
            transition: all 0.3s ease;
            padding: 0.5rem;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .navbar-icons span:hover {
            color: #ffc107 !important;
            background-color: rgba(255, 193, 7, 0.1);
            transform: scale(1.1);
        }

        .navbar-icons svg {
            color: inherit;
            transition: color 0.3s ease;
        }

        .login-btn {
            background-color: #ffc107;
            color: #000;
            border: none;
            padding: 0.5rem 1.5rem;
            border-radius: 25px;
            font-weight: 600;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }

        .login-btn:hover {
            background-color: #ffb400;
            color: #000;
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(255, 193, 7, 0.3);
        }

        /* Products Dropdown Overlay */
        .products-overlay {
            position: fixed;
            top: -100%;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.7);
            z-index: 2400;
            backdrop-filter: blur(4px);
            transition: top 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        }

        .products-overlay.active {
            top: 0;
        }

        /* Products Dropdown Container */
        .products-dropdown {
            position: fixed;
            top: 90px;
            left: 50%;
            transform: translateX(-50%) translateY(-30px);
            width: 90%;
            max-width: 800px;
            background: rgba(20, 20, 20, 0.95);
            border-radius: 15px;
            padding: 40px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.4);
            z-index: 2500;
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.4s ease, transform 0.4s ease;
        }

        .products-dropdown.active {
            opacity: 1;
            pointer-events: auto;
            transform: translateX(-50%) translateY(0);
        }
        .products-dropdown.closing {
            opacity: 0;
            pointer-events: none;
            transform: translateX(-50%) translateY(-30px);
        }

        /* Close Products Button */
        .close-products {
            position: absolute;
            top: 15px;
            right: 20px;
            background: none;
            border: none;
            color: #fff;
            font-size: 24px;
            cursor: pointer;
            transition: color 0.3s ease;
        }

        .close-products:hover {
            color: #ffc107;
        }

        /* Products Grid */
        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }

        .product-category {
            background: rgba(40, 40, 40, 0.6);
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            transition: all 0.3s ease;
            cursor: pointer;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .product-category:hover {
            background: rgba(60, 60, 60, 0.8);
            border-color: #ffc107;
            transform: translateY(-2px);
        }

        .product-category h4 {
            color: #ffc107;
            margin-bottom: 10px;
            font-size: 1.1rem;
            font-weight: 600;
        }

        .product-category p {
            color: rgba(255, 255, 255, 0.8);
            font-size: 0.9rem;
            margin: 0;
        }

        .products-title {
            color: #fff;
            font-size: 1.5rem;
            font-weight: 600;
            text-align: center;
            margin-bottom: 10px;
        }

        .products-subtitle {
            color: rgba(255, 255, 255, 0.7);
            text-align: center;
            margin-bottom: 20px;
        }

        /* Search Overlay */
        .search-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0);
            z-index: 2500;
            opacity: 0;
            visibility: hidden;
            backdrop-filter: blur(0px);
            transition: none;
        }

        .search-overlay.active {
            opacity: 1;
            visibility: visible;
        }

        /* Search Bar Container */
        .search-container {
            position: fixed;
            top: 20px;
            left: 50%;
            transform: translateX(-50%) scale(0.8);
            width: 90%;
            max-width: 600px;
            background: rgba(30, 30, 30, 0.95);
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            z-index: 2600;
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            opacity: 0;
            visibility: hidden;
            transition: none;
        }

        .search-container.active {
            opacity: 1;
            visibility: visible;
        }

        /* Search Input Styling */
        .search-input {
            width: 100%;
            background: rgba(40, 40, 40, 0.8);
            border: 2px solid rgba(255, 255, 255, 0.1);
            border-radius: 50px;
            padding: 15px 25px;
            font-size: 1.1rem;
            color: #fff;
            outline: none;
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
            will-change: transform, border-color, box-shadow;
        }

        .search-input:focus {
            border-color: #ffc107;
            box-shadow: 0 0 25px rgba(255, 193, 7, 0.4);
        }

        .search-input::placeholder {
            color: rgba(255, 255, 255, 0.6);
        }

        /* Search Button */
        .search-btn {
            position: absolute;
            right: 35px;
            top: 50%;
            transform: translateY(-50%);
            background: #ffc107;
            color: #000;
            border: none;
            border-radius: 50%;
            width: 45px;
            height: 45px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .search-btn:hover {
            background: #ffb400;
            transform: translateY(-50%) scale(1.1);
        }

        /* Close Search Button */
        .close-search {
            position: absolute;
            top: 15px;
            right: 20px;
            background: none;
            border: none;
            color: #fff;
            font-size: 24px;
            cursor: pointer;
            transition: color 0.3s ease;
        }

        .close-search:hover {
            color: #ffc107;
        }

        /* Search Title */
        .search-title {
            color: #fff;
            font-size: 1.3rem;
            font-weight: 600;
            margin-bottom: 20px;
            text-align: center;
        }

        /* Mobile Sidebar */
        .mobile-sidebar {
            position: fixed;
            top: 0;
            right: -100%;
            width: 280px;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.95);
            color: white;
            transition: right 0.3s ease;
            z-index: 2000;
            display: flex;
            flex-direction: column;
            justify-content: flex-start;
            opacity: 0.95;
            backdrop-filter: blur(10px);
            padding: 2rem 1rem;
        }

        .mobile-sidebar.active {
            right: 0;
        }

        .mobile-sidebar .close-btn {
            position: absolute;
            top: 15px;
            right: 20px;
            font-size: 30px;
            cursor: pointer;
            color: #fff;
            transition: color 0.3s ease;
        }

        .mobile-sidebar .close-btn:hover {
            color: #ffc107;
        }

        .mobile-sidebar .nav-link {
            color: #fff !important;
            padding: 1rem 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            font-weight: 500;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .mobile-sidebar .nav-link:hover,
        .mobile-sidebar .nav-link.active {
            color: #ffc107 !important;
            padding-left: 1rem;
        }

        .mobile-sidebar .login-btn {
            margin-top: 2rem;
            text-align: center;
        }

        /* Hero Section */
        .hero-section {
            position: relative;
            height: 100vh;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .hero-video {
            position: absolute;
            top: 50%;
            left: 50%;
            min-width: 100%;
            min-height: 100%;
            width: auto;
            height: auto;
            z-index: 1;
            transform: translate(-50%, -50%);
            object-fit: cover;
            filter: brightness(0.7);
            will-change: transform, opacity;
        }

        .hero-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.4);
            z-index: 0;
        }

        .hero-content {
            position: relative;
            z-index: 1;
            text-align: center;
            color: white;
            animation: fadeInUp 1.2s ease-out;
        }

        .hero-content h1 {
            font-size: 3.5rem;
            font-weight: 700;
            margin-bottom: 1rem;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
        }

        .hero-content p {
            font-size: 1.3rem;
            margin-bottom: 2rem;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.5);
        }

        .hero-btn {
            background-color: #ffc107;
            color: #000;
            border: none;
            padding: 1rem 2rem;
            font-size: 1.1rem;
            font-weight: 600;
            border-radius: 30px;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
            box-shadow: 0 4px 15px rgba(255, 193, 7, 0.3);
        }

        .hero-btn:hover {
            background-color: #ffb400;
            color: #000;
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(255, 193, 7, 0.4);
        }

        /* Mobile Togglers */
        .navbar-toggler {
            border: none;
            padding: 0.25rem 0.5rem;
        }

        .navbar-toggler:focus {
            box-shadow: none;
        }

        .navbar-toggler-icon {
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='rgba%28255, 255, 255, 1%29' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='m4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e");
        }

        /* Animations */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(50px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .navbar-nav {
                display: none;
            }

            .hero-content h1 {
                font-size: 2.5rem;
            }

            .hero-content p {
                font-size: 1.1rem;
            }

            .navbar-icons {
                gap: 0.5rem;
            }

            .search-container {
                top: 80px;
                padding: 20px;
            }

            .search-title {
                font-size: 1.1rem;
            }

            .products-dropdown {
                top: 70px;
                padding: 25px;
                max-width: 95%;
            }

            .products-grid {
                grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
                gap: 15px;
            }

            .product-category {
                padding: 15px;
            }

            .products-title {
                font-size: 1.3rem;
            }
        }

        @media (max-width: 576px) {
            .hero-content h1 {
                font-size: 2rem;
            }

            .hero-content p {
                font-size: 1rem;
                padding: 0 1rem;
            }

            .hero-btn {
                padding: 0.8rem 1.5rem;
                font-size: 1rem;
            }
        }

        /* Overlay for mobile sidebar */
        .sidebar-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 1500;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
        }

        .sidebar-overlay.active {
            opacity: 1;
            visibility: visible;
        }

        /* Section spacing */
        section {
            padding: 5rem 0;
        }

        .section-content {
            background: #fff;
            color: #333;
            min-height: 50vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .explore-btn-mobile {
        display: none;
        background: #fff;
        color: #222;
        border: none;
        border-radius: 999px;
        padding: 0.75rem 2.5rem;
        font-size: 1.1rem;
        font-weight: 600;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        transition: background 0.2s, color 0.2s;
        margin: 0 auto;
    }
    @media (max-width: 768px) {
        .explore-btn-mobile {
            display: block;
            margin-left: auto;
            margin-right: auto;
        }
    }
    .explore-btn-mobile:hover, .explore-btn-mobile:active, .explore-btn-mobile:focus {
        background: #ffc107;
        color: #222;
    }
    .product-card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
            transition: box-shadow 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275), transform 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            cursor: pointer;
            margin-bottom: 30px;
            border: none;
            animation: fadeInUp 0.8s ease-out both;
        }
        .product-card:hover {
            box-shadow: 0 25px 60px rgba(0, 0, 0, 0.25), 0 2px 8px rgba(102, 126, 234, 0.10);
            transform: translateY(-15px) scale(1.03);
        }
        .product-image-container {
            position: relative;
            height: 250px;
            background: linear-gradient(135deg, #f8fafc, #e2e8f0);
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }
        .product-image {
            width: 80%;
            height: 80%;
            object-fit: contain;
            transition: transform 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }
        .product-card:hover .product-image {
            transform: scale(1.13) rotate(-2deg);
        }
        /* Best Sellers text animation */
        .best-sellers-animate {
            opacity: 0;
            transform: translateY(40px) scale(0.98);
            transition: all 0.8s cubic-bezier(.4,2,.6,1);
        }
        .best-sellers-animate.visible {
            opacity: 1;
            transform: translateY(0) scale(1);
        }

         .animate-fade-in {
      animation: fadeInUp 0.5s ease-out;
    }

    @keyframes fadeInUp {
      from {
        opacity: 0;
        transform: translateY(20px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .no-underline {
  text-decoration: none !important;
}

      
      
    </style>
</head>
<body>
    
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-custom fixed-top">
        <div class="container">
            <!-- Logo -->
            <a class="navbar-brand" href="#home">DND COMPUTERS</a>

            <!-- Desktop Navigation -->
            <div class="navbar-nav d-none d-lg-flex">
                <a class="nav-link active" href="/" data-section="home">Home</a>
                <a class="nav-link" href="/laptops" data-section="laptop">Laptops</a>
                <a class="nav-link" href="/keyboard" data-section="keyboard">Keybords</a>
                <a class="nav-link" href="/mouse" data-section="mouse">Mouses</a>
            </div>

            <!-- Right Side Icons -->
            <div class="navbar-icons">
                <span class="icon-search" data-bs-toggle="tooltip" title="Search" onclick="toggleSearchOverlay()">
                    <svg width="18" height="18" fill="currentColor" viewBox="0 0 16 16">
                        <path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001c.03.04.062.078.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1.007 1.007 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0z"/>
                    </svg>
                </span>
                <span class="icon-user" data-bs-toggle="tooltip" title="User Account">
                    <svg width="18" height="18" fill="currentColor" viewBox="0 0 16 16">
                        <path d="M8 8a3 3 0 1 0 0-6 3 3 0 0 0 0 6zm2-3a2 2 0 1 1-4 0 2 2 0 0 1 4 0zm4 8c0 1-1 1-1 1H3s-1 0-1-1 1-4 6-4 6 3 6 4zm-1-.004c-.001-.246-.154-.986-.832-1.664C11.516 10.68 10.289 10 8 10c-2.29 0-3.516.68-4.168 1.332-.678.678-.83 1.418-.832 1.664h10z"/>
                    </svg>
                </span>
                <span class="icon-cart" data-bs-toggle="tooltip" title="Shopping Cart">
                    <svg width="18" height="18" fill="currentColor" viewBox="0 0 16 16">
                        <path d="M0 1.5A.5.5 0 0 1 .5 1H2a.5.5 0 0 1 .485.379L2.89 3H14.5a.5.5 0 0 1 .491.592l-1.5 8A.5.5 0 0 1 13 12H4a.5.5 0 0 1-.491-.408L2.01 3.607 1.61 2H.5a.5.5 0 0 1-.5-.5zM3.102 4l1.313 7h8.17l1.313-7H3.102zM5 12a2 2 0 1 0 0 4 2 2 0 0 0 0-4zm7 0a2 2 0 1 0 0 4 2 2 0 0 0 0-4zm-7 1a1 1 0 1 1 0 2 1 1 0 0 1 0-2zm7 0a1 1 0 1 1 0 2 1 1 0 0 1 0-2z"/>
                    </svg>
                </span>
                <a href="#" class="login-btn d-none d-md-inline-block">Login</a>
                
                <!-- Mobile Menu Toggle -->
                <button class="navbar-toggler d-lg-none" type="button" onclick="toggleMobileSidebar()">
                    <span class="navbar-toggler-icon"></span>
                </button>
            </div>
        </div>
    </nav>

   

    <!-- Search Overlay -->
    <div class="search-overlay" id="searchOverlay" onclick="toggleSearchOverlay()"></div>

    <!-- Search Container -->
    <div class="search-container" id="searchContainer">
        <button class="close-search" onclick="toggleSearchOverlay()">&times;</button>
        <div class="search-title">Search DND COMPUTERS</div>
        <div style="position: relative;">
            <input type="text" class="search-input" placeholder="Search for products, accessories, components..." id="searchInput">
            <button class="search-btn" onclick="performSearch()">
                <svg width="18" height="18" fill="currentColor" viewBox="0 0 16 16">
                    <path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001c.03.04.062.078.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1.007 1.007 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0z"/>
                </svg>
            </button>
        </div>
    </div>

    <!-- Mobile Sidebar -->
    <div class="mobile-sidebar" id="mobileSidebar">
        <div class="close-btn" onclick="toggleMobileSidebar()">&times;</div>
        <div class="mt-5">
            <a class="nav-link active" href="/" data-section="home" onclick="closeMobileSidebar()">Home</a>
            <a class="nav-link" href="/laptops" data-section="laptop">Laptops</a>
            <a class="nav-link" href="/keyboard" data-section="keyboard">Keyboards</a>
            <a class="nav-link" href="/mouse" data-section="mouse">Mouses</a>
            <a href="#" class="login-btn">Login</a>
        </div>
    </div>

    <!-- Sidebar Overlay -->
    <div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleMobileSidebar()"></div>

    <!-- Hero Section -->
    <section id="home" class="hero-section position-relative overflow-hidden">
        <!-- Video Background -->
        <video class="hero-video position-absolute w-100 h-100 object-fit-cover" autoplay muted loop playsinline id="heroVideo">
            <source src="videos/hero-video.webm" type="video/webm">
            <source src="videos/hero-video.mp4" type="video/mp4">
            Your browser does not support the video tag.
        </video>
        
        <!-- Overlay Content -->
        <div class="container position-relative z-1 text-white text-center d-flex flex-column justify-content-center align-items-center" style="min-height: 100vh;">
            <div class="hero-content">
                <h1 class="display-3 fw-bold">Welcome to DND COMPUTERS</h1>
                <p class="lead">Your trusted tech shop for the latest hardware & accessories</p>
                <a href="#products" class="hero-btn">Explore Products</a>
            </div>
        </div>
    </section>

  
    <section class="relative overflow-hidden bg-center bg-cover min-h-[60vh]" style="background-image: url('/photos/VGA.jpg');">
  <div class="container relative z-[1] text-white text-center flex flex-col justify-center items-center min-h-[60vh]">
    
  <button class="explore-btn-mobile mt-3">Explore</button>

  </div>
</section>

<section class="relative overflow-hidden bg-center bg-cover min-h-[60vh]" style="background-image: url('/photos/Laptop.jpg');">
  <div class="container relative z-[1] text-white text-center flex flex-col justify-center items-center min-h-[60vh]">
    
  <button class="explore-btn-mobile mt-3">Explore</button>

  </div>
</section>

<section class="relative overflow-hidden bg-center bg-cover min-h-[60vh]" style="background-image: url('/photos/Keyboard.jpg');">
  <div class="container relative z-[1] text-white text-center flex flex-col justify-center items-center min-h-[60vh]">
    
  <button class="explore-btn-mobile mt-3">Explore</button>

  </div>
</section>

<section class="relative overflow-hidden bg-center bg-cover min-h-[60vh]" style="background-image: url('/photos/Monitor.jpg');">
  <div class="container relative z-[1] text-white text-center flex flex-col justify-center items-center min-h-[60vh]">
    
  <button class="explore-btn-mobile mt-3">Explore</button>

  </div>
</section>

<section class="relative overflow-hidden bg-center bg-cover min-h-[60vh]" style="background-image: url('/photos/Ram.jpg');">
  <div class="container relative z-[1] text-white text-center flex flex-col justify-center items-center min-h-[60vh]">
    
  <button class="explore-btn-mobile mt-3">Explore</button>

  </div>
</section>

<section class="relative overflow-hidden bg-center bg-cover min-h-[60vh]" style="background-image: url('/photos/Cases.jpg');">
  <div class="container relative z-[1] text-white text-center flex flex-col justify-center items-center min-h-[60vh]">
    
  <button class="explore-btn-mobile mt-3">Explore</button>

  </div>
</section>

   
 <!-- Designed by #DND Section -->
<section class="py-12" style="background-color: #f6f8fb;" x-data="{ showMore: false }">
  <div class="max-w-7xl mx-auto px-4 text-center">
    <!-- Title -->
    <h2 class="text-8xl md:text-6xl font-extrabold text-gray-900">
      Designed by <span class="text-black text-7xl">#DND</span>
    </h2>
    <p class="text-gray-600 mt-3 text-lg">Some of the best designs from our gallery.</p>
  </div>

  <!-- Gallery Grid -->
  <div class="max-w-7xl mx-auto mt-10 px-4 grid grid-cols-4 gap-4">
  <template x-for="(image, i) in [
    '/photos/gl1.jpg',
    '/photos/gl2.jpg',
    '/photos/gl3.jpg',
    '/photos/gl4.jpg',
    '/photos/gl5.jpg',
    '/photos/gl6.jpg',
    '/photos/gl7.jpg',
    '/photos/gl8.jpg',
  ]" :key="i">
    <div class="overflow-hidden rounded-lg shadow-md bg-white transform transition duration-300 hover:scale-105 hover:shadow-xl">
      <!-- Square images -->
      <img :src="image" alt="PC Design" class="w-full h-full object-cover aspect-square">
    </div>
  </template>

    <!-- Extra Row (animated) -->
<!-- Extra Row (animated) -->
<template x-if="showMore">
  <div class="col-span-full animate-fade-in grid grid-cols-4 gap-6">
  <template x-for="(image, i) in [
    '/photos/er1.jpg',
    '/photos/er2.jpg',
    '/photos/er3.jpg',
    
  ]" :key="i">
      <div class="overflow-hidden rounded-lg shadow-md bg-white transform transition duration-300 hover:scale-105 hover:shadow-xl">
      <img :src="image" alt="PC Design" class="w-full h-full object-cover aspect-square">
      </div>
    </template>
  </div>
</template>
  </div>

  <!-- See More Button -->
  <div class="text-center mt-10">
    <button
      @click="showMore = !showMore"
      class="bg-black text-white px-2 py-2 text-sm hover:bg-gray-700 hover:scale-105 transition transform duration-300"
      style="border-radius: 10px;"
      x-text="showMore ? 'Show Less' : 'See More'">
    </button>
  </div>



  <div class="max-w-7xl mx-auto px-6 grid grid-cols-1 md:grid-cols-2 gap-12 items-center mt-38">
    
    <!-- Left Image -->
    <div>
      <img src="/photos/png.png" alt="AI Character" class="w-full max-w-md mx-auto md:mx-0" />
    </div>

    <!-- Right Features -->
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-8">
      
      <!-- Feature 1 -->
      <div class="flex items-start space-x-4">
        <div class="text-2xl text-black">
          <i class="fas fa-desktop"></i>
        </div>
        <div>
          <h4 class="text-lg font-semibold">Custom PC Builds</h4>
          <p class="text-gray-600 text-sm">We offer custom PC builds tailored to your needs, whether you’re a gamer, designer, or just need a reliable workstation. Choose your components and we’ll handle the rest!</p>
        </div>
      </div>

      <!-- Feature 2 -->
      <div class="flex items-start space-x-4">
        <div class="text-2xl text-black">
          <i class="fas fa-microchip"></i>
        </div>
        <div>
          <h4 class="text-lg font-semibold">High-Quality Components</h4>
          <p class="text-gray-600 text-sm">We stock the latest and greatest in computer hardware, ensuring your build has the best components available.</p>
        </div>
      </div>

      <!-- Feature 3 -->
      <div class="flex items-start space-x-4">
        <div class="text-2xl text-black">
          <i class="fas fa-headset"></i>
        </div>
        <div>
          <h4 class="text-lg font-semibold">Expert Support</h4>
          <p class="text-gray-600 text-sm">Our team of experts is here to help every step of the way, from choosing parts to post-purchase support.</p>
        </div>
      </div>

      <!-- Feature 4 -->
      <div class="flex items-start space-x-4">
        <div class="text-2xl text-black">
          <i class="fas fa-shield-alt"></i>
        </div>
        <div>
          <h4 class="text-lg font-semibold">Warranty Support</h4>
          <p class="text-gray-600 text-sm">Sri Lanka’s No.1 warranty support system with live status tracking and fast claim processing.</p>
        </div>
      </div>

    </div>
  </div>
</section>

<footer class="bg-black text-white py-3">
  <div class="max-w-7xl mx-auto px-6 grid grid-cols-1 md:grid-cols-4 gap-10 text-sm text-left">

    <!-- COMPANY -->
    <div>
      <h4 class="font-bold mb-4 uppercase">Company</h4>
      <ul class="space-y-2">
        <li><a href="#" class="text-white no-underline hover:opacity-80">About</a></li>
        <li><a href="#" class="text-white no-underline hover:opacity-80">Careers</a></li>
        <li><a href="#" class="text-white no-underline hover:opacity-80">Contact</a></li>
        <li><a href="#" class="text-white no-underline hover:opacity-80">Invest With Us</a></li>
        <li><a href="#" class="text-white no-underline hover:opacity-80">Hithawathkama</a></li>
        <li><a href="#" class="text-white no-underline hover:opacity-80">Mega Triple</a></li>
        <li><a href="#" class="text-white no-underline hover:opacity-80">Team</a></li>
        <li><a href="#" class="text-white no-underline hover:opacity-80">Wholesale</a></li>
      </ul>
    </div>

    <!-- BRANDS -->
    <div>
      <h4 class="font-bold mb-4 uppercase">Brands</h4>
      <ul class="space-y-2">
        <li><a href="#" class="text-white no-underline hover:opacity-80">Arctic</a></li>
        <li><a href="#" class="text-white no-underline hover:opacity-80">Thermaltake</a></li>
        <li><a href="#" class="text-white no-underline hover:opacity-80">Addlink</a></li>
        <li><a href="#" class="text-white no-underline hover:opacity-80">Keychron</a></li>
        <li><a href="#" class="text-white no-underline hover:opacity-80">Asus</a></li>
        <li><a href="#" class="text-white no-underline hover:opacity-80">MSI</a></li>
        <li><a href="#" class="text-white no-underline hover:opacity-80">Corsair</a></li>
        <li><a href="#" class="text-white no-underline hover:opacity-80">MarsRhino</a></li>
      </ul>
    </div>

    <!-- SUPPORT -->
    <div>
      <h4 class="font-bold mb-4 uppercase">Support</h4>
      <ul class="space-y-2">
        <li><a href="#" class="text-white no-underline hover:opacity-80">FAQ</a></li>
        <li><a href="#" class="text-white no-underline hover:opacity-80">Shipping</a></li>
        <li><a href="#" class="text-white no-underline hover:opacity-80">Returns & Refunds</a></li>
        <li><a href="#" class="text-white no-underline hover:opacity-80">Where to buy</a></li>
        <li><a href="#" class="text-white no-underline hover:opacity-80">Build My PC</a></li>
        <li><a href="#" class="text-white no-underline hover:opacity-80">PC Customization</a></li>
        <li><a href="#" class="text-white no-underline hover:opacity-80">PC Services</a></li>
        <li><a href="#" class="text-white no-underline hover:opacity-80">Warranty</a></li>
      </ul>
    </div>

    <!-- CONTACT ICONS -->
    <div>
      <h4 class="font-bold mb-4 uppercase">Contact</h4>
      <div class="flex flex-wrap items-center gap-4 text-xl">
        <a href="#"><i class="fab fa-instagram text-white"></i></a>
        <a href="#"><i class="fab fa-youtube text-white"></i></a>
        <span class="text-white">×</span>
        <a href="#"><i class="fab fa-twitch text-white"></i></a>
        <a href="#"><i class="fab fa-facebook text-white"></i></a>
        <a href="#"><i class="fab fa-discord text-white"></i></a>
        <a href="#"><i class="fab fa-reddit text-white"></i></a>
        <a href="#"><i class="fab fa-tiktok text-white"></i></a>
      </div>
    </div>

  </div>

  <!-- Bottom Footer -->
  <div class="border-t border-gray-700 mt-10 pt-1 px-6 text-left text-gray-400 text-xs flex flex-col md:flex-row items-start justify-between">
    <p class=" mt-2 md:mt-2 uppercase">© 2025 All rights reserved by DND Computers.</p>
    <div class="space-x-4 mt-2 md:mt-0">
      <a href="#" class="text-white no-underline hover:opacity-80 mb-4">Privacy Policy</a>
      <a href="#" class="text-white no-underline hover:opacity-80 mb-4">Terms of Use</a>
    </div>
  </div>
</footer>





    <!-- Bootstrap JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Navigation scroll effect
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.navbar-custom');
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });

        // Products dropdown toggle - EXACT SAME AS SEARCH BAR
        function toggleProductsDropdown(event) {
            if (event) {
                event.preventDefault();
                event.stopPropagation();
            }
            
            //const productsOverlay = document.getElementById('productsOverlay');
            const productsDropdown = document.getElementById('productsDropdown');
            
            if (!productsOverlay.classList.contains('active')) {
                // Opening - prevent body scroll
                document.body.style.overflow = 'hidden';
                productsOverlay.classList.add('active');
                productsDropdown.classList.add('active');
            } else {
                // Closing - restore everything immediately like search bar
                document.body.style.overflow = 'auto';
                productsOverlay.classList.remove('active');
                productsDropdown.classList.remove('active');
            }
        }

        // Navigate to specific product category
        function navigateToProducts(category) {
            console.log(`Navigating to ${category} products`);
            toggleProductsDropdown(); // Close dropdown
        }

        // Search overlay toggle with smooth JS animations
        function toggleSearchOverlay() {
            const searchOverlay = document.getElementById('searchOverlay');
            const searchContainer = document.getElementById('searchContainer');
            const searchInput = document.getElementById('searchInput');
            
            if (!searchOverlay.classList.contains('active')) {
                // Opening animation
                searchOverlay.classList.add('active');
                searchContainer.classList.add('active');
                
                // Smooth overlay fade-in with backdrop blur
                animateOverlay(searchOverlay, true);
                
                // Smooth container entrance with bounce effect
                animateSearchContainer(searchContainer, true);
                
                // Prevent body scroll
                document.body.style.overflow = 'hidden';
                
                // Focus on search input with delay
                setTimeout(() => {
                    searchInput.focus();
                    searchInput.style.transform = 'scale(1.02)';
                    setTimeout(() => {
                        searchInput.style.transform = 'scale(1)';
                    }, 200);
                }, 150);
                
            } else {
                // Closing animation
                animateSearchContainer(searchContainer, false);
                animateOverlay(searchOverlay, false);
                
                setTimeout(() => {
                    searchOverlay.classList.remove('active');
                    searchContainer.classList.remove('active');
                    document.body.style.overflow = 'auto';
                }, 250);
            }
        }

        // Smooth overlay animation
        function animateOverlay(overlay, isOpening) {
            if (isOpening) {
                let opacity = 0;
                let blur = 0;
                const targetOpacity = 1;
                const targetBlur = 8;
                const duration = 200;
                const startTime = performance.now();
                
                function animate(currentTime) {
                    const elapsed = currentTime - startTime;
                    const progress = Math.min(elapsed / duration, 1);
                    
                    // Smooth easing function
                    const easeOut = 1 - Math.pow(1 - progress, 3);
                    
                    opacity = easeOut * targetOpacity;
                    blur = easeOut * targetBlur;
                    
                    overlay.style.background = `rgba(0, 0, 0, ${opacity * 0.7})`;
                    overlay.style.backdropFilter = `blur(${blur}px)`;
                    
                    if (progress < 1) {
                        requestAnimationFrame(animate);
                    }
                }
                requestAnimationFrame(animate);
            } else {
                let opacity = 1;
                let blur = 8;
                const duration = 250;
                const startTime = performance.now();
                
                function animate(currentTime) {
                    const elapsed = currentTime - startTime;
                    const progress = Math.min(elapsed / duration, 1);
                    
                    const easeIn = Math.pow(progress, 2);
                    
                    opacity = 1 - (easeIn * 1);
                    blur = 8 - (easeIn * 8);
                    
                    overlay.style.background = `rgba(0, 0, 0, ${opacity * 0.7})`;
                    overlay.style.backdropFilter = `blur(${blur}px)`;
                    
                    if (progress < 1) {
                        requestAnimationFrame(animate);
                    }
                }
                requestAnimationFrame(animate);
            }
        }

        // Smooth search container animation with bounce effect
        function animateSearchContainer(container, isOpening) {
            if (isOpening) {
                let scale = 0.7;
                let opacity = 0;
                let translateY = -50;
                const duration = 300;
                const startTime = performance.now();
                
                function animate(currentTime) {
                    const elapsed = currentTime - startTime;
                    const progress = Math.min(elapsed / duration, 1);
                    
                    // Bouncy easing for opening
                    const easeOutBack = 1 + 2.7 * Math.pow(progress - 1, 3) + 1.7 * Math.pow(progress - 1, 2);
                    const easeOut = 1 - Math.pow(1 - progress, 3);
                    
                    scale = 0.7 + (easeOutBack * 0.3);
                    opacity = easeOut;
                    translateY = -50 + (easeOut * 150);
                    
                    container.style.transform = `translateX(-50%) translateY(${translateY}px) scale(${scale})`;
                    container.style.opacity = opacity;
                    
                    if (progress < 1) {
                        requestAnimationFrame(animate);
                    }
                }
                requestAnimationFrame(animate);
            } else {
                let scale = 1;
                let opacity = 1;
                let translateY = 100;
                const duration = 250;
                const startTime = performance.now();
                
                function animate(currentTime) {
                    const elapsed = currentTime - startTime;
                    const progress = Math.min(elapsed / duration, 1);
                    
                    const easeIn = Math.pow(progress, 2);
                    
                    scale = 1 - (easeIn * 0.2);
                    opacity = 1 - easeIn;
                    translateY = 100 - (easeIn * 50);
                    
                    container.style.transform = `translateX(-50%) translateY(${translateY}px) scale(${scale})`;
                    container.style.opacity = opacity;
                    
                    if (progress < 1) {
                        requestAnimationFrame(animate);
                    }
                }
                requestAnimationFrame(animate);
            }
        }

        // Enhanced search input animations
        function enhanceSearchInput() {
            const searchInput = document.getElementById('searchInput');
            
            searchInput.addEventListener('focus', function() {
                this.style.transition = 'all 0.2s cubic-bezier(0.4, 0, 0.2, 1)';
                this.style.transform = 'scale(1.01)';
                this.style.borderColor = '#ffc107';
                this.style.boxShadow = '0 0 25px rgba(255, 193, 7, 0.4)';
            });
            
            searchInput.addEventListener('blur', function() {
                this.style.transform = 'scale(1)';
                this.style.borderColor = 'rgba(255, 255, 255, 0.1)';
                this.style.boxShadow = 'none';
            });
            
            // Typing animation effect
            searchInput.addEventListener('input', function() {
                this.style.transform = 'scale(1.005)';
                setTimeout(() => {
                    this.style.transform = 'scale(1.01)';
                }, 50);
            });
        }

        // Perform search function
        function performSearch() {
            const searchInput = document.getElementById('searchInput');
            const query = searchInput.value.trim();
            
            if (query) {
                // This is where you would implement actual search functionality
                console.log('Searching for:', query);
                alert(`Searching for: "${query}"`);
                // Close search overlay after search
                toggleSearchOverlay();
            }
        }

        // Handle Enter key in search input
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('searchInput');
            
            // Initialize enhanced search input animations
            enhanceSearchInput();
            
            searchInput.addEventListener('keypress', function(e) {
                if (e.key === 'Enter') {
                    // Add search animation
                    this.style.transform = 'scale(0.98)';
                    setTimeout(() => {
                        this.style.transform = 'scale(1.01)';
                        performSearch();
                    }, 100);
                }
            });
        });

        // Mobile sidebar toggle
        function toggleMobileSidebar() {
            const sidebar = document.getElementById('mobileSidebar');
            const overlay = document.getElementById('sidebarOverlay');
            
            sidebar.classList.toggle('active');
            overlay.classList.toggle('active');
            
            // Prevent body scroll when sidebar is open
            if (sidebar.classList.contains('active')) {
                document.body.style.overflow = 'hidden';
            } else {
                document.body.style.overflow = 'auto';
            }
        }

        function closeMobileSidebar() {
            const sidebar = document.getElementById('mobileSidebar');
            const overlay = document.getElementById('sidebarOverlay');
            
            sidebar.classList.remove('active');
            overlay.classList.remove('active');
            document.body.style.overflow = 'auto';
        }

        // Active navigation highlight
        function updateActiveNavigation() {
            const sections = document.querySelectorAll('section[id]');
            const navLinks = document.querySelectorAll('[data-section]');
            
            let currentSection = '';
            
            sections.forEach(section => {
                const sectionTop = section.offsetTop - 100;
                const sectionHeight = section.offsetHeight;
                
                if (window.scrollY >= sectionTop && window.scrollY < sectionTop + sectionHeight) {
                    currentSection = section.getAttribute('id');
                }
            });
            
            navLinks.forEach(link => {
                link.classList.remove('active');
                if (link.getAttribute('data-section') === currentSection) {
                    link.classList.add('active');
                }
            });
        }

        // Smooth scrolling for navigation links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    const offsetTop = target.offsetTop - 80;
                    window.scrollTo({
                        top: offsetTop,
                        behavior: 'smooth'
                    });
                }
            });
        });

        // Update active navigation on scroll
        window.addEventListener('scroll', updateActiveNavigation);

        // Initialize tooltips
        document.addEventListener('DOMContentLoaded', function() {
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });
        });

        // Hero video error handling
        document.getElementById('heroVideo').addEventListener('error', function() {
            // Fallback: create a gradient background if video fails to load
            const heroSection = document.querySelector('.hero-section');
            heroSection.style.background = 'linear-gradient(135deg, #667eea 0%, #764ba2 100%)';
        });

        // Intersection Observer for animations
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver(function(entries) {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, observerOptions);

        // Observe all sections for animations
        document.querySelectorAll('section').forEach(section => {
            if (section.id !== 'home') {
                section.style.opacity = '0';
                section.style.transform = 'translateY(30px)';
                section.style.transition = 'all 0.8s ease-out';
                observer.observe(section);
            }
        });

        // Add loading animation
        window.addEventListener('load', function() {
            document.body.style.opacity = '1';
        });

        // Performance optimization: Pause video when not in viewport
        const videoObserver = new IntersectionObserver(function(entries) {
            entries.forEach(entry => {
                const video = entry.target;
                if (entry.isIntersecting) {
                    video.play();
                } else {
                    video.pause();
                }
            });
        });

        videoObserver.observe(document.getElementById('heroVideo'));

        // Video animation smooth
        document.addEventListener('DOMContentLoaded', function () {
            const video = document.getElementById('heroVideo');

            // Optional: smooth fade-in when video is ready
            video.style.opacity = 0;
            video.style.transition = 'opacity 1.5s ease';

            video.addEventListener('canplay', () => {
                video.style.opacity = 1;
            });

            // Optional: slow down slightly for cinematic feel
            video.playbackRate = 0.95;

            // Optional: smooth looping fix
            video.addEventListener('ended', () => {
                video.currentTime = 0;
                video.play();
            });

            // Optional: handle buffering/stalls
            video.addEventListener('waiting', () => {
                console.log('Video is buffering...');
            });

            video.addEventListener('playing', () => {
                console.log('Video resumed playing.');
            });
        });

        // Close overlays with ESC key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                const productsOverlay = document.getElementById('productsOverlay');
                const searchOverlay = document.getElementById('searchOverlay');
                
                if (productsOverlay.classList.contains('active')) {
                    toggleProductsDropdown();
                } else if (searchOverlay.classList.contains('active')) {
                    toggleSearchOverlay();
                }
            }
        });

        // Modern smooth scroll for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                const targetId = this.getAttribute('href').replace('#', '');
                const target = document.getElementById(targetId);
                if (target) {
                    e.preventDefault();
                    const yOffset = -80; // Offset for fixed navbar
                    const y = target.getBoundingClientRect().top + window.pageYOffset + yOffset;
                    window.scrollTo({
                        top: y,
                        behavior: 'smooth'
                    });
                }
            });
        });

        // Animate Best Sellers text on scroll into view
        document.addEventListener('DOMContentLoaded', function() {
            const bestSellersSection = document.getElementById('best-sellers-section');
            const bestSellersTitle = document.getElementById('bestSellersTitle');
            const bestSellersSubtitle = document.getElementById('bestSellersSubtitle');
            if (bestSellersSection && bestSellersTitle && bestSellersSubtitle) {
                const observer = new IntersectionObserver(entries => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            bestSellersTitle.classList.add('visible');
                            setTimeout(() => bestSellersSubtitle.classList.add('visible'), 200);
                            observer.disconnect();
                        }
                    });
                }, { threshold: 0.4 });
                observer.observe(bestSellersSection);
            }
        });



        // acc dropdown toggle - EXACT SAME AS SEARCH BAR
        function toggleaccDropdown(event) {
            if (event) {
                event.preventDefault();
                event.stopPropagation();
            }
            
            //const productsOverlay = document.getElementById('productsOverlay');
            const accDropdown = document.getElementById('accDropdown');
            
            if (!accOverlay.classList.contains('active')) {
                // Opening - prevent body scroll
                document.body.style.overflow = 'hidden';
                accOverlay.classList.add('active');
                accDropdown.classList.add('active');
            } else {
                // Closing - restore everything immediately like search bar
                document.body.style.overflow = 'auto';
                accOverlay.classList.remove('active');
                accDropdown.classList.remove('active');
            }
        }

        // Navigate to specific product category
        function navigateToAcc(category) {
            console.log(`Navigating to ${category} accs`);
            toggleaccDropdown(); // Close dropdown
        }

    </script>
</body>
</html>