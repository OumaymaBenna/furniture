<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mobilia - Chambre</title>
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
            background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), url('https://images.unsplash.com/photo-1566669437688-e85e582d578c') center/cover no-repeat;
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
.cart-toast {
            position: fixed;
            bottom: 20px;
            right: 20px;
            background-color: var(--primary-color);
            color: white;
            padding: 15px 25px;
            border-radius: 5px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            z-index: 1000;
            transform: translateY(100px);
            opacity: 0;
            transition: all 0.4s;
        }
        
        .cart-toast.show {
            transform: translateY(0);
            opacity: 1;
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar">
        <a href="#" class="logo">Mob<span>ilia</span></a>
        <div class="nav-links">
            <a href="{{ route('home') }}">Accueil</a>
            <a href="#">Salon</a>
            <a href="{{ route('chambre') }}" class="active">Chambre</a>
            <a href="#">Cuisine</a>
            <a href="#">Décoration</a>
        </div>
        <a href="{{ route('cart.index') }}" class="cart-icon">
            <i class="fas fa-shopping-cart"></i>
            <span class="cart-count">0</span>
        </a>
    </nav>
    
    <!-- Hero -->
    <section class="hero">
        <div class="hero-content">
            <h1>Chambre à Coucher</h1>
            <p>Découvrez notre collection exclusive de meubles tunisiens haut de gamme</p>
        </div>
    </section>
    
    <!-- Produits -->
    <section class="products">
        <h2 class="section-title">Nos Meubles de Chambre</h2>
        <div class="product-grid">
    
            @foreach ($products as $product)
    <div class="product-card" data-id="{{ $product->id }}">
        <div class="product-image-container">
            <span class="product-badge">Nouveau</span>
            <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="product-image">
        </div>
        <div class="product-info">
            <h3 class="product-title">{{ $product->name }}</h3>
            <p class="product-description">{{ $product->description }}</p>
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
            <p class="product-price">{{ $product->price }} TND</p>
            <form action="{{ route('cart.add', $product->id) }}" method="POST">
                @csrf
                <input type="hidden" name="name" value="{{ $product->name }}">
                <input type="hidden" name="price" value="{{ $product->price }}">
                <button type="submit">Ajouter au panier</button>
            </form>
        </div>
    </div>
@endforeach

    
            <!-- Produit 2 -->
            <div class="product-card" data-id="2">
                <div class="product-image-container">
                    <img src="https://th.bing.com/th/id/OIP.QcTWW-79k0uAFgXvFCvHigHaFj?w=1400&h=1050&rs=1&pid=ImgDetMain" alt="Armoire" class="product-image">
                </div>
                <div class="product-info">
                    <h3 class="product-title">Armoire Élégante</h3>
                    <p class="product-description">Armoire 3 portes en chêne massif avec miroir intégré.</p>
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
                        <button class="add-to-cart"><i class="fas fa-cart-plus"></i> Ajouter</button>
                    </div>
                </div>
            </div>
    
            <!-- Produit 3 -->
            <div class="product-card" data-id="3">
                <div class="product-image-container">
                    <span class="product-badge">Promo</span>
                    <img src="https://th.bing.com/th/id/OIP.6sP2DLjrynfbFxeCA4qtWQHaGV?w=3000&h=2564&rs=1&pid=ImgDetMain" alt="Commode" class="product-image">
                </div>
                <div class="product-info">
                    <h3 class="product-title">Commode Scandinave</h3>
                    <p class="product-description">Commode en bois massif avec tiroirs silencieux et poignées en métal.</p>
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
                        <button class="add-to-cart"><i class="fas fa-cart-plus"></i> Ajouter</button>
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
    
    <!-- JS -->
    <script>
        function addToCart(button) {
            const productCard = button.closest('.product-card');
            const product = {
                id: productCard.dataset.id,
                name: productCard.querySelector('.product-title').textContent,
                price: parseFloat(productCard.querySelector('.product-price').textContent.replace(' TND', '')),
                image: productCard.querySelector('.product-image').src,
                quantity: 1
            };
            let cart = JSON.parse(localStorage.getItem('cart')) || [];
            const index = cart.findIndex(item => item.id === product.id);
            if (index >= 0) cart[index].quantity += 1;
            else cart.push(product);
            localStorage.setItem('cart', JSON.stringify(cart));
            updateCartCount();
            showToast(`${product.name} ajouté au panier`);
            button.innerHTML = '<i class="fas fa-check"></i> Ajouté';
            button.style.backgroundColor = '#4CAF50';
            setTimeout(() => {
                button.innerHTML = '<i class="fas fa-cart-plus"></i> Ajouter';
                button.style.backgroundColor = 'var(--primary-color)';
            }, 2000);
        }
    
        function showToast(message) {
            const toast = document.createElement('div');
            toast.className = 'cart-toast';
            toast.innerHTML = `<i class="fas fa-check-circle"></i> ${message}`;
            document.body.appendChild(toast);
            setTimeout(() => toast.classList.add('show'), 100);
            setTimeout(() => {
                toast.classList.remove('show');
                setTimeout(() => toast.remove(), 500);
            }, 3000);
        }
    
        function updateCartCount() {
            const cart = JSON.parse(localStorage.getItem('cart')) || [];
            const count = cart.reduce((total, item) => total + item.quantity, 0);
            document.querySelectorAll('.cart-count').forEach(el => el.textContent = count);
        }
    
        document.addEventListener('DOMContentLoaded', function () {
            updateCartCount();
            document.querySelectorAll('.add-to-cart').forEach(btn => {
                btn.addEventListener('click', () => addToCart(btn));
            });
            document.querySelectorAll('.stars i').forEach(star => {
                star.addEventListener('click', function () {
                    const rating = parseInt(this.getAttribute('data-rating'));
                    const stars = this.parentElement.querySelectorAll('i');
                    stars.forEach((s, i) => {
                        s.classList.toggle('fas', i < rating);
                        s.classList.toggle('far', i >= rating);
                        s.style.color = '#ffc107';
                    });
                    this.style.transform = 'scale(1.3)';
                    setTimeout(() => this.style.transform = 'scale(1)', 300);
                });
            });
        });
    </script>
    
    </body>
</html>