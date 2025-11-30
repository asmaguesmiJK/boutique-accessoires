<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');
        
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8fafc;
        }
        
        .pinterest-card {
            transition: transform 0.3s ease;
        }
        
        .pinterest-card:hover {
            transform: translateY(-8px);
        }
        
        .stats-card {
            border-radius: 16px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            transition: all 0.3s ease;
        }
        
        .stats-card:hover {
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
        }
        
        .sidebar {
            transition: all 0.3s ease;
        }
        
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }
            
            .sidebar.active {
                transform: translateX(0);
            }
        }
    </style>
</head>
<body class="bg-gray-50">
    <div class="flex min-h-screen">
        <!-- Sidebar -->
        <div class="sidebar w-64 bg-white shadow-md fixed h-full z-10">
            <div class="p-6">
                <h1 class="text-2xl font-bold text-gray-800 flex items-center">
                    <i class="fas fa-th-large mr-2 text-purple-600"></i> Admin Panel
                </h1>
            </div>
            
            <nav class="mt-6">
                <a href="#" class="flex items-center px-6 py-3 text-gray-700 bg-purple-50 border-r-4 border-purple-600">
                    <i class="fas fa-tachometer-alt mr-3 text-purple-600"></i>
                    <span class="font-medium">Dashboard</span>
                </a>
                
                <a href="#" class="flex items-center px-6 py-3 text-gray-600 hover:bg-gray-50">
                    <i class="fas fa-shopping-bag mr-3"></i>
                    <span class="font-medium">Produits</span>
                </a>
                
                <a href="#" class="flex items-center px-6 py-3 text-gray-600 hover:bg-gray-50">
                    <i class="fas fa-tags mr-3"></i>
                    <span class="font-medium">Catégories</span>
                </a>
                
                <a href="{{ url('/') }}" class="flex items-center px-6 py-3 text-gray-600 hover:bg-gray-50">
                    <i class="fas fa-store mr-3"></i>
                    <span class="font-medium">Voir la boutique</span>
                </a>
                
                <a href="#" class="flex items-center px-6 py-3 text-gray-600 hover:bg-gray-50">
                    <i class="fas fa-cog mr-3"></i>
                    <span class="font-medium">Paramètres</span>
                </a>
                
                <!-- Bouton de déconnexion -->
                <div class="absolute bottom-0 w-full p-4 border-t border-gray-200">
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="flex items-center px-6 py-3 text-gray-600 hover:bg-gray-50 w-full">
                            <i class="fas fa-sign-out-alt mr-3"></i>
                            <span class="font-medium">Déconnexion</span>
                        </button>
                    </form>
                </div>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="ml-64 flex-1 p-8">
            <!-- Header -->
            <div class="flex justify-between items-center mb-8">
                <div>
                    <h1 class="text-3xl font-bold text-gray-800"><i class="fas fa-tachometer-alt"></i> Tableau de Bord Admin</h1>
                </div>
                
                <div class="flex items-center space-x-4">
                    <a href="{{ route('admin.products.create') }}" class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-lg flex items-center">
                        <i class="fas fa-plus mr-2"></i> Nouveau Produit
                    </a>
                    
                    <a href="{{ url('/') }}" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg flex items-center">
                        <i class="fas fa-store mr-2"></i> Voir la boutique
                    </a>
                    
                    <div class="flex items-center">
                        <div class="w-10 h-10 rounded-full bg-purple-600 flex items-center justify-center text-white font-bold">UT</div>
                    </div>
                </div>
            </div>

            <!-- Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <div class="stats-card bg-purple-600 text-white p-6">
                    <div class="flex items-center">
                        <div class="p-3 rounded-lg bg-white bg-opacity-20">
                            <i class="fas fa-shopping-bag text-xl"></i>
                        </div>
                        <div class="ml-4">
                            <h3 class="text-2xl font-bold">{{ $products->count() }}</h3>
                            <p>Produits</p>
                        </div>
                    </div>
                </div>
                
                <div class="stats-card bg-green-600 text-white p-6">
                    <div class="flex items-center">
                        <div class="p-3 rounded-lg bg-white bg-opacity-20">
                            <i class="fas fa-tags text-xl"></i>
                        </div>
                        <div class="ml-4">
                            <h3 class="text-2xl font-bold">{{ $categories->count() }}</h3>
                            <p>Catégories</p>
                        </div>
                    </div>
                </div>
                
                <div class="stats-card bg-blue-600 text-white p-6">
                    <div class="flex items-center">
                        <div class="p-3 rounded-lg bg-white bg-opacity-20">
                            <i class="fas fa-users text-xl"></i>
                        </div>
                        <div class="ml-4">
                            <h3 class="text-2xl font-bold">1,254</h3>
                            <p>Utilisateurs</p>
                        </div>
                    </div>
                </div>
                
                <div class="stats-card bg-yellow-600 text-white p-6">
                    <div class="flex items-center">
                        <div class="p-3 rounded-lg bg-white bg-opacity-20">
                            <i class="fas fa-chart-line text-xl"></i>
                        </div>
                        <div class="ml-4">
                            <h3 class="text-2xl font-bold">€9,254</h3>
                            <p>Revenus</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Products Section -->
            <div class="mb-6">
                <h2 class="text-2xl font-bold text-gray-800 mb-3">Liste des Produits</h2>
            </div>

            @if($products->count() > 0)
            <!-- Products Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                @foreach($products as $product)
                <div class="pinterest-card bg-white rounded-xl shadow-md overflow-hidden">
                    <div class="h-48 bg-gray-200 flex items-center justify-center">
                        <img src="{{ $product->image ? asset('storage/'.$product->image) : 'https://via.placeholder.com/300x200' }}" 
                             alt="{{ $product->name }}" class="w-full h-full object-cover">
                    </div>
                    
                    <div class="p-4">
                        <h3 class="font-bold text-lg text-gray-800 mb-1">{{ $product->name }}</h3>
                        <p class="text-gray-600 text-sm mb-2">{{ $product->category->name ?? 'Non catégorisé' }}</p>
                        
                        <div class="flex justify-between items-center mb-3">
                            <span class="font-bold text-purple-600">{{ number_format($product->price, 2, ',', ' ') }} €</span>
                            <span class="px-2 py-1 rounded-full text-xs {{ $product->stock > 0 ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                Stock: {{ $product->stock }}
                            </span>
                        </div>
                        
                        <div class="flex justify-between pt-3 border-t border-gray-100">
                            <a href="{{ route('admin.products.edit', $product->id) }}" class="text-yellow-600 hover:text-yellow-800 flex items-center">
                                <i class="fas fa-edit mr-1"></i> Modifier
                            </a>
                            
                            <form action="{{ route('admin.products.delete', $product->id) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-800 flex items-center" onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce produit ?')">
                                    <i class="fas fa-trash mr-1"></i> Supprimer
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            @else
            <!-- Empty State -->
            <div class="bg-white rounded-xl shadow-md p-8 text-center">
                <div class="w-24 h-24 mx-auto mb-4 bg-gray-100 rounded-full flex items-center justify-center">
                    <i class="fas fa-box-open text-4xl text-gray-400"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-2">Aucun produit trouvé</h3>
                <p class="text-gray-600 mb-6">Commencez par ajouter votre premier produit !</p>
                <a href="{{ route('admin.products.create') }}" class="bg-purple-600 hover:bg-purple-700 text-white px-6 py-3 rounded-lg inline-flex items-center">
                    <i class="fas fa-plus mr-2"></i> Ajouter un produit
                </a>
            </div>
            @endif
        </div>
    </div>

    <!-- Mobile Menu Button -->
    <button id="mobileMenuButton" class="md:hidden fixed top-4 left-4 z-20 bg-purple-600 text-white p-2 rounded-lg">
        <i class="fas fa-bars"></i>
    </button>

    <script>
        // Mobile menu toggle
        document.getElementById('mobileMenuButton').addEventListener('click', function() {
            document.querySelector('.sidebar').classList.toggle('active');
        });
    </script>
</body>
</html>