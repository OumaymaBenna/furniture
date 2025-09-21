<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon Salon - @yield('title')</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body class="bg-gray-50">
    <!-- Header -->
    <header class="bg-white shadow">
        <div class="container mx-auto px-4 py-4 flex justify-between items-center">
            <a href="{{ route('home') }}" class="text-2xl font-bold text-indigo-600">
                <i class="fas fa-couch mr-2"></i>Mon Salon
            </a>
            
            <div class="flex items-center space-x-6">
                <nav class="hidden md:flex space-x-6">
                    <a href="{{ route('home') }}" class="hover:text-indigo-600">Accueil</a>
                    <a href="#" class="hover:text-indigo-600">Catégories</a>
                    <a href="#" class="hover:text-indigo-600">Contact</a>
                </nav>
                
                <div class="flex items-center space-x-4">
                    <a href="{{ route('cart.index') }}" class="relative">
                        <i class="fas fa-shopping-cart text-xl"></i>
                        @if(count(session('cart', [])) > 0)
                            <span class="absolute -top-2 -right-2 bg-red-500 text-white text-xs rounded-full h-5 w-5 flex items-center justify-center">
                                {{ array_sum(array_column(session('cart'), 'quantity')) }}
                            </span>
                        @endif
                    </a>
                </div>
            </div>
        </div>
    </header>

    <!-- Contenu principal -->
    <main class="container mx-auto px-4 py-8">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white py-8">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div>
                    <h3 class="text-xl font-bold mb-4">Mon Salon</h3>
                    <p>Votre spécialiste en mobilier de salon depuis 2010.</p>
                </div>
                <div>
                    <h3 class="text-xl font-bold mb-4">Liens rapides</h3>
                    <ul class="space-y-2">
                        <li><a href="#" class="hover:text-indigo-400">Conditions générales</a></li>
                        <li><a href="#" class="hover:text-indigo-400">Livraison</a></li>
                        <li><a href="#" class="hover:text-indigo-400">Mentions légales</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="text-xl font-bold mb-4">Contact</h3>
                    <address>
                        123 Rue du Salon<br>
                        75000 Paris<br>
                        <a href="tel:+33123456789" class="hover:text-indigo-400">01 23 45 67 89</a>
                    </address>
                </div>
            </div>
            <div class="border-t border-gray-700 mt-8 pt-8 text-center">
                &copy; {{ date('Y') }} Mon Salon - Tous droits réservés
            </div>
        </div>
    </footer>

    @yield('scripts')
</body>
</html>