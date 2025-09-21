<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Salon - Mobilia</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        :root {
            --primary: #4caf7d;
            --primary-light: #6bc795;
            --primary-dark: #3a8a63;
            --primary-extra-light: rgba(76, 175, 125, 0.1);
            --dark: #121212;
            --darker: #0a0a0a;
            --light: #ffffff;
            --light-gray: #f9f9f9;
            --gray: #e0e0e0;
            --dark-gray: #757575;
            --shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            --shadow-hover: 0 8px 30px rgba(76, 175, 125, 0.2);
        }
        
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }
        
        body {
            background-color: var(--light-gray);
            color: var(--dark);
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            min-height: 100vh;
            line-height: 1.6;
            transition: all 0.3s ease;
        }
        
        /* Typography */
        h1, h2, h3, h4, h5, h6 {
            font-weight: 700;
            line-height: 1.2;
            margin-bottom: 1rem;
        }
        
        /* Layout */
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }
        
        /* Navbar */
        .navbar {
            background-color: var(--light) !important;
            border-bottom: 2px solid var(--primary);
            padding: 15px 0;
            box-shadow: var(--shadow);
            transition: all 0.4s cubic-bezier(0.22, 1, 0.36, 1);
            position: sticky;
            top: 0;
            z-index: 1000;
            backdrop-filter: blur(5px);
        }
        
        .navbar.scrolled {
            box-shadow: 0 2px 15px rgba(76, 175, 125, 0.15);
            padding: 10px 0;
        }
        
        .logo {
            font-size: 2rem;
            font-weight: bold;
            color: var(--primary);
            text-decoration: none;
            transition: all 0.4s cubic-bezier(0.22, 1, 0.36, 1);
            display: flex;
            align-items: center;
        }
        
        .logo:hover {
            transform: scale(1.05);
        }
        
        .logo span {
            color: var(--primary-dark);
        }
        
        .logo-icon {
            margin-right: 10px;
            font-size: 1.8rem;
        }
        
        .nav-btn {
            border-radius: 25px;
            font-weight: 600;
            padding: 10px 20px;
            transition: all 0.4s cubic-bezier(0.22, 1, 0.36, 1);
            position: relative;
            overflow: hidden;
            margin-left: 10px;
            border: none;
        }
        
        .home-btn {
            background-color: transparent;
            border: 2px solid var(--primary);
            color: var(--primary) !important;
        }
        
        .home-btn:hover {
            background-color: var(--primary);
            color: var(--light) !important;
            transform: translateY(-2px);
        }
        
        .cart-btn, .wishlist-btn {
            background-color: var(--primary);
            color: var(--light) !important;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .cart-btn:hover, .wishlist-btn:hover {
            background-color: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(76, 175, 125, 0.3);
        }
        
        .cart-btn:active, .wishlist-btn:active {
            transform: translateY(0);
        }
        
        /* Hero Section */
        .hero {
            padding: 100px 0;
            background: linear-gradient(135deg, var(--primary-extra-light), rgba(76, 175, 125, 0.2));
            border-radius: 16px;
            margin: 40px 0;
            position: relative;
            overflow: hidden;
            text-align: center;
        }
        .hero.salon::before {
            content: '';
            position: absolute;
            inset: 0;
            background:
                radial-gradient(1200px 400px at 80% 0%, rgba(76,175,125,0.12), transparent 60%),
                linear-gradient(135deg, rgba(76,175,125,0.12), rgba(76,175,125,0.05)),
                url('https://images.unsplash.com/photo-1484101403633-562f891dc89a?q=80&w=2000&auto=format&fit=crop') center/cover no-repeat;
            opacity: 0.18;
            z-index: -1;
        }
        .hero .hero-content { max-width: 900px; margin: 0 auto; }
        .hero .hero-tags {
            display: flex; gap: 10px; justify-content: center; flex-wrap: wrap; margin: 12px 0 22px;
        }
        .hero .tag {
            background: #fff; border: 1px solid var(--gray); color: var(--primary-dark);
            padding: 6px 12px; border-radius: 999px; font-weight: 600; font-size: 0.9rem;
            box-shadow: var(--shadow);
        }
        .hero .hero-ctas { display: flex; gap: 12px; justify-content: center; align-items: center; }
        .hero-btn--outline { background: transparent; color: var(--primary); border: 2px solid var(--primary); }
        .hero-btn--outline:hover { background: var(--primary); color: #fff; }
        .hero-stats { display: flex; gap: 24px; justify-content: center; margin-top: 26px; color: var(--dark-gray); }
        .hero-stat { display: flex; align-items: center; gap: 8px; background: #fff; padding: 8px 14px; border-radius: 999px; box-shadow: var(--shadow); border: 1px solid var(--gray); }
        
        .hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url('https://images.unsplash.com/photo-1556228453-efd6c1ff04f6?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80') center/cover;
            opacity: 0.1;
            z-index: -1;
        }
        
        .hero h1 {
            color: var(--primary);
            font-weight: 800;
            font-size: 3.5rem;
            margin-bottom: 20px;
            animation: slideInDown 0.8s ease;
            text-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        
        .hero p {
            font-size: 1.3rem;
            margin-bottom: 30px;
            color: var(--dark-gray);
            max-width: 700px;
            margin-left: auto;
            margin-right: auto;
            animation: fadeIn 1s ease 0.3s forwards;
            opacity: 0;
        }
        
        .hero-btn {
            background-color: var(--primary);
            color: var(--light);
            border: none;
            border-radius: 30px;
            padding: 15px 30px;
            font-weight: 600;
            transition: all 0.4s cubic-bezier(0.22, 1, 0.36, 1);
            box-shadow: 0 4px 15px rgba(76, 175, 125, 0.3);
            text-transform: uppercase;
            letter-spacing: 1px;
            animation: fadeInUp 0.8s ease 0.6s forwards;
            opacity: 0;
            position: relative;
            overflow: hidden;
        }
        
        .hero-btn:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow-hover);
            background-color: var(--primary-dark);
        }
        
        .hero-btn::after {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: 0.5s;
        }
        
        .hero-btn:hover::after {
            left: 100%;
        }
        
        /* Breadcrumbs */
        .breadcrumbs {
            display: flex;
            gap: 10px;
            align-items: center;
            color: var(--dark-gray);
            font-size: 0.95rem;
            margin: 10px 0 20px;
        }
        .breadcrumbs a { color: var(--primary); text-decoration: none; }
        .breadcrumbs a:hover { text-decoration: underline; }
        
        /* Sections */
        .section {
            padding: 80px 0;
        }
        
        .section-title {
            color: var(--primary);
            font-weight: 700;
            margin-bottom: 40px !important;
            position: relative;
            display: inline-block;
            text-align: center;
            width: 100%;
            font-size: 2.2rem;
        }
        
        .section-title::after {
            content: '';
            position: absolute;
            bottom: -15px;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 4px;
            background: linear-gradient(to right, var(--primary), transparent);
            border-radius: 2px;
        }
        
        /* Cards */
        .card {
            background: var(--light);
            border: none;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: var(--shadow);
            transition: all 0.4s cubic-bezier(0.22, 1, 0.36, 1);
            transform: translateY(0);
            height: 100%;
            position: relative;
            margin-bottom: 20px;
            border-top: 3px solid var(--primary);
        }
        
        .card:hover {
            transform: translateY(-10px);
            box-shadow: var(--shadow-hover);
        }
        
        .card img {
            height: 220px;
            object-fit: cover;
            transition: transform 0.5s ease;
            width: 100%;
        }
        
        .card:hover img {
            transform: scale(1.05);
        }
        
        .card-body {
            padding: 20px;
            display: flex;
            flex-direction: column;
            height: calc(100% - 220px);
        }

        .pill-badge {
            position: absolute;
            top: 15px;
            right: 15px;
            background: #e8f6ee;
            color: var(--primary-dark);
            border: 1px solid var(--primary);
            font-weight: 700;
            font-size: 0.85rem;
            padding: 6px 12px;
            border-radius: 999px;
            box-shadow: var(--shadow);
        }

        .card-subtitle { color: var(--dark-gray); font-size: 0.92rem; margin-top: -4px; }
        .rating-row { display: flex; align-items: center; gap: 8px; color: var(--dark-gray); }
        .rating-row .stars { color: #f5b301; letter-spacing: 2px; }
        .price-row { margin-top: 8px; display: flex; align-items: baseline; gap: 10px; }
        .price-row .current { color: var(--primary); font-weight: 800; font-size: 1.2rem; }
        .card-actions { display: flex; align-items: center; justify-content: space-between; gap: 10px; margin-top: auto; }
        .btn-add { flex: 1; }
        .heart-circle { width: 40px; height: 40px; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; border: 1px solid var(--gray); background: var(--light); color: var(--primary); cursor: pointer; transition: all 0.2s ease; }
        .heart-circle:hover { background: var(--primary); color: #fff; }
        
        .card-title {
            color: var(--primary-dark);
            font-weight: 600;
            margin-bottom: 10px;
            transition: color 0.3s ease;
        }
        
        .card:hover .card-title {
            color: var(--primary);
        }
        
        .text-muted {
            color: var(--dark-gray) !important;
            font-size: 0.95rem;
            margin-bottom: 15px;
        }
        
        .text-danger {
            color: #ff6b6b !important;
            text-decoration: line-through;
            font-size: 0.9rem;
        }
        
        .text-success {
            color: var(--primary) !important;
            font-weight: 700;
            font-size: 1.3rem;
        }
        
        /* Buttons */
        .btn {
            transition: all 0.3s ease;
        }
        
        .add-to-cart, .wishlist-toggle {
            background-color: var(--primary);
            color: var(--light);
            border: none;
            border-radius: 25px;
            padding: 12px;
            font-weight: 600;
            transition: all 0.4s cubic-bezier(0.22, 1, 0.36, 1);
            margin-top: auto;
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }
        
        .add-to-cart:hover, .wishlist-toggle:hover {
            background-color: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(76, 175, 125, 0.3);
        }
        
        .add-to-cart:active, .wishlist-toggle:active {
            transform: translateY(0);
        }
        
        /* Wishlist button on card */
        .wishlist-icon {
            position: absolute;
            top: 15px;
            right: 15px;
            background: rgba(255, 255, 255, 0.95);
            color: var(--primary);
            border: none;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.4s cubic-bezier(0.22, 1, 0.36, 1);
            z-index: 10;
            box-shadow: var(--shadow);
        }
        
        .wishlist-icon:hover {
            background: var(--primary);
            color: var(--light);
            transform: scale(1.1);
        }
        
        .wishlist-icon.active {
            background: var(--primary);
            color: var(--light);
        }
        
        /* Category badge */
        .category-badge {
            position: absolute;
            top: 15px;
            left: 15px;
            background: var(--primary);
            color: var(--light);
            padding: 5px 15px;
            font-size: 0.9rem;
            font-weight: bold;
            border-radius: 20px;
            transition: all 0.4s cubic-bezier(0.22, 1, 0.36, 1);
            z-index: 10;
            box-shadow: var(--shadow);
        }
        
        .card:hover .category-badge {
            transform: scale(1.05);
            background: var(--primary-dark);
        }
        
        /* Product detail page */
        .product-detail {
            background: var(--light);
            border-radius: 16px;
            padding: 30px;
            box-shadow: var(--shadow);
            margin-bottom: 30px;
            border-top: 5px solid var(--primary);
            transition: all 0.4s ease;
        }
        
        .product-image {
            max-height: 400px;
            object-fit: contain;
            background: #fff;
            border-radius: 12px;
            width: 100%;
            padding: 20px;
            box-shadow: var(--shadow);
            transition: transform 0.5s ease;
            border: 1px solid var(--gray);
        }
        
        .product-image:hover {
            transform: scale(1.02);
        }
        
        /* Reviews Section - Improved */
        .reviews-section {
            margin-top: 50px;
            padding: 30px;
            background: var(--light);
            border-radius: 12px;
            box-shadow: var(--shadow);
            border-top: 3px solid var(--primary);
        }
        
        .reviews-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding-bottom: 15px;
            border-bottom: 1px solid var(--gray);
        }
        
        .average-rating {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .average-rating-value {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--primary);
        }
        
        .star-rating {
            color: var(--primary);
            font-size: 1.5rem;
            letter-spacing: 3px;
        }
        
        .review-card {
            background-color: var(--light);
            border-left: 4px solid var(--primary);
            margin-bottom: 20px;
            border-radius: 8px;
            box-shadow: var(--shadow);
            transition: all 0.4s cubic-bezier(0.22, 1, 0.36, 1);
            padding: 20px;
            position: relative;
        }
        
        .review-card:hover {
            transform: translateX(5px);
            box-shadow: 0 8px 25px rgba(76, 175, 125, 0.15);
        }
        
        .review-header {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
        }
        
        .review-author {
            font-weight: 600;
            color: var(--primary-dark);
        }
        
        .review-date {
            color: var(--dark-gray);
            font-size: 0.9rem;
        }
        
        .review-content {
            margin-top: 10px;
            color: var(--dark);
            line-height: 1.6;
        }
        
        /* Review Form */
        .review-form {
            background: var(--light);
            padding: 30px;
            border-radius: 12px;
            box-shadow: var(--shadow);
            margin-top: 40px;
            border-top: 3px solid var(--primary);
        }
        
        .review-form h3 {
            color: var(--primary);
            margin-bottom: 20px;
        }
        
        .rating-input {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
        }
        
        .rating-input i {
            cursor: pointer;
            font-size: 1.8rem;
            color: var(--gray);
            transition: all 0.3s ease;
        }
        
        .rating-input i:hover, 
        .rating-input i.active {
            color: var(--primary);
            transform: scale(1.1);
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: var(--dark);
            font-weight: 600;
        }
        
        .form-control {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid var(--gray);
            border-radius: 8px;
            background: var(--light-gray);
            transition: all 0.3s ease;
        }
        
        .form-control:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px var(--primary-extra-light);
        }
        
        textarea.form-control {
            min-height: 120px;
            resize: vertical;
        }
        
        .submit-review-btn {
            background-color: var(--primary);
            color: var(--light);
            border: none;
            border-radius: 30px;
            padding: 12px 30px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.4s cubic-bezier(0.22, 1, 0.36, 1);
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }
        
        .submit-review-btn:hover {
            background-color: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(76, 175, 125, 0.3);
        }
        
        /* Notification */
        .notification {
            position: fixed;
            bottom: 30px;
            right: 30px;
            background: var(--primary);
            color: var(--light);
            padding: 15px 25px;
            border-radius: 8px;
            box-shadow: var(--shadow-hover);
            z-index: 1000;
            animation: slideInRight 0.4s cubic-bezier(0.22, 1, 0.36, 1) forwards;
            display: flex;
            align-items: center;
            gap: 12px;
            max-width: 350px;
            transform: translateX(120%);
        }
        
        .notification.error {
            background: #ff6b6b;
        }
        
        .notification.success {
            background: var(--primary);
        }
        
        .notification-icon {
            font-size: 1.5rem;
        }

        /* Cart & Wishlist */
        .cart-header, .wishlist-header {
            display: flex;
            align-items: center;
            gap: 10px;
            justify-content: center;
            margin-bottom: 20px;
        }
        .cart-layout {
            display: grid;
            grid-template-columns: 1fr 320px;
            gap: 20px;
        }
        .cart-items-card, .wishlist-card {
            background: var(--light);
            border-radius: 12px;
            box-shadow: var(--shadow);
            border-top: 3px solid var(--primary);
            padding: 16px;
        }
        .cart-summary {
            background: var(--light);
            border-radius: 12px;
            box-shadow: var(--shadow);
            border: 1px solid var(--gray);
            padding: 20px;
            position: sticky;
            top: 90px;
            height: fit-content;
        }
        .summary-row { display: flex; justify-content: space-between; margin: 10px 0; }
        .summary-total { font-weight: 800; color: var(--primary-dark); font-size: 1.2rem; }
        .checkout-btn { width: 100%; margin-top: 12px; }
        .cart-line {
            border-bottom: 1px dashed var(--gray);
            padding: 14px 0;
            display: grid;
            grid-template-columns: 90px 1fr auto;
            gap: 14px;
            align-items: center;
        }
        .cart-line:last-child { border-bottom: none; }
        .cart-line .title { font-weight: 600; color: var(--primary-dark); }
        .cart-line .price { color: var(--primary); font-weight: 700; }
        .remove-btn { background-color: #ff6b6b; color: white; border: none; border-radius: 8px; padding: 8px 12px; }
        .remove-btn:hover { filter: brightness(0.95); }
        .empty-state { padding: 30px; color: var(--dark-gray); }
        .empty-state i { color: var(--primary); margin-right: 8px; }
        .wishlist-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(240px, 1fr)); gap: 16px; }
        .wishlist-tile .card-img-top { height: 170px; object-fit: cover; }
        .wishlist-actions { display: flex; gap: 8px; }
        
        /* Animations */
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        @keyframes fadeInDown {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        @keyframes slideInRight {
            from { transform: translateX(120%); }
            to { transform: translateX(0); }
        }
        
        @keyframes slideInDown {
            from { opacity: 0; transform: translateY(-50px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }
        
        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
            100% { transform: translateY(0px); }
        }
        
        .animate-pulse {
            animation: pulse 2s infinite;
        }
        
        .animate-float {
            animation: float 3s ease-in-out infinite;
        }
        
        /* Pages */
        .page {
            display: none;
            animation: fadeIn 0.5s ease;
        }
        
        .page.active {
            display: block;
        }
        
        /* Categories */
        .categories {
            padding: 3rem 0;
        }
        
        .category-list {
            display: flex;
            justify-content: center;
            gap: 2rem;
            flex-wrap: wrap;
        }
        
        .category-card {
            background: var(--light);
            padding: 2rem;
            border-radius: 12px;
            text-align: center;
            cursor: pointer;
            transition: all 0.4s cubic-bezier(0.22, 1, 0.36, 1);
            width: 220px;
            border-top: 3px solid var(--primary);
            position: relative;
            overflow: hidden;
        }
        
        .category-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: var(--primary);
            transform: scaleX(0);
            transform-origin: left;
            transition: transform 0.5s ease;
        }
        
        .category-card:hover {
            transform: translateY(-10px);
            box-shadow: var(--shadow-hover);
        }
        
        .category-card:hover::before {
            transform: scaleX(1);
        }
        
        .category-icon {
            font-size: 2.5rem;
            margin-bottom: 1rem;
            color: var(--primary);
            transition: all 0.4s cubic-bezier(0.22, 1, 0.36, 1);
        }
        
        .category-card:hover .category-icon {
            transform: rotate(15deg) scale(1.2);
            color: var(--primary-dark);
        }
        
        /* Footer */
        footer {
            background-color: var(--primary-dark);
            color: var(--light);
            padding: 60px 0 20px;
            margin-top: 80px;
        }
        
        .footer-content {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
            gap: 30px;
        }
        
        .footer-column {
            flex: 1;
            min-width: 250px;
            margin-bottom: 30px;
        }
        
        .footer-column h3 {
            color: var(--light);
            margin-bottom: 25px;
            position: relative;
            padding-bottom: 15px;
            font-size: 1.3rem;
        }
        
        .footer-column h3::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 50px;
            height: 3px;
            background: var(--light);
        }
        
        .footer-column p, .footer-column a {
            color: rgba(255,255,255,0.85);
            margin-bottom: 12px;
            display: block;
            transition: all 0.3s ease;
            text-decoration: none;
        }
        
        .footer-column a:hover {
            color: var(--light);
            transform: translateX(5px);
        }
        
        .social-icons {
            display: flex;
            gap: 15px;
            margin-top: 25px;
        }
        
        .social-icons a {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 45px;
            height: 45px;
            border-radius: 50%;
            background: rgba(255,255,255,0.1);
            color: var(--light);
            transition: all 0.4s cubic-bezier(0.22, 1, 0.36, 1);
            font-size: 1.1rem;
        }
        
        .social-icons a:hover {
            background: var(--light);
            color: var(--primary-dark);
            transform: translateY(-5px);
        }
        
        .copyright {
            text-align: center;
            padding-top: 30px;
            border-top: 1px solid rgba(255,255,255,0.15);
            margin-top: 40px;
            color: rgba(255,255,255,0.7);
            font-size: 0.9rem;
        }
        
        /* Responsive */
        @media (max-width: 1200px) {
            .footer-content {
                justify-content: space-around;
            }
        }
        
        @media (max-width: 992px) {
            .hero h1 {
                font-size: 2.8rem;
            }
            
            .category-card {
                width: 200px;
                padding: 1.8rem;
            }
            
            .section {
                padding: 60px 0;
            }
        }
        
        @media (max-width: 768px) {
            .hero {
                padding: 80px 0;
            }
            
            .hero h1 {
                font-size: 2.3rem;
            }
            
            .hero p {
                font-size: 1.1rem;
            }
            
            .card img {
                height: 200px;
            }
            
            .product-image {
                max-height: 350px;
            }
            
            .category-card {
                width: 160px;
                padding: 1.2rem;
            }
            
            .category-icon {
                font-size: 2rem;
            }
            
            .nav-btn {
                padding: 8px 15px;
                font-size: 0.9rem;
            }
            
            .footer-column {
                min-width: 200px;
            }
        }
        
        @media (max-width: 576px) {
            .hero h1 {
                font-size: 2rem;
            }
            
            .hero-btn {
                padding: 12px 25px;
                font-size: 0.9rem;
            }
            
            .card img {
                height: 180px;
            }
            
            .category-list {
                gap: 1rem;
            }
            
            .category-card {
                width: 140px;
                padding: 1rem;
            }
            
            .category-icon {
                font-size: 1.8rem;
            }
            
            .section-title {
                font-size: 1.8rem;
            }
            
            .footer-column {
                min-width: 100%;
                text-align: center;
            }
            
            .footer-column h3::after {
                left: 50%;
                transform: translateX(-50%);
            }
            
            .social-icons {
                justify-content: center;
            }
        }

        /* Product detail enhancements */
        .detail-chips { display: flex; flex-wrap: wrap; gap: 8px; margin: 12px 0; }
        .badge-chip { background: var(--light-gray); border: 1px solid var(--gray); color: var(--primary-dark); padding: 6px 10px; border-radius: 999px; font-weight: 600; font-size: 0.85rem; }
        .spec-list { margin: 10px 0 0 18px; }
        .spec-list li { margin-bottom: 6px; }
        .qty-control { display: inline-flex; align-items: center; gap: 6px; border: 1px solid var(--gray); border-radius: 10px; padding: 6px; background: var(--light-gray); }
        .qty-btn { background: var(--light); border: 1px solid var(--gray); width: 32px; height: 32px; border-radius: 8px; cursor: pointer; }
        .qty-input { width: 48px; text-align: center; border: none; background: transparent; font-weight: 700; }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar">
        <div class="container d-flex justify-content-between align-items-center">
            <a class="logo" href="#" onclick="showPage('home-page')">
                <i class="fas fa-couch logo-icon"></i>Mob<span>ilia</span>
            </a>
            <div>
                <a class="btn nav-btn wishlist-btn me-2" href="#" onclick="showPage('wishlist-page')">
                    <i class="fas fa-heart"></i> Favoris (<span id="wishlist-count">0</span>)
                </a>
                <a class="btn nav-btn cart-btn" href="#" onclick="showPage('cart-page')">
                    <i class="fas fa-shopping-cart"></i> Panier (<span id="cart-count">0</span>)
                </a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container mt-4">
        <div class="breadcrumbs">
            <a href="#" onclick="showPage('home-page')">Accueil</a>
            <span>/</span>
            <span>Salon</span>
        </div>
        <!-- Home Page -->
        <div id="home-page" class="page active">
            <!-- Hero Section -->
            <div class="hero text-center salon">
                <div class="hero-content">
                    <h1>Salon élégant et confortable</h1>
                    <div class="hero-tags">
                        <span class="tag"><i class="fas fa-couch"></i> Canapés</span>
                        <span class="tag"><i class="fas fa-chair"></i> Fauteuils</span>
                        <span class="tag"><i class="fas fa-table"></i> Tables basses</span>
                        <span class="tag"><i class="fas fa-swatchbook"></i> Velours & Bois</span>
                    </div>
                    <p>Découvrez nos canapés, fauteuils et tables basses pour un espace de vie chaleureux.</p>
                    <div class="hero-ctas" style="margin-top:20px;">
                        <a href="#products" class="btn hero-btn animate-float">
                            <i class="fas fa-search"></i> Voir les produits
                        </a>
                        <a href="#products" class="btn hero-btn hero-btn--outline">
                            <i class="fas fa-fire"></i> Nouveautés
                        </a>
                    </div>
                    <div class="hero-stats">
                        <div class="hero-stat"><i class="fas fa-check-circle" style="color: var(--primary);"></i>Qualité garantie</div>
                        <div class="hero-stat"><i class="fas fa-shipping-fast" style="color: var(--primary);"></i>Livraison rapide</div>
                        <div class="hero-stat"><i class="fas fa-shield-alt" style="color: var(--primary);"></i>Garantie 2 ans</div>
                    </div>
                </div>
            </div>

            <!-- Categories Section -->
            <section class="categories">
                <h2 class="section-title text-center">Nos Catégories</h2>
                <div class="category-list">
                    <div class="category-card" onclick="filterProducts('Salon')" >
                        <i class="fas fa-couch category-icon"></i>
                        <h3>Salon</h3>
                    </div>
                    <div class="category-card" onclick="filterProducts('Chambre')">
                        <i class="fas fa-bed category-icon"></i>
                        <h3>Chambre</h3>
                    </div>
                    <div class="category-card" onclick="filterProducts('Cuisine')">
                        <i class="fas fa-utensils category-icon"></i>
                        <h3>Cuisine</h3>
                    </div>
                    <div class="category-card" onclick="filterProducts('Décoration')">
                        <i class="fas fa-home category-icon"></i>
                        <h3>Décoration Maison</h3>
                    </div>
                </div>
            </section>

            <!-- Products Section -->
            <div id="products" class="mt-5">
                <h2 class="section-title text-center">Nos Produits Phares</h2>
                <div class="row" id="products-container">
                    <!-- Products will be loaded here by JavaScript -->
                </div>
            </div>
        </div>

        <!-- Product Detail Page -->
        <div id="product-page" class="page">
            <button class="btn hero-btn mb-4" onclick="showPage('home-page')">
                <i class="fas fa-arrow-left"></i> Retour aux produits
            </button>
            <div class="row product-detail" id="product-detail-container">
                <!-- Product details will be loaded here by JavaScript -->
            </div>
        </div>

        <!-- Cart Page -->
        <div id="cart-page" class="page">
            <h2 class="section-title text-center"><span class="cart-header"><i class="fas fa-shopping-cart"></i> Votre Panier</span></h2>
            <div class="cart-layout">
                <div class="cart-items-card">
                    <div id="cart-items"></div>
                </div>
                <aside class="cart-summary">
                    <div class="summary-row"><span>Sous-total</span><span id="cart-subtotal">0 TND</span></div>
                    <div class="summary-row"><span>Livraison</span><span id="cart-shipping">Gratuite</span></div>
                    <div class="summary-row summary-total"><span>Total</span><span id="cart-total">0 TND</span></div>
                    <button class="btn hero-btn checkout-btn" onclick="checkout()">
                        <i class="fas fa-check"></i> Passer la commande
                    </button>
                </aside>
            </div>
        </div>

        <!-- Wishlist Page -->
        <div id="wishlist-page" class="page">
            <h2 class="section-title text-center"><span class="wishlist-header"><i class="fas fa-heart"></i> Votre Liste de Favoris</span></h2>
            <div class="wishlist-card">
                <div id="wishlist-items"></div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer text-center">
        <div class="container">
            <div class="footer-content">
                <div class="footer-column">
                    <h3>Mobilia</h3>
                    <p>Votre destination premium pour le mobilier tunisien de qualité. Nous offrons des meubles élégants et durables pour chaque pièce de votre maison.</p>
                    <div class="social-icons">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-pinterest-p"></i></a>
                    </div>
                </div>
                
                <div class="footer-column">
                    <h3>Contact</h3>
                    <p><i class="fas fa-map-marker-alt"></i> 123 Avenue Habib Bourguiba, Tunis</p>
                    <p><i class="fas fa-phone"></i> +216 71 123 456</p>
                    <p><i class="fas fa-envelope"></i> contact@mobilia.tn</p>
                    <p><i class="fas fa-clock"></i> Lun-Sam: 9h-19h</p>
                </div>
                
                <div class="footer-column">
                    <h3>Informations</h3>
                    <a href="#">À propos de nous</a>
                    <a href="#">Livraison et retour</a>
                    <a href="#">Politique de confidentialité</a>
                    <a href="#">Conditions générales</a>
                    <a href="#">FAQ</a>
                </div>
            </div>
            
            <div class="copyright">
                <p>&copy; 2023 Mobilia. Tous droits réservés. Mobilier Tunisien.</p>
            </div>
        </div>
    </footer>

    <script>
        // Données des produits
        const products = [
            { 
                id: 1, 
                name: "Canapé Moderne Vert", 
                price: 129900, 
                image: "https://images.unsplash.com/photo-1555041469-a586c61ea9bc", 
                category: "Salon",
                subtitle: "Velours premium",
                rating: 4.6,
                reviews: 0,
                badges: ["Nouveau"],
                description: "Ce canapé moderne en velours vert apporte une touche d'élégance à votre salon. Confortable et spacieux, il est idéal pour les moments de détente en famille ou entre amis.",
                specs: ["Dimensions: 200x90x80 cm", "Tissu velours résistant", "Structure en bois massif", "Coussins amovibles", "Livraison incluse"]
            },
            { 
                id: 2, 
                name: "Canapé d'angle 5 places", 
                price: 89900, 
                image: "https://www.homifab.com/72622-large_default/canape-d-angle-5-places-convertible-reversible-avec-coffre-de-rangement-en-velours-cotele-gris-clair-harper-new.jpg", 
                category: "Salon",
                subtitle: "Armoire 3 portes",
                rating: 4.3,
                reviews: 0,
                badges: ["Best-seller"],
                description: "Canapé d'angle spacieux avec rangements intégrés. Parfait pour les grands salons et les familles nombreuses. Tissu résistant et facile à entretenir.",
                specs: ["Dimensions: 280x160x90 cm", "5 places", "Rangements intégrés", "Mécanisme convertible", "Livraison incluse"]
            },
            { 
                id: 3, 
                name: "Canapé lit spécial", 
                price: 159900, 
                image: "https://th.bing.com/th/id/R.a088832973d15518597d0d26651edd1c?rik=HUVoPXMn%2fq1O3g&pid=ImgRaw&r=0", 
                category: "Salon",
                subtitle: "Convertible 2 places",
                rating: 4.8,
                reviews: 0,
                badges: ["Promo"],
                description: "Canapé convertible en lit double avec mécanisme ultra simple. Idéal pour les petits espaces ou pour accueillir des invités. Matelas haute densité pour un confort optimal.",
                specs: ["Dimensions: 200x140x80 cm", "Lit double intégré", "Mécanisme simple", "Matelas haute densité", "Livraison incluse"]
            },
            { 
                id: 4, 
                name: "Fauteuil scandinave", 
                price: 50000, 
                image: "https://th.bing.com/th/id/OIP.xerfmyw-fmtcsSEbNVCvDgHaHa?rs=1&pid=ImgDetMain", 
                category: "Salon",
                subtitle: "Bois de hêtre",
                rating: 4.2,
                reviews: 0,
                badges: [],
                description: "Fauteuil design scandinave en bois de hêtre massif. Assise et dossier en tissu résistant. Apporte une touche moderne et chaleureuse à votre intérieur.",
                specs: ["Dimensions: 80x80x70 cm", "Bois de hêtre massif", "Tissu résistant", "Style scandinave", "Montage simple"]
            },
            { 
                id: 5, 
                name: "Lit double élégant", 
                price: 120000, 
                image: "https://images.unsplash.com/photo-1517705008128-361805f42e86", 
                category: "Chambre",
                description: "Lit double en bois massif avec tête de lit rembourrée. Design élégant et intemporel pour une chambre à coucher raffinée.",
                specs: ["Dimensions: 160x200 cm", "Bois massif de chêne", "Tête de lit rembourrée", "Support de matelas inclus", "Montage facile"]
            },
            { 
                id: 6, 
                name: "Table à manger extensible", 
                price: 95000, 
                image: "https://images.unsplash.com/photo-1567538096630-e0c55bd6374c", 
                category: "Cuisine",
                description: "Table à manger en bois massif avec système d'extension pratique. Passe de 4 à 6 personnes en quelques secondes.",
                specs: ["Dimensions: 120x80 cm (extensible à 160 cm)", "Bois massif traité", "Système d'extension facile", "4 à 6 places", "Finition résistante"]
            }
        ];
    
        // Variables globales
        let currentProductId = null;
        let currentRating = 0;
    
        // Initialisation
        document.addEventListener("DOMContentLoaded", function() {
            initStorage();
            displayProducts();
            updateCartCount();
            updateWishlistCount();
            
            // Animation de chargement
            document.body.style.opacity = '0';
            setTimeout(() => {
                document.body.style.transition = 'opacity 0.5s ease';
                document.body.style.opacity = '1';
            }, 100);
            
            // Animation navbar au scroll
            window.addEventListener('scroll', function() {
                const navbar = document.querySelector('.navbar');
                navbar.classList.toggle('scrolled', window.scrollY > 50);
            });
        });
    
        // Initialiser le stockage local
        function initStorage() {
            if (!localStorage.getItem('cart')) localStorage.setItem('cart', JSON.stringify([]));
            if (!localStorage.getItem('wishlist')) localStorage.setItem('wishlist', JSON.stringify([]));
            if (!localStorage.getItem('reviews')) localStorage.setItem('reviews', JSON.stringify({}));
        }
    
        // Afficher les produits
        function displayProducts(filterCategory = null) {
            const container = document.getElementById("products-container");
            if (!container) return;
            
            let filteredProducts = products;
            if (filterCategory) {
                filteredProducts = products.filter(p => p.category === filterCategory);
            }
            
            container.innerHTML = filteredProducts.map((product, index) => {
                const isInWishlist = checkWishlist(product.id);
                return `
                    <div class="col-md-3 mb-4">
                        <div class="card">
                            <div class="category-badge">${product.category}</div>
                            ${product.badges && product.badges[0] ? `<div class=\"pill-badge\">${product.badges[0]}</div>` : ''}
                            <button class="wishlist-icon ${isInWishlist ? 'active' : ''}" onclick="toggleWishlist(${product.id}, this)">
                                <i class="fas fa-heart"></i>
                            </button>
                            <img src="${product.image}" class="card-img-top" alt="${product.name}" 
                                 onclick="showProductDetail(${product.id})">
                            <div class="card-body">
                                <h5 class="card-title" onclick="showProductDetail(${product.id})" style="cursor: pointer;">${product.name}</h5>
                                ${product.subtitle ? `<div class=\"card-subtitle\">${product.subtitle}</div>` : ''}
                                <div class="rating-row"><span class="stars">${renderStars(product.rating || 0)}</span><span>(${product.reviews || 0} avis)</span></div>
                                <div class="price-row"><span class="current">${(product.price / 100).toLocaleString()} TND</span><span class="text-muted"><del>${(product.price * 1.2 / 100).toLocaleString()} TND</del></span></div>
                                <div class="card-actions">
                                    <button class="btn add-to-cart btn-add" onclick="addToCart(${product.id}, event)"><i class="fas fa-shopping-cart"></i> Ajouter</button>
                                    <button class="heart-circle" onclick="toggleWishlist(${product.id}, this)"><i class="fas fa-heart"></i></button>
                                </div>
                            </div>
                        </div>
                    </div>`;
            }).join('');
        }
    
        // Filtrer les produits par catégorie
        function filterProducts(category) {
            displayProducts(category);
            window.scrollTo({
                top: document.getElementById("products").offsetTop - 100,
                behavior: 'smooth'
            });
        }
    
        // Afficher les détails d'un produit
        function showProductDetail(productId) {
            const product = products.find(p => p.id === productId);
            if (!product) return;
            
            currentProductId = productId;
            const productReviews = getProductReviews(productId);
            const averageRating = calculateAverageRating(productReviews);
            
            document.getElementById("product-detail-container").innerHTML = `
                <div class="col-md-6">
                    <img src="${product.image}" class="img-fluid product-image" alt="${product.name}">
                </div>
                <div class="col-md-6">
                    <h2>${product.name}</h2>
                    <div class="mb-3">
                        <span class="badge" style="background-color: var(--primary); color: #fff;">${product.category}</span>
                    </div>
                    <h3 style="color: var(--primary)">${(product.price / 100).toLocaleString()} TND</h3>
                    <p class="text-muted"><del>${(product.price * 1.2 / 100).toLocaleString()} TND</del></p>
                    <div class="detail-chips">
                        <span class="badge-chip">${(product.attributes?.style || 'Moderne').toString().charAt(0).toUpperCase() + (product.attributes?.style || 'Moderne').toString().slice(1)}</span>
                        <span class="badge-chip">${(product.attributes?.matiere || 'Bois')}</span>
                        <span class="badge-chip">${(product.attributes?.couleur || 'Gris')}</span>
                    </div>
                    <p class="mt-2">${product.description}</p>
                    
                    <h5 class="mt-4">Caractéristiques:</h5>
                    <ul class="spec-list">
                        ${product.specs.map(spec => `<li>${spec}</li>`).join('')}
                    </ul>
                    
                    <div class="mt-4 d-flex gap-2 align-items-center">
                        <div class="qty-control">
                            <button class="qty-btn" onclick="adjustQty(-1)">-</button>
                            <input id="qty-input" class="qty-input" type="number" value="1" min="1" inputmode="numeric" oninput="validateQty(this)">
                            <button class="qty-btn" onclick="adjustQty(1)">+</button>
                        </div>
                        <button class="btn add-to-cart flex-grow-1" onclick="addToCart(${product.id}, event, getQty())">
                            <i class="fas fa-cart-plus"></i> Ajouter au panier
                        </button>
                        <button class="btn wishlist-toggle" onclick="toggleWishlist(${product.id})">
                            <i class="fas fa-heart"></i> ${checkWishlist(product.id) ? 'Retirer' : 'Favoris'}
                        </button>
                    </div>
                    
                    <!-- Improved Reviews Section -->
                    <div class="reviews-section mt-5">
                        <div class="reviews-header">
                            <div class="average-rating">
                                <div class="average-rating-value">${averageRating.toFixed(1)}</div>
                                <div class="star-rating">
                                    ${renderStars(averageRating)}
                                </div>
                            </div>
                            <button class="btn add-to-cart" onclick="showReviewModal()">
                                <i class="fas fa-star"></i> Donner votre avis
                            </button>
                        </div>
                        
                        <div id="product-reviews">
                            ${productReviews.length > 0 ? `
                                <h4 class="mb-4">Avis des clients (${productReviews.length})</h4>
                                ${renderReviews(productReviews)}
                            ` : '<p class="text-center py-3">Aucun avis pour ce produit</p>'}
                        </div>
                    </div>
                </div>
            `;
            
            showPage('product-page');
        }
    
        // Gestion des pages
        function showPage(pageId) {
            document.querySelectorAll('.page').forEach(page => {
                page.classList.remove('active');
            });
            document.getElementById(pageId).classList.add('active');
            
            // Mettre à jour les pages spécifiques si nécessaire
            if (pageId === 'cart-page') {
                showCartPage();
            } else if (pageId === 'wishlist-page') {
                showWishlistPage();
            } else if (pageId === 'home-page') {
                displayProducts();
            }
        }
    
        function showCartPage() {
            const cart = getCart();
            const total = cart.reduce((sum, item) => sum + item.price, 0);
            const itemsContainer = document.getElementById("cart-items");
            if (!itemsContainer) return;

            if (cart.length === 0) {
                itemsContainer.innerHTML = `<div class="empty-state text-center"><i class="fas fa-shopping-basket"></i> Votre panier est vide</div>`;
            } else {
                itemsContainer.innerHTML = cart.map(item => `
                    <div class="cart-line">
                        <img src="${item.image}" class="img-fluid rounded" style="max-height: 80px; width: 90px; object-fit: cover;">
                        <div>
                            <div class="title">${item.name}</div>
                            <div class="text-muted">Catégorie: ${item.category || '—'}</div>
                        </div>
                        <div class="text-end">
                            <div class="price">${(item.price / 100).toLocaleString()} TND</div>
                            <button class="remove-btn" onclick="removeFromCart(${item.id}, event)"><i class="fas fa-trash"></i></button>
                        </div>
                    </div>
                `).join('');
            }

            const totalText = `${(total / 100).toLocaleString()} TND`;
            const subtotalEl = document.getElementById("cart-subtotal");
            if (subtotalEl) subtotalEl.textContent = totalText;
            const totalEl = document.getElementById("cart-total");
            if (totalEl) totalEl.textContent = totalText;
        }
    
        function showWishlistPage() {
            const wishlist = getWishlist();
            const wishlistItems = products.filter(p => wishlist.includes(p.id));
            const el = document.getElementById("wishlist-items");
            if (!el) return;

            if (wishlistItems.length === 0) {
                el.innerHTML = `<div class="empty-state text-center"><i class="fas fa-heart"></i> Votre liste de favoris est vide</div>`;
                return;
            }

            el.innerHTML = `<div class="wishlist-grid">${wishlistItems.map(item => `
                <div class="wishlist-tile">
                    <div class="card">
                        <img src="${item.image}" class="card-img-top" style="cursor: pointer;" onclick="showProductDetail(${item.id})">
                        <div class="card-body">
                            <h5 class="card-title" style="cursor: pointer;" onclick="showProductDetail(${item.id})">${item.name}</h5>
                            <div class="text-success">${(item.price / 100).toLocaleString()} TND</div>
                            <p class="text-muted">${item.description.substring(0, 80)}...</p>
                            <div class="wishlist-actions">
                                <button class="btn add-to-cart" onclick="addToCart(${item.id}, event)"><i class="fas fa-cart-plus"></i> Panier</button>
                                <button class="btn" style="background-color: #ff6b6b; color: #fff;" onclick="toggleWishlist(${item.id})"><i class="fas fa-heart-broken"></i> Retirer</button>
                            </div>
                        </div>
                    </div>
                </div>
            `).join('')}</div>`;
        }
    
        // Gestion du panier
        function addToCart(productId, event, quantity = 1) {
            if (event) event.stopPropagation();
            
            const product = products.find(p => p.id === productId);
            if (!product) return;
            
            const cart = getCart();
            for (let i = 0; i < Math.max(1, Number(quantity || 1)); i++) {
                cart.push(product);
            }
            saveCart(cart);
            updateCartCount();
            
            showNotification(`${product.name} a été ajouté au panier!`);
        }
    
        function removeFromCart(productId, event) {
            if (event) event.stopPropagation();
            
            const cart = getCart();
            const index = cart.findIndex(item => item.id === productId);
            if (index !== -1) {
                const removedItem = cart.splice(index, 1)[0];
                saveCart(cart);
                updateCartCount();
                showCartPage();
                
                showNotification(`${removedItem.name} retiré du panier`);
            }
        }
    
        function getCart() {
            return JSON.parse(localStorage.getItem('cart')) || [];
        }
        
        function saveCart(cart) {
            localStorage.setItem('cart', JSON.stringify(cart));
        }
    
        function updateCartCount() {
            document.getElementById("cart-count").textContent = getCart().length;
        }
    
        // Gestion de la wishlist
        function toggleWishlist(productId, element = null) {
            const wishlist = getWishlist();
            const index = wishlist.indexOf(productId);
            
            if (index === -1) {
                wishlist.push(productId);
                if (element) {
                    element.classList.add('active');
                    element.innerHTML = '<i class="fas fa-heart"></i>';
                }
                showNotification("Produit ajouté aux favoris");
            } else {
                wishlist.splice(index, 1);
                if (element) {
                    element.classList.remove('active');
                    element.innerHTML = '<i class="far fa-heart"></i>';
                }
                showNotification("Produit retiré des favoris");
                
                if (document.getElementById("wishlist-page").classList.contains('active')) {
                    showWishlistPage();
                }
            }
            
            saveWishlist(wishlist);
            updateWishlistCount();
        }
    
        function checkWishlist(productId) {
            return getWishlist().includes(productId);
        }
    
        function getWishlist() {
            return JSON.parse(localStorage.getItem('wishlist')) || [];
        }
    
        function saveWishlist(wishlist) {
            localStorage.setItem('wishlist', JSON.stringify(wishlist));
        }
    
        function updateWishlistCount() {
            document.getElementById("wishlist-count").textContent = getWishlist().length;
        }
    
        // Gestion des avis
        function getProductReviews(productId) {
            const allReviews = JSON.parse(localStorage.getItem('reviews')) || {};
            return allReviews[productId] || [];
        }
    
        function calculateAverageRating(reviews) {
            return reviews.length > 0 
                ? (reviews.reduce((sum, review) => sum + review.rating, 0) / reviews.length)
                : 0;
        }
    
        function showReviewModal() {
            currentRating = 0;
            
            const modalHTML = `
                <div id="reviewModal" style="position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.8); display: flex; justify-content: center; align-items: center; z-index: 1000;">
                    <div style="background: var(--light); padding: 30px; border-radius: 12px; width: 90%; max-width: 500px; border-top: 5px solid var(--primary);">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                            <h3 style="color: var(--primary)">Donnez votre avis</h3>
                            <button onclick="document.getElementById('reviewModal').remove()" style="background: none; border: none; color: var(--dark); font-size: 1.5rem; cursor: pointer;">&times;</button>
                        </div>
                        
                        <div style="margin-bottom: 20px;">
                            <label style="display: block; margin-bottom: 10px; color: var(--dark); font-weight: 600;">Note</label>
                            <div class="rating-input">
                                <i class="far fa-star" data-rating="1" onclick="setRating(1)"></i>
                                <i class="far fa-star" data-rating="2" onclick="setRating(2)"></i>
                                <i class="far fa-star" data-rating="3" onclick="setRating(3)"></i>
                                <i class="far fa-star" data-rating="4" onclick="setRating(4)"></i>
                                <i class="far fa-star" data-rating="5" onclick="setRating(5)"></i>
                            </div>
                        </div>
                        
                        <div style="margin-bottom: 20px;">
                            <label for="review-comment" style="display: block; margin-bottom: 10px; color: var(--dark); font-weight: 600;">Commentaire (optionnel)</label>
                            <textarea id="review-comment" class="form-control" placeholder="Décrivez votre expérience avec ce produit..."></textarea>
                        </div>
                        
                        <button onclick="submitReview()" class="submit-review-btn">
                            <i class="fas fa-paper-plane"></i> Envoyer l'avis
                        </button>
                    </div>
                </div>
            `;
            
            document.body.insertAdjacentHTML('beforeend', modalHTML);
        }
        
        function setRating(rating) {
            currentRating = rating;
            const stars = document.querySelectorAll('#reviewModal .rating-input i');
            
            stars.forEach((star, index) => {
                if (index < rating) {
                    star.classList.remove('far');
                    star.classList.add('fas', 'active');
                } else {
                    star.classList.remove('fas', 'active');
                    star.classList.add('far');
                }
            });
        }
    
        function submitReview() {
            const comment = document.getElementById('review-comment').value.trim();
            
            if (currentRating === 0) {
                showNotification("Veuillez sélectionner une note", 'error');
                return;
            }
            
            const allReviews = JSON.parse(localStorage.getItem('reviews')) || {};
            if (!allReviews[currentProductId]) {
                allReviews[currentProductId] = [];
            }
            
            allReviews[currentProductId].push({
                rating: currentRating,
                comment: comment,
                date: new Date().toLocaleDateString('fr-FR', { year: 'numeric', month: 'long', day: 'numeric' }),
                author: "Utilisateur Anonyme"
            });
            
            localStorage.setItem('reviews', JSON.stringify(allReviews));
            document.getElementById('reviewModal').remove();
            showProductDetail(currentProductId);
            
            showNotification("Merci pour votre avis!");
        }
    
        // Commandes
        function checkout() {
            const cart = getCart();
            if (cart.length === 0) {
                showNotification("Votre panier est vide!", 'error');
                return;
            }
            
            if (confirm(`Confirmez-vous votre commande de ${(cart.reduce((sum, item) => sum + item.price, 0) / 100).toLocaleString()} TND ?`)) {
                // Envoyer la commande (simulation)
                const orderNumber = Math.floor(Math.random() * 1000000);
                
                // Vider le panier
                localStorage.setItem('cart', JSON.stringify([]));
                updateCartCount();
                showCartPage();
                
                // Afficher confirmation
                showNotification(`Commande #${orderNumber} passée avec succès! Merci pour votre achat.`, 'success');
            }
        }
    
        // Utilitaires
        function renderStars(rating) {
            let stars = '';
            const fullStars = Math.floor(rating);
            const hasHalfStar = rating % 1 >= 0.5;
            
            for (let i = 1; i <= 5; i++) {
                if (i <= fullStars) {
                    stars += '<i class="fas fa-star"></i>';
                } else if (i === fullStars + 1 && hasHalfStar) {
                    stars += '<i class="fas fa-star-half-alt"></i>';
                } else {
                    stars += '<i class="far fa-star"></i>';
                }
            }
            
            return stars;
        }
    
        function renderReviews(reviews) {
            return reviews.map(review => `
                <div class="review-card">
                    <div class="review-header">
                        <div class="review-author">${review.author}</div>
                        <div class="review-date">${review.date}</div>
                    </div>
                    <div class="star-rating mb-2">
                        ${renderStars(review.rating)}
                    </div>
                    ${review.comment ? `<div class="review-content">${review.comment}</div>` : ''}
                </div>
            `).join('');
        }
    
        function showNotification(message, type = 'success') {
            const notification = document.createElement('div');
            notification.className = `notification ${type}`;
            
            notification.innerHTML = `
                <i class="fas ${type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'} notification-icon"></i> 
                <span>${message}</span>
            `;
            
            document.body.appendChild(notification);
            
            // Démarrer l'animation
            setTimeout(() => {
                notification.style.transform = 'translateX(0)';
            }, 10);
            
            // Supprimer après 3 secondes
            setTimeout(() => {
                notification.style.transform = 'translateX(120%)';
                setTimeout(() => notification.remove(), 400);
            }, 3000);
        }

        // Quantity helpers
        function getQty() {
            const input = document.getElementById('qty-input');
            if (!input) return 1;
            const val = parseInt(input.value, 10);
            return isNaN(val) || val < 1 ? 1 : val;
        }
        function adjustQty(delta) {
            const input = document.getElementById('qty-input');
            if (!input) return;
            const next = Math.max(1, (parseInt(input.value, 10) || 1) + delta);
            input.value = next;
        }
        function validateQty(el) {
            const val = parseInt(el.value, 10);
            el.value = isNaN(val) || val < 1 ? 1 : val;
        }
    </script>
</body>
</html>