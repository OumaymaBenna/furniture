<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mobilia - Mobilier Tunisien Premium</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Rajdhani:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --vert: #2e8b57; /* Vert principal */
            --vert-fonce: #1f5e3a;
            --vert-clair: #4caf7d;
            --blanc: #ffffff;
            --beige: #f5f5dc;
            --gris: #f8f9fa;
        }
    
        body {
            font-family: 'Rajdhani', sans-serif;
            background-color: var(--blanc);
            color: #333;
            line-height: 1.6;
        }
    
        /* ==================== NOUVELLE NAVBAR AMÉLIORÉE ==================== */
        .navbar {
            background-color: var(--blanc);
            box-shadow: 0 2px 15px rgba(0, 0, 0, 0.08);
            padding: 15px 0;
            transition: all 0.3s ease;
        }
        
        .navbar.scrolled {
            padding: 10px 0;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        }
        
        /* Logo */
        .navbar-brand {
            font-size: 1.8rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            color: var(--vert-fonce) !important;
            transition: all 0.3s;
        }
        
        .logo-text {
            letter-spacing: 1px;
        }
        
        .logo-dot {
            color: var(--vert);
            transition: all 0.3s;
        }
        
        .navbar-brand:hover .logo-dot {
            transform: rotate(90deg);
        }
        
        /* Bouton mobile */
        .navbar-toggler {
            border: none;
            font-size: 1.5rem;
            color: var(--vert);
            padding: 0.5rem;
        }
        
        .navbar-toggler:focus {
            box-shadow: none;
        }
        
        /* Liens de navigation */
        .nav-link {
            font-weight: 600;
            color: var(--vert-fonce) !important;
            padding: 0.5rem 1rem !important;
            margin: 0 0.25rem;
            position: relative;
            transition: all 0.3s;
        }
        
        .nav-link::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            background: var(--vert);
            bottom: 0;
            left: 1rem;
            transition: width 0.3s;
        }
        
        .nav-link:hover::after,
        .nav-link.active::after {
            width: calc(100% - 2rem);
        }
        
        /* Dropdown */
        .dropdown-menu {
            border: none;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
            margin-top: 10px;
            border-radius: 8px;
            padding: 0.5rem 0;
        }
        
        .dropdown-item {
            padding: 0.5rem 1.5rem;
            font-weight: 500;
            color: var(--vert-fonce);
            transition: all 0.2s;
        }
        
        .dropdown-item:hover {
            background-color: var(--vert);
            color: white !important;
        }
        
        /* Barre de recherche */
        .search-container {
            position: relative;
            width: 200px;
            transition: all 0.3s;
        }
        
        .search-icon {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--vert);
        }
        
        .search-input {
            width: 100%;
            padding: 8px 15px 8px 40px;
            border: 1px solid rgba(31, 94, 58, 0.2);
            border-radius: 30px;
            outline: none;
            transition: all 0.3s;
            font-size: 0.9rem;
        }
        
        .search-input:focus {
            border-color: var(--vert);
            box-shadow: 0 0 0 3px rgba(46, 139, 87, 0.1);
            width: 250px;
        }
        
        /* Icônes */
        .nav-icon {
            position: relative;
            color: var(--vert-fonce);
            font-size: 1.2rem;
            transition: all 0.3s;
            padding: 0.5rem;
        }
        
        .nav-icon:hover {
            color: var(--vert);
            transform: translateY(-2px);
        }
        
        .icon-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            background-color: #dc3545;
            color: white;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.7rem;
            font-weight: bold;
        }
        
        /* Utilisateur connecté */
        .user-dropdown {
            display: flex;
            align-items: center;
            color: var(--vert-fonce);
            text-decoration: none;
            transition: all 0.3s;
            padding: 0.5rem;
        }
        
        .user-icon {
            font-size: 1.8rem;
            margin-right: 8px;
        }
        
        .user-name {
            font-weight: 600;
        }
        
        .user-dropdown:hover {
            color: var(--vert);
        }
        
        .logout-btn {
            width: 100%;
            text-align: left;
            background: none;
            border: none;
        }
        
        /* Boutons connexion/inscription */
        .auth-buttons {
            display: flex;
            align-items: center;
        }
        
        .btn-login {
            background: none;
            color: var(--vert-fonce);
            font-weight: 600;
            border: 1px solid var(--vert);
            border-radius: 30px;
            padding: 8px 20px;
            transition: all 0.3s;
        }
        
        .btn-login:hover {
            background-color: var(--vert);
            color: white;
        }
        
        .btn-register {
            background-color: var(--vert);
            color: white;
            font-weight: 600;
            border: none;
            border-radius: 30px;
            padding: 8px 20px;
            transition: all 0.3s;
        }
        
        .btn-register:hover {
            background-color: var(--vert-fonce);
            transform: translateY(-2px);
        }
        
        /* Responsive */
        @media (max-width: 992px) {
            .search-container {
                margin: 15px 0;
                width: 100%;
            }
            
            .search-input:focus {
                width: 100%;
            }
            
            .auth-buttons {
                margin-top: 15px;
                width: 100%;
                justify-content: center;
            }
            
            .dropdown-menu {
                margin-top: 0;
                border-radius: 0;
                box-shadow: none;
                border: none;
            }
        }
        /* ==================== FIN DE LA NOUVELLE NAVBAR ==================== */
    
        /* Boutons */
        .btn-vert {
            background-color: var(--vert);
            color: white;
            border: none;
            transition: all 0.3s;
            font-weight: 600;
        }
    
        .btn-vert:hover {
            background-color: var(--vert-fonce);
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(46, 139, 87, 0.2);
        }
    
        .btn-outline-vert {
            border: 2px solid var(--vert);
            color: var(--vert);
            font-weight: 600;
            transition: all 0.3s;
        }
    
        .btn-outline-vert:hover {
            background-color: var(--vert);
            color: white;
        }
    
        /* Icones panier et favoris */
        .icon-btn {
            background: none;
            border: none;
            font-size: 1.2rem;
            color: var(--vert);
            transition: all 0.3s;
            position: relative;
        }
    
        .icon-btn:hover {
            color: var(--vert-fonce);
            transform: scale(1.1);
        }
    
        .badge-count {
            position: absolute;
            top: -8px;
            right: -8px;
            background-color: #dc3545;
            color: white;
            border-radius: 50%;
            width: 22px;
            height: 22px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.7rem;
            font-weight: bold;
        }
    
        /* Hero Section */
        .hero-section {
            background: linear-gradient(rgba(46, 139, 87, 0.8), rgba(46, 139, 87, 0.8)), 
                        url('https://images.unsplash.com/photo-1556228453-efd6c1ff04f6?ixlib=rb-4.0.3&auto=format&fit=crop&w=1470&q=80');
            background-size: cover;
            background-position: center;
            color: white;
            padding: 150px 0;
            position: relative;
        }
    
        .hero-content {
            position: relative;
            z-index: 2;
        }
    
        /* Catégories */
        .category-card {
            position: relative;
            overflow: hidden;
            border-radius: 10px;
            height: 250px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            transition: all 0.4s;
        }
    
        .category-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(46, 139, 87, 0.2);
        }
    
        .category-card img {
            height: 100%;
            width: 100%;
            object-fit: cover;
            transition: transform 0.5s;
        }
    
        .category-card:hover img {
            transform: scale(1.1);
        }
    
        .category-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: linear-gradient(to top, rgba(46, 139, 87, 0.9), transparent);
            color: white;
            padding: 20px;
        }
    
        /* Produits */
        .product-card {
            border: 1px solid rgba(0,0,0,0.1);
            border-radius: 10px;
            overflow: hidden;
            background: white;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            transition: all 0.4s;
            position: relative;
        }
    
        .product-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(46, 139, 87, 0.15);
        }
    
        .product-img {
            height: 200px;
            width: 100%;
            object-fit: cover;
            transition: transform 0.5s;
        }
    
        .product-card:hover .product-img {
            transform: scale(1.05);
        }
    
        .product-badge {
            position: absolute;
            top: 10px;
            right: 10px;
            background-color: var(--vert);
            color: white;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }
    
        .favorite-btn {
            position: absolute;
            top: 10px;
            left: 10px;
            background: rgba(255,255,255,0.8);
            border: none;
            width: 35px;
            height: 35px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--vert);
            transition: all 0.3s;
        }
    
        .favorite-btn:hover, .favorite-btn.active {
            background: var(--vert);
            color: white;
        }
    
        .rating {
            color: #ffc107;
            margin-bottom: 10px;
        }
    
        /* Footer */
        footer {
            background-color: var(--vert-fonce);
            color: white;
            padding: 60px 0 30px;
        }
    
        .footer-logo {
            font-size: 1.8rem;
            font-weight: 700;
            color: white;
            margin-bottom: 20px;
            display: inline-block;
        }
    
        .footer-about {
            margin-bottom: 20px;
        }
    
        .footer-links h5, .footer-contact h5 {
            font-weight: 700;
            margin-bottom: 20px;
            position: relative;
            padding-bottom: 10px;
        }
    
        .footer-links h5::after, .footer-contact h5::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 40px;
            height: 2px;
            background: var(--blanc);
        }
    
        .footer-links ul {
            list-style: none;
            padding-left: 0;
        }
    
        .footer-links li {
            margin-bottom: 10px;
        }
    
        .footer-links a {
            color: rgba(255,255,255,0.8);
            text-decoration: none;
            transition: all 0.3s;
        }
    
        .footer-links a:hover {
            color: white;
            padding-left: 5px;
        }
    
        .footer-contact p {
            margin-bottom: 15px;
            display: flex;
            align-items: flex-start;
        }
    
        .footer-contact i {
            margin-right: 10px;
            color: var(--blanc);
            margin-top: 3px;
        }
    
        .social-links {
            display: flex;
            margin-top: 20px;
        }
    
        .social-links a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            background: rgba(255,255,255,0.1);
            color: white;
            border-radius: 50%;
            margin-right: 10px;
            transition: all 0.3s;
        }
    
        .social-links a:hover {
            background: var(--blanc);
            color: var(--vert);
            transform: translateY(-3px);
        }
    
        .footer-bottom {
            border-top: 1px solid rgba(255,255,255,0.1);
            padding-top: 30px;
            margin-top: 30px;
            text-align: center;
        }
    
        /* Animations */
        .animate-delay-1 {
            animation-delay: 0.2s;
        }
    
        .animate-delay-2 {
            animation-delay: 0.4s;
        }
    
        .animate-delay-3 {
            animation-delay: 0.6s;
        }
    
        .hover-scale {
            transition: transform 0.3s;
        }
    
        .hover-scale:hover {
            transform: scale(1.05);
        }

        /* Alertes */
        .alert-success {
            background-color: var(--vert);
            color: white;
            border: none;
            box-shadow: 0 4px 20px rgba(0,0,0,0.15);
            opacity: 1;
        }
    
        /* Responsive */
        @media (max-width: 768px) {
            .navbar-brand {
                font-size: 1.5rem;
            }
            
            .hero-section {
                padding: 100px 0;
            }
            
            .category-card {
                margin-bottom: 20px;
            }
        }
        /* Bouton Connexion */
        .btn-connexion {
            background-color: var(--beige);
            color: var(--vert-fonce);
            font-weight: 600;
            border: none;
            border-radius: 4px;
            padding: 8px 16px;
            transition: all 0.3s ease;
            text-decoration: none;
        }
    
        .btn-connexion:hover {
            background-color: white;
            color: var(--vert-fonce);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            transform: translateY(-2px);
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg sticky-top">
        <div class="container">
            <!-- Logo avec animation au hover -->
            <a class="navbar-brand" href="{{ route('home') }}">
                <span class="logo-text">MOBILIA</span>
                <span class="logo-dot" style="color: var(--vert);">.</span>
            </a>
            
            <!-- Bouton mobile -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <i class="fas fa-bars"></i>
            </button>
            
            <!-- Contenu de la navbar -->
            <div class="collapse navbar-collapse" id="navbarNav">
                <!-- Liens principaux -->
                <ul class="navbar-nav me-auto">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="categoriesDropdown" role="button" data-bs-toggle="dropdown">
                            Catégories
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="{{ route('chambre') }}">Salons</a></li>
                            <li><a class="dropdown-item" href="#">Chambres</a></li>
                            <li><a class="dropdown-item" href="#">Cuisines</a></li>
                            <li><a class="dropdown-item" href="#">Bureaux</a></li>
                            <li><a class="dropdown-item" href="#">Décoration</a></li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Nouveautés</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Promotions</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">À propos</a>
                    </li>
                </ul>
                
                <!-- Icônes et connexion -->
                <div class="d-flex align-items-center">
                    
                    
                    <!-- Favoris -->
                    <a href="#" class="nav-icon me-3" data-bs-toggle="tooltip" title="Favoris">
                        <i class="far fa-heart"></i>
                        <span class="icon-badge">3</span>
                    </a>
                    
                    <!-- Panier -->
                    <a href="{{ route('cart.index') }}" class="nav-icon me-3" data-bs-toggle="tooltip" title="Panier">
                        <i class="fas fa-shopping-bag"></i>
                        <span class="icon-badge cart-badge"></span>
                    </a>
                    
                    <!-- Compte utilisateur -->
                    @auth
                        <div class="dropdown">
                            <a class="user-dropdown" href="#" role="button" data-bs-toggle="dropdown">
                                <i class="fas fa-user-circle user-icon"></i>
                                <span class="user-name">{{ auth()->user()->name }}</span>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="#"><i class="fas fa-user me-2"></i>Mon compte</a></li>
                                <li><a class="dropdown-item" href="#"><i class="fas fa-history me-2"></i>Mes commandes</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form action="{{ route('logout') }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="dropdown-item logout-btn">
                                            <i class="fas fa-sign-out-alt me-2"></i>Déconnexion
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    @else
                        <div class="auth-buttons">
                            <a href="{{ route('login') }}" class="btn btn-login me-2">Connexion</a>
                            <a href="{{ route('register') }}" class="btn btn-register">Inscription</a>
                        </div>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    
    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container hero-content text-center animate__animated animate__fadeIn">
            <h1 class="display-4 fw-bold mb-4">MOBILIER TUNISIEN DE QUALITÉ</h1>
            <p class="lead mb-5">Découvrez notre collection exclusive de meubles artisanaux fabriqués en Tunisie</p>
            <a href="#" class="btn btn-light btn-lg px-4 me-2 animate__animated animate__pulse animate__infinite">Découvrir</a>
            <a href="#" class="btn btn-outline-light btn-lg px-4">Nouveautés</a>
        </div>
    </section>

    <!-- Catégories -->
    <section class="py-5">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bold">NOS CATÉGORIES</h2>
                <p class="text-muted">Explorez nos différentes gammes de mobilier tunisien</p>
            </div>
            <div class="row g-4">
                <div class="col-md-3 animate__animated animate__fadeInLeft">
                    <div class="category-card">
                        <img src="https://images.unsplash.com/photo-1555041469-a586c61ea9bc?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1470&q=80" alt="Salon" loading="lazy">
                        <div class="category-overlay">
                            <h3>Salons</h3>
                            <a href="{{ route('salon') }}" class="btn btn-sm btn-vert">Voir plus</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 animate__animated animate__fadeInLeft animate-delay-1">
                    <div class="category-card">
                        <img src="https://images.unsplash.com/photo-1583847268964-b28dc8f51f92?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1470&q=80" alt="Chambre" loading="lazy">
                        <div class="category-overlay">
                            <h3>Chambres</h3>
                            <a href="{{ route('chambre') }}" class="btn btn-sm btn-vert">Voir plus</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 animate__animated animate__fadeInLeft animate-delay-2">
                    <div class="category-card">
                        <img src="https://images.unsplash.com/photo-1600585152220-90363fe7e115?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1470&q=80" alt="Cuisine" loading="lazy">
                        <div class="category-overlay">
                            <h3>Cuisines</h3>
                            <a href="{{ route('cuisine') }}" class="btn btn-sm btn-vert">Voir plus</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 animate__animated animate__fadeInLeft animate-delay-3">
                    <div class="category-card">
                        <img src="https://images.unsplash.com/photo-1616486338812-3dadae4b4ace?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1632&q=80" alt="Décoration" loading="lazy">
                        <div class="category-overlay">
                            <h3>Décoration</h3>
                            <a  href="{{ route('decoration') }}" class="btn btn-sm btn-vert">Voir plus</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Produits phares -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center mb-5">
                <div>
                    <h2 class="fw-bold">NOS PRODUITS PHARES</h2>
                    <p class="text-muted mb-0">Découvrez nos meilleures ventes</p>
                </div>
                <a href="#" class="btn btn-outline-vert">Voir tout →</a>
            </div>
            <div class="row g-4">
                <div class="col-md-6 col-lg-3 animate__animated animate__fadeInUp">
                    <div class="product-card h-100">
                        <div class="position-relative">
                            <img src="https://images.unsplash.com/photo-1555041469-a586c61ea9bc?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1470&q=80" class="product-img" alt="Canapé" loading="lazy">
                            <span class="product-badge">Nouveau</span>
                            <button class="favorite-btn">
                                <i class="far fa-heart"></i>
                            </button>
                        </div>
                        <div class="p-3">
                            <div class="rating">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star-half-alt"></i>
                                <span class="text-muted ms-2">(24)</span>
                            </div>
                            <h5>Canapé en cuir vert</h5>
                            <p class="text-muted">Canapé 3 places en cuir écologique</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="fw-bold text-vert">1 299 DT</span>
                                <button class="btn btn-sm btn-vert" onclick="addToCart({
                                    id: 1, 
                                    name: 'Canapé en cuir vert', 
                                    price: 1299, 
                                    image: 'https://images.unsplash.com/photo-1555041469-a586c61ea9bc?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1470&q=80'
                                })">Ajouter</button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3 animate__animated animate__fadeInUp animate-delay-1">
                    <div class="product-card h-100">
                        <div class="position-relative">
                            <img src="https://images.unsplash.com/photo-1567538096630-e0c55bd6374c?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=687&q=80" class="product-img" alt="Table" loading="lazy">
                            <button class="favorite-btn active">
                                <i class="fas fa-heart"></i>
                            </button>
                        </div>
                        <div class="p-3">
                            <div class="rating">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="far fa-star"></i>
                                <span class="text-muted ms-2">(18)</span>
                            </div>
                            <h5>Table à manger</h5>
                            <p class="text-muted">Table en bois massif 6 personnes</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="fw-bold text-vert">850 DT</span>
                                <button class="btn btn-sm btn-vert" onclick="addToCart({
                                    id: 2, 
                                    name: 'Table à manger', 
                                    price: 850, 
                                    image: 'https://images.unsplash.com/photo-1567538096630-e0c55bd6374c?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=687&q=80'
                                })">Ajouter</button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3 animate__animated animate__fadeInUp animate-delay-2">
                    <div class="product-card h-100">
                        <div class="position-relative">
                            <img src="https://a.1stdibscdn.com/antique-walnut-wardrobe-armoire-dresser-for-sale/f_54082/f_289638021654291562659/f_28963802_1654291563100_bg_processed.jpg?disable=upscale&auto=webp&quality=60&width=640" class="product-img" alt="Armoire" loading="lazy">
                            <span class="product-badge">Promo</span>
                            <button class="favorite-btn">
                                <i class="far fa-heart"></i>
                            </button>
                        </div>
                        <div class="p-3">
                            <div class="rating">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <span class="text-muted ms-2">(32)</span>
                            </div>
                            <h5>Armoire traditionnelle</h5>
                            <p class="text-muted">Armoire en bois sculpté à la main</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="fw-bold text-vert">1 150 DT</span>
                                <button class="btn btn-sm btn-vert" onclick="addToCart({
                                    id: 3, 
                                    name: 'Armoire traditionnelle', 
                                    price: 1150, 
                                    image: 'https://a.1stdibscdn.com/antique-walnut-wardrobe-armoire-dresser-for-sale/f_54082/f_289638021654291562659/f_28963802_1654291563100_bg_processed.jpg?disable=upscale&auto=webp&quality=60&width=640'
                                })">Ajouter</button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3 animate__animated animate__fadeInUp animate-delay-3">
                    <div class="product-card h-100">
                        <div class="position-relative">
                            <img src="https://images.unsplash.com/photo-1598300042247-d088f8ab3a91?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=735&q=80" class="product-img" alt="Chaise" loading="lazy">
                            <button class="favorite-btn">
                                <i class="far fa-heart"></i>
                            </button>
                        </div>
                        <div class="p-3">
                            <div class="rating">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star-half-alt"></i>
                                <span class="text-muted ms-2">(15)</span>
                            </div>
                            <h5>Chaise design</h5>
                            <p class="text-muted">Chaise en bois et métal</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="fw-bold text-vert">220 DT</span>
                                <button class="btn btn-sm btn-vert" onclick="addToCart({
                                    id: 4, 
                                    name: 'Chaise design', 
                                    price: 220, 
                                    image: 'https://images.unsplash.com/photo-1598300042247-d088f8ab3a91?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=735&q=80'
                                })">Ajouter</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Banner Promotion -->
    <section class="py-5" style="background-color: var(--vert-clair);">
        <div class="container text-center text-white">
            <h2 class="fw-bold mb-4 animate__animated animate__pulse animate__infinite">PROMOTION EXCEPTIONNELLE</h2>
            <p class="lead mb-4">Jusqu'à -30% sur toute la collection été 2023</p>
            <a href="#" class="btn btn-light btn-lg px-4">Profiter des soldes</a>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-5 mb-lg-0">
                    <a href="#" class="footer-logo">MOBILIA</a>
                    <p class="footer-about">Fabricant tunisien de mobilier haut de gamme depuis 1995. Nos meubles sont fabriqués artisanalement avec des matériaux locaux de qualité.</p>
                    <div class="social-links">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-pinterest-p"></i></a>
                        <a href="#"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
                <div class="col-md-4 col-lg-2 mb-4 mb-md-0">
                    <h5>CATÉGORIES</h5>
                    <ul class="footer-links">
                        <li><a href="#">Salons</a></li>
                        <li><a href="#">Chambres</a></li>
                        <li><a href="#">Cuisines</a></li>
                        <li><a href="#">Bureaux</a></li>
                        <li><a href="#">Décoration</a></li>
                    </ul>
                </div>
                <div class="col-md-4 col-lg-2 mb-4 mb-md-0">
                    <h5>INFORMATIONS</h5>
                    <ul class="footer-links">
                        <li><a href="#">Livraison</a></li>
                        <li><a href="#">Paiement</a></li>
                        <li><a href="#">Retours</a></li>
                        <li><a href="#">CGV</a></li>
                        <li><a href="#">FAQ</a></li>
                    </ul>
                </div>
                <div class="col-md-4 col-lg-4">
                    <h5>CONTACT</h5>
                    <div class="footer-contact">
                        <p><i class="fas fa-map-marker-alt"></i> Zone Industrielle, Sfax 3000, Tunisie</p>
                        <p><i class="fas fa-phone"></i> +216 12 345 678</p>
                        <p><i class="fas fa-envelope"></i> contact@mobilia.tn</p>
                        <p><i class="fas fa-clock"></i> Lun-Sam: 8h-18h</p>
                    </div>
                </div>
            </div>
            <div class="footer-bottom">
                <p class="mb-0">&copy; 2023 Mobilia. Tous droits réservés. | Fabriqué avec <i class="fas fa-heart"></i> en Tunisie</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Fonction pour ajouter un produit au panier
        function addToCart(product) {
            const cartItems = getCartItems();
            const existingItem = cartItems.find(item => item.id === product.id);
            
            if (existingItem) {
                existingItem.quantity += 1;
            } else {
                cartItems.push({
                    id: product.id,
                    name: product.name,
                    price: product.price,
                    image: product.image,
                    quantity: 1
                });
            }
            
            saveCartItems(cartItems);
            updateCartBadge();
            showAddToCartAlert(product.name);
        }
    
        // Fonction pour afficher une alerte lors de l'ajout au panier
        function showAddToCartAlert(productName) {
            const alert = document.createElement('div');
            alert.className = 'alert alert-success position-fixed top-0 end-0 m-3';
            alert.style.zIndex = '1100';
            alert.style.transition = 'opacity 0.5s';
            alert.innerHTML = `<i class="fas fa-check-circle me-2"></i> ${productName} a été ajouté à votre panier`;
            
            document.body.appendChild(alert);
            
            setTimeout(() => {
                alert.style.opacity = '0';
                setTimeout(() => alert.remove(), 500);
            }, 3000);
        }
    
        // Fonction pour récupérer les produits du panier depuis le localStorage
        function getCartItems() {
            return JSON.parse(localStorage.getItem('cart')) || [];
        }
    
        // Fonction pour sauvegarder les produits du panier dans le localStorage
        function saveCartItems(cartItems) {
            localStorage.setItem('cart', JSON.stringify(cartItems));
            updateCartBadge();
        }
    
        // Fonction pour mettre à jour le badge du panier dans la navbar
        function updateCartBadge() {
            const cartItems = getCartItems();
            const totalItems = cartItems.reduce((total, item) => total + item.quantity, 0);
            const badges = document.querySelectorAll('.icon-badge');
            
            badges.forEach(badge => {
                badge.textContent = totalItems > 0 ? totalItems : '';
            });
        }
    
        // Initialiser les produits avec des données de test
        const products = [
            {
                id: 1,
                name: "Canapé en cuir vert",
                price: 1299,
                image: "https://images.unsplash.com/photo-1555041469-a586c61ea9bc?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1470&q=80"
            },
            {
                id: 2,
                name: "Table à manger",
                price: 850,
                image: "https://images.unsplash.com/photo-1567538096630-e0c55bd6374c?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=687&q=80"
            },
            {
                id: 3,
                name: "Armoire traditionnelle",
                price: 1150,
                image: "https://a.1stdibscdn.com/antique-walnut-wardrobe-armoire-dresser-for-sale/f_54082/f_289638021654291562659/f_28963802_1654291563100_bg_processed.jpg?disable=upscale&auto=webp&quality=60&width=640"
            },
            {
                id: 4,
                name: "Chaise design",
                price: 220,
                image: "https://images.unsplash.com/photo-1598300042247-d088f8ab3a91?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=735&q=80"
            }
        ];
    
        // Au chargement de la page
        document.addEventListener('DOMContentLoaded', function() {
            // Animation navbar au scroll
            window.addEventListener('scroll', function() {
                const navbar = document.querySelector('.navbar');
                if (window.scrollY > 50) {
                    navbar.classList.add('scrolled');
                } else {
                    navbar.classList.remove('scrolled');
                }
            });
    
            // Animation des éléments au scroll
            const animateElements = document.querySelectorAll('.animate__animated');
            
            const animateOnScroll = () => {
                animateElements.forEach(element => {
                    const elementPosition = element.getBoundingClientRect().top;
                    const screenPosition = window.innerHeight / 1.3;
                    
                    if(elementPosition < screenPosition) {
                        const animationClass = element.classList[1];
                        element.classList.add(animationClass);
                    }
                });
            };
            
            window.addEventListener('scroll', animateOnScroll);
            animateOnScroll();
    
            // Bouton favori
            const favoriteBtns = document.querySelectorAll('.favorite-btn');
            favoriteBtns.forEach(btn => {
                btn.addEventListener('click', function() {
                    this.classList.toggle('active');
                    const icon = this.querySelector('i');
                    if(this.classList.contains('active')) {
                        icon.classList.remove('far');
                        icon.classList.add('fas');
                    } else {
                        icon.classList.remove('fas');
                        icon.classList.add('far');
                    }
                });
            });
    
            // Initialiser les tooltips
            const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });
    
            // Ajouter les événements aux boutons "Ajouter au panier"
            const addToCartButtons = document.querySelectorAll('.product-card .btn-vert');
            addToCartButtons.forEach((button, index) => {
                button.addEventListener('click', () => {
                    addToCart(products[index]);
                });
            });
    
            // Mettre à jour le badge du panier au chargement
            updateCartBadge();
        });
    </script>
</body>
</html>