<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mobilia - Cuisine</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        :root {
            --primary-color: #2e7d32;
            --primary-light: #60ad5e;
            --primary-dark: #005005;
            --white: #ffffff;
            --light-gray: #f5f5f5;
            --dark-gray: #333;
            --shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }
        
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');
        
        body {
            background-color: var(--white);
            color: var(--dark-gray);
            line-height: 1.6;
        }
        
        /* Animations */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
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
        
        /* Navbar */
        .navbar {
            background-color: var(--white);
            padding: 1.5rem 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: var(--shadow);
            position: sticky;
            top: 0;
            z-index: 1000;
            animation: fadeIn 0.5s ease-out;
        }
        
        .logo {
            font-size: 2rem;
            font-weight: 700;
            color: var(--primary-color);
            text-decoration: none;
            display: flex;
            align-items: center;
        }
        
        .logo span {
            color: var(--primary-dark);
            transition: all 0.3s;
        }
        
        .logo:hover span {
            transform: rotate(-5deg);
        }
        
        .nav-links {
            display: flex;
            gap: 2rem;
        }
        
        .nav-links a {
            text-decoration: none;
            color: var(--dark-gray);
            font-weight: 500;
            position: relative;
            padding: 0.5rem 0;
            transition: all 0.3s;
        }
        
        .nav-links a::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 0;
            height: 2px;
            background-color: var(--primary-color);
            transition: width 0.3s;
        }
        
        .nav-links a:hover::after,
        .nav-links a.active::after {
            width: 100%;
        }
        
        .nav-links a.active {
            color: var(--primary-color);
            font-weight: 600;
        }
        
        .cart-icon {
            position: relative;
            font-size: 1.5rem;
            color: var(--primary-color);
            cursor: pointer;
            transition: transform 0.3s;
        }
        
        .cart-icon:hover {
            transform: scale(1.1);
            animation: pulse 1s infinite;
        }
        
        .cart-count {
            position: absolute;
            top: -8px;
            right: -8px;
            background-color: var(--primary-dark);
            color: white;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 0.7rem;
            font-weight: bold;
        }
        
        /* Hero Section */
        .hero {
            height: 60vh;
            background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), url('https://images.unsplash.com/photo-1583845112203-454c7c581da7') center/cover no-repeat;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: var(--white);
            animation: fadeIn 0.7s ease-out;
        }
        
        .hero-content {
            max-width: 800px;
            padding: 2rem;
        }
        
        .hero-content h1 {
            font-size: 3.5rem;
            margin-bottom: 1.5rem;
            text-shadow: 2px 2px 5px rgba(0, 0, 0, 0.5);
            animation: float 4s ease-in-out infinite;
        }
        
        .hero-content p {
            font-size: 1.3rem;
            margin-bottom: 2rem;
            opacity: 0.9;
        }
        
        /* Produits */
        .products {
            padding: 4rem 5%;
            animation: fadeIn 0.9s ease-out;
        }
        
        .section-title {
            text-align: center;
            margin-bottom: 3rem;
            color: var(--primary-dark);
            font-size: 2.5rem;
            position: relative;
            padding-bottom: 1rem;
        }
        
        .section-title::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 100px;
            height: 4px;
            background-color: var(--primary-color);
            border-radius: 2px;
        }
        
        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 2.5rem;
        }
        
        .product-card {
            background: var(--white);
            border-radius: 12px;
            overflow: hidden;
            box-shadow: var(--shadow);
            transition: all 0.4s ease;
            position: relative;
        }
        
        .product-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
        }
        
        .product-image-container {
            height: 250px;
            overflow: hidden;
            position: relative;
        }
        
        .product-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }
        
        .product-card:hover .product-image {
            transform: scale(1.1);
        }
        
        .product-badge {
            position: absolute;
            top: 15px;
            right: 15px;
            background-color: var(--primary-color);
            color: white;
            padding: 0.3rem 0.8rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            z-index: 1;
        }
        
        .product-info {
            padding: 1.5rem;
        }
        
        .product-title {
            font-size: 1.3rem;
            margin-bottom: 0.5rem;
            color: var(--dark-gray);
            font-weight: 600;
        }
        
        .product-description {
            color: #666;
            font-size: 0.9rem;
            margin-bottom: 1rem;
            line-height: 1.5;
        }
        
        .product-price {
            color: var(--primary-color);
            font-weight: 700;
            font-size: 1.4rem;
            margin: 1rem 0;
        }
        
        .rating {
            display: flex;
            align-items: center;
            gap: 0.3rem;
            margin: 0.5rem 0;
        }
        
        .stars {
            color: #ffc107;
        }
        
        .rating-count {
            color: #666;
            font-size: 0.9rem;
            margin-left: 0.5rem;
        }
        
        .product-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 1.5rem;
        }
        
        .add-to-cart {
            background: var(--primary-color);
            color: white;
            border: none;
            padding: 0.8rem 1.5rem;
            border-radius: 6px;
            cursor: pointer;
            transition: all 0.3s;
            font-weight: 600;
            flex-grow: 1;
            margin-right: 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }
        
        .add-to-cart:hover {
            background: var(--primary-dark);
            transform: translateY(-2px);
        }
        
        .favorite {
            color: #ccc;
            font-size: 1.5rem;
            cursor: pointer;
            transition: all 0.3s;
            padding: 0.5rem;
        }
        
        .favorite.active {
            color: #ff4081;
            animation: pulse 0.5s;
        }
        
        /* Footer */
        footer {
            background: linear-gradient(to right, var(--primary-dark), var(--primary-color));
            color: white;
            padding: 4rem 5% 2rem;
            margin-top: 4rem;
            animation: fadeIn 1.1s ease-out;
        }
        
        .footer-content {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 3rem;
        }
        
        .footer-column h3 {
            font-size: 1.5rem;
            margin-bottom: 1.5rem;
            position: relative;
            padding-bottom: 0.8rem;
        }
        
        .footer-column h3::after {
            content: '';
            position: absolute;
            left: 0;
            bottom: 0;
            width: 50px;
            height: 3px;
            background-color: var(--white);
        }
        
        .footer-column p {
            margin-bottom: 1rem;
            opacity: 0.8;
        }
        
        .footer-links {
            display: flex;
            flex-direction: column;
            gap: 0.8rem;
        }
        
        .footer-links a {
            color: white;
            text-decoration: none;
            opacity: 0.8;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .footer-links a:hover {
            opacity: 1;
            transform: translateX(5px);
        }
        
        .social-links {
            display: flex;
            gap: 1.5rem;
            margin-top: 1.5rem;
        }
        
        .social-links a {
            color: white;
            font-size: 1.5rem;
            transition: all 0.3s;
        }
        
        .social-links a:hover {
            transform: translateY(-5px) scale(1.1);
        }
        
        .copyright {
            text-align: center;
            margin-top: 3rem;
            padding-top: 2rem;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            opacity: 0.7;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .navbar {
                flex-direction: column;
                padding: 1rem;
                gap: 1rem;
            }
            
            .nav-links {
                flex-wrap: wrap;
                justify-content: center;
            }
            
            .hero-content h1 {
                font-size: 2.5rem;
            }
            
            .product-grid {
                grid-template-columns: 1fr;
            }
        }
        .stars i {
    cursor: pointer;
    transition: all 0.2s;
    color: #ccc; /* Couleur par défaut des étoiles non sélectionnées */
}

.stars i:hover {
    transform: scale(1.2);
}

.stars .fas {
    color: #ffc107; /* Couleur des étoiles sélectionnées */
}
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar">
        <a href="#" class="logo">Mob<span>ilia</span></a>
        
        <div class="nav-links">
            <a href="{{ route('home') }}">Accueil</a>
            <a href="{{ route('salon') }}">Salon</a>
            <a href="{{ route('chambre') }}" class="active">Chambre</a>
            <a href="{{ route('cuisine') }}">Cuisine</a>
            <a href="{{ route('decoration') }}">Décoration</a>
        </div>
        
        <a href="{{ route('cart.index') }}" class="cart-icon">
            <i class="fas fa-shopping-cart"></i>
            <span class="cart-count">0</span>
        </a>
    </nav>
    
    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-content">
            <h1>Meubles de Cuisine</h1>
            <p>Découvrez notre collection exclusive de meubles tunisiens haut de gamme</p>
        </div>
    </section>
    
    <!-- Produits -->
    <section class="products">
        <h2 class="section-title">Nos Meubles de Cuisine</h2>
        
        <div class="product-grid">
            <!-- Produit 1 -->
            <div class="product-card">
                <div class="product-image-container">
                    <span class="product-badge">Nouveau</span>
                    <img src="https://th.bing.com/th/id/R.d9a947bd534999f650297a132530cc85?rik=PCyIosjIoHLWtg&pid=ImgRaw&r=0" alt="Lit double" class="product-image">
                </div>
                <div class="product-info">
                    <h3 class="product-title">cuisine</h3>
                    <p class="product-description">PLUSIEURS MATÉRIAUX D'ARMOIRES</p>
                    <div class="rating">
                        <div class="stars">
                            <i class="far fa-star" data-rating="1"></i>
                            <i class="far fa-star" data-rating="2"></i>
                            <i class="far fa-star" data-rating="3"></i>
                            <i class="far fa-star" data-rating="4"></i>
                            <i class="far fa-star" data-rating="5"></i>
                        </div>
                        <span class="rating-count">(0 avis)</span>
                    </div>
                    <p class="product-price">4200 TND</p>
                    <div class="product-actions">
                        <button class="add-to-cart">
                            <i class="fas fa-cart-plus"></i> Ajouter
                        </button>
                        <i class="far fa-heart favorite"></i>
                    </div>
                </div>
            </div>
            
            <!-- Produit 2 -->
            <div class="product-card">
                <div class="product-image-container">
                    <img src="https://th.bing.com/th/id/R.4482da6068ddacf89b7e938ed93555d5?rik=V1p%2fOAEmMeifyQ&pid=ImgRaw&r=0" alt="Armoire" class="product-image">
                </div>
                <div class="product-info">
                    <h3 class="product-title">cuisines Beauregard</h3>
                    <p class="product-description">Armoire 3 portes </p>
                    <div class="rating">
                        <div class="stars">
                            <i class="far fa-star" data-rating="1"></i>
                            <i class="far fa-star" data-rating="2"></i>
                            <i class="far fa-star" data-rating="3"></i>
                            <i class="far fa-star" data-rating="4"></i>
                            <i class="far fa-star" data-rating="5"></i>
                        </div>
                        <span class="rating-count">(0 avis)</span>
                    </div>
                    <p class="product-price">3620 TND</p>
                    <div class="product-actions">
                        <button class="add-to-cart">
                            <i class="fas fa-cart-plus"></i> Ajouter
                        </button>
                        <i class="far fa-heart favorite"></i>
                    </div>
                </div>
            </div>
            
            <!-- Produit 3 -->
            <div class="product-card">
                <div class="product-image-container">
                    <span class="product-badge">Promo</span>
                    <img src="https://th.bing.com/th/id/OIP.UXUcYFFSTD7cYDNe2JTkZwHaHa?rs=1&pid=ImgDetMain" alt="Commode" class="product-image">
                </div>
                <div class="product-info">
                    <h3 class="product-title">armoires de cuisine deux couleurs</h3>
                    <p class="product-description">Commode en bois massif avec tiroirs coulissants silencieux et poignées en métal.</p>
                    <div class="rating">
                        <div class="stars">
                            <i class="far fa-star" data-rating="1"></i>
                            <i class="far fa-star" data-rating="2"></i>
                            <i class="far fa-star" data-rating="3"></i>
                            <i class="far fa-star" data-rating="4"></i>
                            <i class="far fa-star" data-rating="5"></i>
                        </div>
                        <span class="rating-count">(0 avis)</span>
                    </div>
                    <p class="product-price">4500 TND</p>
                    <div class="product-actions">
                        <button class="add-to-cart">
                            <i class="fas fa-cart-plus"></i> Ajouter
                        </button>
                        <i class="far fa-heart favorite"></i>
                    </div>
                </div>
            </div>
            
            <!-- Produit 4 -->
            <div class="product-card">
                <div class="product-image-container">
                    <img src="https://images.unsplash.com/photo-1600585152220-90363fe7e115" alt="Table de chevet" class="product-image">
                </div>
                <div class="product-info">
                    <h3 class="product-title">Table de Chevet Scandinave</h3>
                    <p class="product-description">Table de chevet design avec tiroir de rangement et finition bois naturel.</p>
                    <div class="rating">
                        <div class="stars">
                            <i class="far fa-star" data-rating="1"></i>
                            <i class="far fa-star" data-rating="2"></i>
                            <i class="far fa-star" data-rating="3"></i>
                            <i class="far fa-star" data-rating="4"></i>
                            <i class="far fa-star" data-rating="5"></i>
                        </div>
                        <span class="rating-count">(0 avis)</span>
                    </div>
                    <p class="product-price">2950 TND</p>
                    <div class="product-actions">
                        <button class="add-to-cart">
                            <i class="fas fa-cart-plus"></i> Ajouter
                        </button>
                        <i class="fas fa-heart favorite active"></i>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Footer -->
    <footer>
        <div class="footer-content">
            <div class="footer-column">
                <h3>Mobilia</h3>
                <p>Votre spécialiste en mobilier tunisien haut de gamme depuis 2010.</p>
                <div class="social-links">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-pinterest-p"></i></a>
                </div>
            </div>
            
            <div class="footer-column">
                <h3>Liens utiles</h3>
                <div class="footer-links">
                    <a href="#"><i class="fas fa-chevron-right"></i> Accueil</a>
                    <a href="#"><i class="fas fa-chevron-right"></i> Nos produits</a>
                    <a href="#"><i class="fas fa-chevron-right"></i> À propos</a>
                    <a href="#"><i class="fas fa-chevron-right"></i> Contact</a>
                </div>
            </div>
            
            <div class="footer-column">
                <h3>Contact</h3>
                <div class="footer-links">
                    <a href="#"><i class="fas fa-map-marker-alt"></i> 123 Av. Habib Bourguiba, Tunis</a>
                    <a href="#"><i class="fas fa-phone"></i> +216 71 123 456</a>
                    <a href="#"><i class="fas fa-envelope"></i> contact@mobilia.tn</a>
                    <a href="#"><i class="fas fa-clock"></i> Lun-Sam: 9h-19h</a>
                </div>
            </div>
        </div>
        
        <div class="copyright">
            <p>&copy; 2023 Mobilia. Tous droits réservés.</p>
        </div>
    </footer>

    <script>
        // Gestion des favoris avec animation
        document.querySelectorAll('.favorite').forEach(icon => {
            icon.addEventListener('click', function() {
                this.classList.toggle('far');
                this.classList.toggle('fas');
                this.classList.toggle('active');
                
                if (this.classList.contains('active')) {
                    this.style.color = '#ff4081';
                    this.style.transform = 'scale(1.2)';
                    setTimeout(() => {
                        this.style.transform = 'scale(1)';
                    }, 300);
                } else {
                    this.style.color = '#ccc';
                }
            });
        });
        
        // Gestion du panier avec notification
        document.querySelectorAll('.add-to-cart').forEach(button => {
            button.addEventListener('click', function() {
                const productCard = this.closest('.product-card');
                const productName = productCard.querySelector('.product-title').textContent;
                
                // Animation du bouton
                this.innerHTML = '<i class="fas fa-check"></i> Ajouté';
                this.style.backgroundColor = '#4CAF50';
                
                setTimeout(() => {
                    this.innerHTML = '<i class="fas fa-cart-plus"></i> Ajouter';
                    this.style.backgroundColor = 'var(--primary-color)';
                }, 2000);
                
                // Mise à jour du compteur
                const cartCount = document.querySelector('.cart-count');
                let count = parseInt(cartCount.textContent) + 1;
                cartCount.textContent = count;
                
                // Animation du compteur
                cartCount.style.transform = 'scale(1.5)';
                setTimeout(() => {
                    cartCount.style.transform = 'scale(1)';
                }, 300);
                
                // Notification toast
                const toast = document.createElement('div');
                toast.style.position = 'fixed';
                toast.style.bottom = '20px';
                toast.style.right = '20px';
                toast.style.backgroundColor = 'var(--primary-color)';
                toast.style.color = 'white';
                toast.style.padding = '15px 25px';
                toast.style.borderRadius = '5px';
                toast.style.boxShadow = '0 4px 12px rgba(0,0,0,0.15)';
                toast.style.zIndex = '1000';
                toast.style.transform = 'translateY(100px)';
                toast.style.opacity = '0';
                toast.style.transition = 'all 0.4s';
                toast.innerHTML = `<i class="fas fa-check-circle"></i> ${productName} ajouté au panier`;
                
                document.body.appendChild(toast);
                
                setTimeout(() => {
                    toast.style.transform = 'translateY(0)';
                    toast.style.opacity = '1';
                }, 100);
                
                setTimeout(() => {
                    toast.style.transform = 'translateY(100px)';
                    toast.style.opacity = '0';
                    setTimeout(() => {
                        document.body.removeChild(toast);
                    }, 400);
                }, 3000);
            });
        });
        
        // Animation au chargement
        document.addEventListener('DOMContentLoaded', () => {
            const productCards = document.querySelectorAll('.product-card');
            productCards.forEach((card, index) => {
                card.style.animationDelay = `${index * 0.1}s`;
                card.classList.add('animate__fadeInUp');
            });
        });
        // Système d'évaluation par étoiles
document.querySelectorAll('.stars i').forEach(star => {
    star.addEventListener('click', function() {
        const rating = parseInt(this.getAttribute('data-rating'));
        const starsContainer = this.parentElement;
        const productCard = this.closest('.product-card');
        const ratingCountElement = productCard.querySelector('.rating-count');
        
        // Mettre à jour toutes les étoiles
        starsContainer.querySelectorAll('i').forEach((s, index) => {
            if (index < rating) {
                s.classList.remove('far');
                s.classList.add('fas');
                s.style.color = '#ffc107'; // Couleur étoile pleine
            } else {
                s.classList.remove('fas');
                s.classList.add('far');
                s.style.color = '#ffc107'; // Garder la couleur même pour les étoiles non sélectionnées
            }
        });
        
        // Animation
        this.style.transform = 'scale(1.3)';
        setTimeout(() => {
            this.style.transform = 'scale(1)';
        }, 300);
        
        // Mettre à jour le compteur d'avis (simulation)
        const currentCount = parseInt(ratingCountElement.textContent.match(/\d+/)[0]);
        ratingCountElement.textContent = `(${currentCount + 1} avis)`;
        
        // Afficher une notification
        const productName = productCard.querySelector('.product-title').textContent;
        const toast = document.createElement('div');
        toast.style.position = 'fixed';
        toast.style.bottom = '20px';
        toast.style.left = '50%';
        toast.style.transform = 'translateX(-50%)';
        toast.style.backgroundColor = 'var(--primary-color)';
        toast.style.color = 'white';
        toast.style.padding = '10px 20px';
        toast.style.borderRadius = '5px';
        toast.style.boxShadow = '0 4px 12px rgba(0,0,0,0.15)';
        toast.style.zIndex = '1000';
        toast.style.opacity = '0';
        toast.style.transition = 'all 0.4s';
        toast.textContent = `Merci pour votre évaluation de ${rating} étoiles pour ${productName}`;
        
        document.body.appendChild(toast);
        
        setTimeout(() => {
            toast.style.opacity = '1';
            toast.style.bottom = '30px';
        }, 100);
        
        setTimeout(() => {
            toast.style.opacity = '0';
            toast.style.bottom = '20px';
            setTimeout(() => {
                document.body.removeChild(toast);
            }, 400);
        }, 3000);
    });
    
    // Survol des étoiles
    star.addEventListener('mouseover', function() {
        const rating = parseInt(this.getAttribute('data-rating'));
        const starsContainer = this.parentElement;
        
        starsContainer.querySelectorAll('i').forEach((s, index) => {
            if (index < rating) {
                s.style.color = '#ffc107';
            }
        });
    });
    
    star.addEventListener('mouseout', function() {
        const starsContainer = this.parentElement;
        let hasRating = false;
        let currentRating = 0;
        
        // Vérifier s'il y a déjà une évaluation
        starsContainer.querySelectorAll('i').forEach(s => {
            if (s.classList.contains('fas')) {
                hasRating = true;
                currentRating = Math.max(currentRating, parseInt(s.getAttribute('data-rating')));
            }
        });
        
        if (!hasRating) {
            starsContainer.querySelectorAll('i').forEach(s => {
                s.style.color = '#ccc';
            });
        } else {
            starsContainer.querySelectorAll('i').forEach(s => {
                const starRating = parseInt(s.getAttribute('data-rating'));
                if (starRating <= currentRating) {
                    s.style.color = '#ffc107';
                } else {
                    s.style.color = '#ccc';
                }
            });
        }
    });
});
    </script>
</body>
</html>