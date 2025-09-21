<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon Panier - Ma Boutique</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        /* Style général */
        body {
            background-color: #f8f9fa;
            font-family: 'Poppins', sans-serif;
        }
        
        .container {
            max-width: 1200px;
            margin-top: 30px;
        }
        
        h2 {
            color: #333;
            margin-bottom: 30px;
            font-weight: 600;
        }
        
        /* Style du panier */
        #cart-items {
            background-color: white;
            border-radius: 10px;
            padding: 30px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        }
        
        #product-list .row {
            border-bottom: 1px solid #ddd;
            padding-bottom: 15px;
            margin-bottom: 15px;
            align-items: center;
        }
        
        #product-list img {
            max-width: 100px;
            border-radius: 5px;
        }
        
        #product-list h5 {
            font-weight: 600;
            margin-bottom: 5px;
        }
        
        #product-list p {
            color: #6c757d;
            margin-bottom: 0;
        }
        
        #total-price {
            font-weight: bold;
            color: #212529;
        }
        
        #empty-cart {
            text-align: center;
            font-size: 18px;
            padding: 30px;
        }
        
        /* Boutons */
        .btn-secondary {
            width: 30px;
            height: 30px;
            padding: 0;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .btn-danger {
            width: 80px;
            background-color: #dc3545;
            border: none;
        }
        
        .btn-primary {
            background-color: #ffe600;
            border: none;
            color: #000;
            font-weight: 600;
            padding: 10px 25px;
        }
        
        .btn-primary:hover {
            background-color: #e6d200;
        }
        
        /* Badge quantité */
        .quantity-badge {
            min-width: 30px;
            text-align: center;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            #product-list .row > div {
                margin-bottom: 15px;
            }
            
            #product-list img {
                max-width: 80px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Mon Panier</h2>

        <div id="cart-items">
            <!-- Panier vide si le localStorage est vide -->
            <div id="empty-cart" class="alert alert-info" style="display: none;">
                Votre panier est vide.
            </div>

            <!-- Liste des produits -->
            <div id="product-list"></div>

            <div class="d-flex justify-content-between mt-4">
                <h3>Total: <span id="total-price">0.00</span> DT</h3>
                <button class="btn btn-primary" id="validate-order">Valider la commande</button>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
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
            const badge = document.querySelector('.cart-badge');
            
            if (badge) {
                badge.textContent = totalItems > 0 ? totalItems : '';
            }
        }

        // Fonction pour afficher les produits dans le panier
        function displayCartItems() {
            const cartItems = getCartItems();
            const cartContainer = document.getElementById('product-list');
            const emptyCartMessage = document.getElementById('empty-cart');
            cartContainer.innerHTML = '';

            if (cartItems.length === 0) {
                emptyCartMessage.style.display = 'block';
            } else {
                emptyCartMessage.style.display = 'none';
                cartItems.forEach((item, index) => {
                    cartContainer.innerHTML += `
                        <div class="row align-items-center mb-3">
                            <div class="col-md-2">
                                <img src="${item.image}" alt="${item.name}" class="img-fluid">
                            </div>
                            <div class="col-md-6">
                                <h5>${item.name}</h5>
                                <p>${item.price} DT</p>
                            </div>
                            <div class="col-md-4 d-flex align-items-center">
                                <button class="btn btn-danger btn-sm me-2" onclick="removeFromCart(${index})">
                                    <i class="fas fa-trash"></i>
                                </button>
                                <button class="btn btn-secondary btn-sm" onclick="updateQuantity(${index}, -1)">
                                    <i class="fas fa-minus"></i>
                                </button>
                                <span class="mx-2 quantity-badge">${item.quantity}</span>
                                <button class="btn btn-secondary btn-sm" onclick="updateQuantity(${index}, 1)">
                                    <i class="fas fa-plus"></i>
                                </button>
                                <span class="ms-3 fw-bold">${(item.price * item.quantity).toFixed(2)} DT</span>
                            </div>
                        </div>
                    `;
                });
            }
            updateTotalPrice();
        }

        // Fonction pour supprimer un produit du panier
        function removeFromCart(index) {
            const cartItems = getCartItems();
            cartItems.splice(index, 1);
            saveCartItems(cartItems);
            displayCartItems();
        }

        // Fonction pour mettre à jour la quantité d'un produit
        function updateQuantity(index, change) {
            const cartItems = getCartItems();
            const item = cartItems[index];
            item.quantity += change;

            if (item.quantity < 1) item.quantity = 1;

            cartItems[index] = item;
            saveCartItems(cartItems);
            displayCartItems();
        }

        // Fonction pour mettre à jour la somme totale
        function updateTotalPrice() {
            const cartItems = getCartItems();
            const totalPrice = cartItems.reduce((total, item) => total + (item.price * item.quantity), 0);
            document.getElementById('total-price').innerText = totalPrice.toFixed(2);
        }

        // Fonction pour valider la commande
        function validateOrder() {
            const cartItems = getCartItems();
            if (cartItems.length === 0) {
                alert('Votre panier est vide !');
                return;
            }

            // Ici vous pouvez ajouter une requête AJAX vers votre backend Laravel
            fetch('/commande', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({ items: cartItems })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Commande validée avec succès !');
                    localStorage.removeItem('cart');
                    displayCartItems();
                    window.location.href = '/merci';
                } else {
                    alert('Erreur lors de la validation de la commande');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Erreur lors de la validation de la commande');
            });
        }

        // Lors du chargement de la page, afficher les articles dans le panier
        window.onload = function() {
            displayCartItems();

            // Event listener pour le bouton de validation de la commande
            document.getElementById('validate-order').addEventListener('click', validateOrder);
        };
    </script>
</body>
</html>