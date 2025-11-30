<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vente Accessoires chic</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#4a4a4a',
                        secondary: '#8b7d6b',
                        accent: '#d4a574',
                        cream: '#faf8f5',
                    }
                }
            }
        }
    </script>
    <style>
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        .animate-fadeInUp {
            animation: fadeInUp 0.6s ease-out;
        }
        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        .animate-slideDown {
            animation: slideDown 0.3s ease-out;
        }
    </style>
</head>
<body class="bg-cream text-gray-800">
    <!-- Navbar -->
    <nav class="bg-gradient-to-br from-gray-500 to-gray-600 shadow-lg sticky top-0 z-50">
        <div class="container mx-auto px-4">
            <div class="flex items-center justify-between py-4">
                <!-- Brand -->
                <a href="{{ url('/') }}" class="text-white text-xl font-semibold tracking-wider hover:text-accent transition-all duration-300 hover:-translate-y-0.5">
                    <i class="fas fa-gem mr-2"></i> Vente Accessoires chic
                </a>
                
                <!-- Mobile menu button -->
                <button class="lg:hidden text-white" onclick="toggleMobileMenu()">
                    <i class="fas fa-bars text-2xl"></i>
                </button>
                
                <!-- Desktop Menu -->
                <div class="hidden lg:flex items-center space-x-1">
                    <a href="{{ url('/') }}" class="text-white px-3 py-2 hover:text-accent transition-all duration-300 relative group">
                        Home
                        <span class="absolute bottom-0 left-1/2 w-0 h-0.5 bg-accent transition-all duration-300 group-hover:w-3/4 transform -translate-x-1/2"></span>
                    </a>
                    <a href="{{ route('sacs') }}" class="text-white px-3 py-2 hover:text-accent transition-all duration-300 relative group">
                        Sacs
                        <span class="absolute bottom-0 left-1/2 w-0 h-0.5 bg-accent transition-all duration-300 group-hover:w-3/4 transform -translate-x-1/2"></span>
                    </a>
                    <a href="{{ route('sacs.couffins') }}" class="text-white px-3 py-2 hover:text-accent transition-all duration-300 relative group">
                        Sacs couffins
                        <span class="absolute bottom-0 left-1/2 w-0 h-0.5 bg-accent transition-all duration-300 group-hover:w-3/4 transform -translate-x-1/2"></span>
                    </a>
                    <a href="{{ route('bijoux') }}" class="text-white px-3 py-2 hover:text-accent transition-all duration-300 relative group">
                        Bijoux
                        <span class="absolute bottom-0 left-1/2 w-0 h-0.5 bg-accent transition-all duration-300 group-hover:w-3/4 transform -translate-x-1/2"></span>
                    </a>
                    <a href="{{ route('boite.a.bijoux') }}" class="text-white px-3 py-2 hover:text-accent transition-all duration-300 relative group">
                        Boîte à bijoux
                        <span class="absolute bottom-0 left-1/2 w-0 h-0.5 bg-accent transition-all duration-300 group-hover:w-3/4 transform -translate-x-1/2"></span>
                    </a>
                    <a href="{{ route('chaussures') }}" class="text-white px-3 py-2 hover:text-accent transition-all duration-300 relative group">
                        Chaussures
                        <span class="absolute bottom-0 left-1/2 w-0 h-0.5 bg-accent transition-all duration-300 group-hover:w-3/4 transform -translate-x-1/2"></span>
                    </a>
                    <a href="{{ route('montres') }}" class="text-white px-3 py-2 hover:text-accent transition-all duration-300 relative group">
                        Montres
                        <span class="absolute bottom-0 left-1/2 w-0 h-0.5 bg-accent transition-all duration-300 group-hover:w-3/4 transform -translate-x-1/2"></span>
                    </a>
                    <a href="{{ route('makeup.tools') }}" class="text-white px-3 py-2 hover:text-accent transition-all duration-300 relative group">
                        Makeup tools
                        <span class="absolute bottom-0 left-1/2 w-0 h-0.5 bg-accent transition-all duration-300 group-hover:w-3/4 transform -translate-x-1/2"></span>
                    </a>
                    <a href="{{ route('portefeuille') }}" class="text-white px-3 py-2 hover:text-accent transition-all duration-300 relative group">
                        Portefeuille
                        <span class="absolute bottom-0 left-1/2 w-0 h-0.5 bg-accent transition-all duration-300 group-hover:w-3/4 transform -translate-x-1/2"></span>
                    </a>
                    
                    @auth
                        @if(Auth::user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="text-white px-3 py-2 hover:text-accent transition-all duration-300">
                                <i class="fas fa-crown mr-1"></i> Admin
                            </a>
                        @endif
                    @endauth
                </div>
                
                <!-- Right Icons -->
                <div class="hidden lg:flex items-center space-x-4">
                    <!-- Search Button with Dropdown -->
                    <div class="relative">
                        <button onclick="toggleSearchBar()" class="text-white hover:text-accent transition-all duration-300">
                            <i class="fas fa-search text-lg"></i>
                        </button>
                        
                        <!-- Search Dropdown -->
                        <div id="searchBar" class="hidden absolute right-0 mt-4 w-96 bg-white rounded-lg shadow-2xl p-4 animate-slideDown">
                            <form method="GET" action="{{ url('/') }}" onsubmit="return performSearch(event)">
                                <div class="relative">
                                    <input type="text" 
                                           id="searchInput"
                                           name="search" 
                                           placeholder="Rechercher des produits..." 
                                           class="w-full px-4 py-3 pr-10 border-2 border-gray-300 rounded-lg focus:border-accent focus:outline-none"
                                           autocomplete="off">
                                    <button type="submit" class="absolute right-3 top-1/2 transform -translate-y-1/2 text-accent hover:text-secondary">
                                        <i class="fas fa-search"></i>
                                    </button>
                                </div>
                                
                                <!-- Quick Links -->
                                <div class="mt-3 pt-3 border-t border-gray-200">
                                    <p class="text-xs text-gray-500 mb-2">Recherches populaires:</p>
                                    <div class="flex flex-wrap gap-2">
                                        <a href="{{ route('sacs') }}" class="text-xs bg-gray-100 hover:bg-accent hover:text-white px-3 py-1 rounded-full transition-all">Sacs</a>
                                        <a href="{{ route('bijoux') }}" class="text-xs bg-gray-100 hover:bg-accent hover:text-white px-3 py-1 rounded-full transition-all">Bijoux</a>
                                        <a href="{{ route('montres') }}" class="text-xs bg-gray-100 hover:bg-accent hover:text-white px-3 py-1 rounded-full transition-all">Montres</a>
                                        <a href="{{ route('chaussures') }}" class="text-xs bg-gray-100 hover:bg-accent hover:text-white px-3 py-1 rounded-full transition-all">Chaussures</a>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                    
                    <a href="{{ route('cart.index') }}" class="text-white hover:text-accent transition-all duration-300">
                        <i class="fas fa-shopping-bag text-lg"></i>
                    </a>
                    @guest
                        <a href="{{ route('login') }}" class="text-white hover:text-accent transition-all duration-300">
                            <i class="fas fa-user text-lg"></i>
                        </a>
                    @else
                        <div class="relative group">
                            <button class="text-white hover:text-accent transition-all duration-300 flex items-center">
                                <i class="fas fa-user mr-2"></i>
                                <span class="hidden xl:inline">{{ Auth::user()->name }}</span>
                            </button>
                            <div class="absolute right-0 mt-2 w-48 bg-white shadow-lg opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300">
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="block w-full text-left px-4 py-2 text-gray-700 hover:bg-gray-100">
                                        Déconnexion
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endguest
                </div>
            </div>
            
            <!-- Mobile Menu -->
            <div id="mobileMenu" class="hidden lg:hidden pb-4">
                <div class="flex flex-col space-y-2">
                    <!-- Mobile Search -->
                    <form method="GET" action="{{ url('/') }}" onsubmit="return performSearch(event)" class="mb-2">
                        <div class="relative">
                            <input type="text" 
                                   name="search" 
                                   placeholder="Rechercher..." 
                                   class="w-full px-4 py-2 pr-10 rounded-lg border-2 border-gray-700 bg-gray-700 text-white placeholder-gray-400 focus:outline-none focus:border-accent">
                            <button type="submit" class="absolute right-3 top-1/2 transform -translate-y-1/2 text-accent">
                                <i class="fas fa-search"></i>
                            </button>
                        </div>
                    </form>
                    
                    <a href="{{ url('/') }}" class="text-white px-3 py-2 hover:bg-gray-700 rounded">Home</a>
                    <a href="{{ route('sacs') }}" class="text-white px-3 py-2 hover:bg-gray-700 rounded">Sacs</a>
                    <a href="{{ route('sacs.couffins') }}" class="text-white px-3 py-2 hover:bg-gray-700 rounded">Sacs couffins</a>
                    <a href="{{ route('bijoux') }}" class="text-white px-3 py-2 hover:bg-gray-700 rounded">Bijoux</a>
                    <a href="{{ route('boite.a.bijoux') }}" class="text-white px-3 py-2 hover:bg-gray-700 rounded">Boîte à bijoux</a>
                    <a href="{{ route('chaussures') }}" class="text-white px-3 py-2 hover:bg-gray-700 rounded">Chaussures</a>
                    <a href="{{ route('montres') }}" class="text-white px-3 py-2 hover:bg-gray-700 rounded">Montres</a>
                    <a href="{{ route('makeup.tools') }}" class="text-white px-3 py-2 hover:bg-gray-700 rounded">Makeup tools</a>
                    <a href="{{ route('portefeuille') }}" class="text-white px-3 py-2 hover:bg-gray-700 rounded">Portefeuille</a>
                    <a href="{{ route('cart.index') }}" class="text-white px-3 py-2 hover:bg-gray-700 rounded">
                        <i class="fas fa-shopping-bag mr-2"></i> Panier
                    </a>
                    @guest
                        <a href="{{ route('login') }}" class="text-white px-3 py-2 hover:bg-gray-700 rounded">Connexion</a>
                    @else
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="w-full text-left text-white px-3 py-2 hover:bg-gray-700 rounded">
                                Déconnexion
                            </button>
                        </form>
                    @endguest
                </div>
            </div>
        </div>
    </nav>

    <main>
        @if(session('success'))
            <div class="container mx-auto px-4 mt-4">
                <div class="bg-green-50 border-l-4 border-green-500 p-4 rounded relative">
                    <i class="fas fa-check-circle text-green-500 mr-2"></i>
                    <span class="text-green-700">{{ session('success') }}</span>
                    <button onclick="this.parentElement.remove()" class="absolute top-2 right-2 text-green-700 hover:text-green-900">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>
        @endif

        @if(session('error'))
            <div class="container mx-auto px-4 mt-4">
                <div class="bg-red-50 border-l-4 border-red-500 p-4 rounded relative">
                    <i class="fas fa-exclamation-triangle text-red-500 mr-2"></i>
                    <span class="text-red-700">{{ session('error') }}</span>
                    <button onclick="this.parentElement.remove()" class="absolute top-2 right-2 text-red-700 hover:text-red-900">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gradient-to-br from-gray-800 to-gray-900 text-white mt-20">
        <div class="container mx-auto px-4 py-12">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-8">
                <div>
                    <h5 class="text-lg font-semibold mb-3">Livraison rapide</h5>
                    <p class="text-gray-400 text-sm">Expédition sous 24-48h</p>
                </div>
                <div>
                    <h5 class="text-lg font-semibold mb-3">New styles</h5>
                    <p class="text-gray-400 text-sm">Collections mises à jour régulièrement</p>
                </div>
                <div>
                    <h5 class="text-lg font-semibold mb-3">Produits de qualité</h5>
                    <p class="text-gray-400 text-sm">Satisfaction garantie</p>
                </div>
                <div>
                    <h5 class="text-lg font-semibold mb-3">satisfait ou remboursé</h5>
                    <p class="text-gray-400 text-sm">Retour sous 14 jours</p>
                </div>
            </div>
            <div class="border-t border-gray-700 pt-6 text-center">
                <p class="text-gray-400 text-sm mb-3">
                    &copy; 2025 Vente Accessoires chic. Commerce électronique propulsé par Shopify
                </p>
                <div class="flex justify-center space-x-4">
                    <a href="#" class="text-gray-400 hover:text-white transition-colors duration-300">
                        <i class="fab fa-facebook text-xl"></i>
                    </a>
                    <a href="#" class="text-gray-400 hover:text-white transition-colors duration-300">
                        <i class="fab fa-instagram text-xl"></i>
                    </a>
                </div>
            </div>
        </div>
    </footer>

    <script>
        function toggleMobileMenu() {
            const menu = document.getElementById('mobileMenu');
            menu.classList.toggle('hidden');
        }

        function toggleSearchBar() {
            const searchBar = document.getElementById('searchBar');
            searchBar.classList.toggle('hidden');
            
            if (!searchBar.classList.contains('hidden')) {
                document.getElementById('searchInput').focus();
            }
        }

        // Fermer la barre de recherche en cliquant ailleurs
        document.addEventListener('click', function(event) {
            const searchBar = document.getElementById('searchBar');
            const searchButton = event.target.closest('button');
            
            if (!searchBar.contains(event.target) && !searchButton) {
                searchBar.classList.add('hidden');
            }
        });

        // Fermer avec Escape
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                document.getElementById('searchBar').classList.add('hidden');
            }
        });

        // Fonction de recherche
        function performSearch(event) {
            event.preventDefault();
            const searchInput = event.target.querySelector('input[name="search"]');
            const searchTerm = searchInput.value.trim().toLowerCase();
            
            if (searchTerm === '') {
                alert('Veuillez entrer un terme de recherche');
                return false;
            }

            // Redirection basée sur le terme de recherche
            const routes = {
                'sac': '{{ route("sacs") }}',
                'sacs': '{{ route("sacs") }}',
                'couffin': '{{ route("sacs.couffins") }}',
                'couffins': '{{ route("sacs.couffins") }}',
                'bijou': '{{ route("bijoux") }}',
                'bijoux': '{{ route("bijoux") }}',
                'boite': '{{ route("boite.a.bijoux") }}',
                'boîte': '{{ route("boite.a.bijoux") }}',
                'chaussure': '{{ route("chaussures") }}',
                'chaussures': '{{ route("chaussures") }}',
                'montre': '{{ route("montres") }}',
                'montres': '{{ route("montres") }}',
                'makeup': '{{ route("makeup.tools") }}',
                'maquillage': '{{ route("makeup.tools") }}',
                'portefeuille': '{{ route("portefeuille") }}',
                'wallet': '{{ route("portefeuille") }}'
            };

            // Chercher une correspondance
            for (let key in routes) {
                if (searchTerm.includes(key)) {
                    window.location.href = routes[key];
                    return false;
                }
            }

            // Si aucune correspondance, aller à la page d'accueil avec le terme de recherche
            alert('Aucun résultat trouvé pour "' + searchTerm + '". Redirection vers l\'accueil...');
            window.location.href = '{{ url("/") }}';
            return false;
        }
    </script>
</body>
</html>