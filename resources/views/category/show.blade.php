@extends('layouts.app')

@section('content')
<div class="bg-white min-h-screen">
    <!-- Breadcrumb -->
    <div class="bg-cream py-4">
        <div class="container mx-auto px-4">
            <nav class="text-sm">
                <ol class="flex items-center space-x-2 text-gray-600">
                    <li><a href="{{ route('home') }}" class="hover:text-primary transition-colors duration-300">Accueil</a></li>
                    <li><i class="fas fa-chevron-right text-xs"></i></li>
                    <li class="text-gray-800 font-medium">{{ $category->name }}</li>
                </ol>
            </nav>
        </div>
    </div>

    <!-- En-tête de la catégorie -->
    <div class="bg-white py-12 border-b border-gray-200">
        <div class="container mx-auto px-4 text-center">
            <h1 class="text-4xl md:text-5xl font-light text-gray-800 mb-4 tracking-wide">{{ $category->name }}</h1>
            @if($category->description)
            <p class="text-gray-600 text-lg max-w-2xl mx-auto">{{ $category->description }}</p>
            @endif
        </div>
    </div>

    <!-- Filtres et nombre de produits -->
    <div class="bg-cream py-6 border-b border-gray-200">
        <div class="container mx-auto px-4">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div class="text-gray-700 font-medium">
                    {{ $products->total() }} {{ $products->total() > 1 ? 'produits' : 'produit' }}
                </div>
                
                <div class="flex items-center gap-4">
                    <select class="border border-gray-300 rounded px-4 py-2 text-sm focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary bg-white transition-all duration-300">
                        <option>Trier par: Nouveautés</option>
                        <option>Prix croissant</option>
                        <option>Prix décroissant</option>
                        <option>Popularité</option>
                    </select>
                    
                    <div class="hidden md:flex gap-2">
                        <button class="border-2 border-gray-300 p-2 hover:border-primary hover:text-primary transition-colors duration-300 rounded">
                            <i class="fas fa-th text-lg"></i>
                        </button>
                        <button class="border-2 border-gray-300 p-2 hover:border-primary hover:text-primary transition-colors duration-300 rounded">
                            <i class="fas fa-list text-lg"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Grille de produits -->
    <div class="container mx-auto px-4 py-12">
        @if($products->count() > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
                @foreach($products as $product)
                <div class="group">
                    <a href="{{ route('products.show', $product->id) }}" class="block">
                        <!-- Image du produit -->
                        <div class="relative overflow-hidden mb-4 bg-cream w-full" style="padding-top: 100%;">
                            @if($product->discount_percentage > 0)
                            <div class="absolute top-3 left-3 bg-red-600 text-white text-xs font-bold px-2 py-1 z-10 rounded">
                                -{{ number_format($product->discount_percentage * 1000, 0) }}
                            </div>
                            @endif
                            
                            @if($product->stock > 0 && $product->stock < 5)
                            <div class="absolute top-3 right-3 bg-orange-500 text-white text-xs font-bold px-2 py-1 z-10 rounded">
                                Plus que {{ $product->stock }}
                            </div>
                            @endif
                            
                            @if($product->image)
                            <img src="{{ asset('storage/' . $product->image) }}" 
                                 class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 group-hover:scale-105" 
                                 alt="{{ $product->name }}">
                            @else
                            <div class="absolute inset-0 w-full h-full flex items-center justify-center">
                                <i class="fas fa-image text-gray-300 text-6xl"></i>
                            </div>
                            @endif
                        </div>
                        
                        <!-- Informations produit -->
                        <div class="space-y-2">
                            <h3 class="text-gray-800 text-base font-normal group-hover:text-primary transition-colors duration-300 overflow-hidden" style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical;">
                                {{ $product->name }}
                            </h3>
                            
                            <!-- Prix -->
                            <div class="flex items-center gap-2 flex-wrap">
                                @if($product->discount_percentage > 0)
                                <span class="text-red-600 font-semibold text-lg">
                                    {{ number_format($product->final_price, 3) }} DT
                                </span>
                                <span class="text-gray-400 line-through text-sm">
                                    {{ number_format($product->price, 3) }}
                                </span>
                                <span class="bg-red-100 text-red-600 text-xs px-2 py-0.5 font-semibold rounded">
                                    Offre
                                </span>
                                @else
                                <span class="text-gray-800 font-semibold text-lg">
                                    {{ number_format($product->price, 3) }} DT
                                </span>
                                @endif
                            </div>
                            
                            <!-- Avis -->
                            @if(isset($product->reviews_count) && $product->reviews_count > 0)
                            <div class="flex items-center gap-2">
                                <div class="flex text-yellow-400 text-sm">
                                    @for($i = 0; $i < 5; $i++)
                                        @if(isset($product->average_rating) && $i < floor($product->average_rating))
                                            <i class="fas fa-star"></i>
                                        @else
                                            <i class="far fa-star"></i>
                                        @endif
                                    @endfor
                                </div>
                                <span class="text-gray-500 text-xs">({{ $product->reviews_count }})</span>
                            </div>
                            @endif
                        </div>
                    </a>
                    
                    <!-- Boutons d'action -->
                    <div class="mt-4 flex gap-2">
                        @if($product->stock > 0)
                        <form action="{{ route('cart.add', $product->id) }}" method="POST" class="flex-1">
                            @csrf
                            <input type="hidden" name="quantity" value="1">
                            <button type="submit" class="w-full border-2 border-gray-800 text-gray-800 py-3 text-xs font-semibold hover:bg-gray-800 hover:text-white transition-all duration-300 uppercase tracking-widest rounded">
                                Ajouter au panier
                            </button>
                        </form>
                        @else
                        <button disabled class="flex-1 border-2 border-gray-300 text-gray-400 py-3 text-xs font-semibold cursor-not-allowed uppercase tracking-widest rounded">
                            Rupture de stock
                        </button>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>

            <!-- Pagination -->
            @if($products->hasPages())
            <div class="mt-16">
                <div class="flex justify-center items-center gap-2 flex-wrap">
                    @if ($products->onFirstPage())
                        <span class="px-4 py-2 border border-gray-300 text-gray-400 cursor-not-allowed rounded">Précédent</span>
                    @else
                        <a href="{{ $products->previousPageUrl() }}" class="px-4 py-2 border border-gray-300 text-gray-700 hover:bg-gray-800 hover:text-white hover:border-gray-800 transition-all duration-300 rounded">Précédent</a>
                    @endif

                    @foreach ($products->getUrlRange(1, $products->lastPage()) as $page => $url)
                        @if ($page == $products->currentPage())
                            <span class="px-4 py-2 bg-gray-800 text-white border border-gray-800 rounded font-semibold">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}" class="px-4 py-2 border border-gray-300 text-gray-700 hover:bg-gray-800 hover:text-white hover:border-gray-800 transition-all duration-300 rounded">{{ $page }}</a>
                        @endif
                    @endforeach

                    @if ($products->hasMorePages())
                        <a href="{{ $products->nextPageUrl() }}" class="px-4 py-2 border border-gray-300 text-gray-700 hover:bg-gray-800 hover:text-white hover:border-gray-800 transition-all duration-300 rounded">Suivant</a>
                    @else
                        <span class="px-4 py-2 border border-gray-300 text-gray-400 cursor-not-allowed rounded">Suivant</span>
                    @endif
                </div>
            </div>
            @endif
        @else
            <!-- Aucun produit -->
            <div class="text-center py-20">
                <i class="fas fa-shopping-bag text-gray-200 text-7xl mb-6"></i>
                <h3 class="text-2xl font-light text-gray-800 mb-3">Aucun produit disponible</h3>
                <p class="text-gray-600 mb-8">Cette catégorie ne contient pas encore de produits.</p>
                <a href="{{ route('home') }}" 
                   class="inline-block bg-primary text-white px-8 py-3 text-sm font-semibold hover:bg-gray-700 transition-all duration-300 uppercase tracking-widest rounded shadow-lg hover:shadow-xl">
                    Retour à l'accueil
                </a>
            </div>
        @endif
    </div>

    <!-- Section informations supplémentaires -->
    <div class="bg-cream py-16 mt-16 border-t border-gray-200">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-center">
                <div class="group transition-all duration-300 hover:transform hover:-translate-y-1">
                    <div class="mb-4">
                        <i class="fas fa-shipping-fast text-5xl text-secondary group-hover:text-primary transition-colors duration-300"></i>
                    </div>
                    <h4 class="text-lg font-semibold text-gray-800 mb-2 tracking-wide">Livraison rapide</h4>
                    <p class="text-gray-600 text-sm">Expédition sous 24-48h partout en Tunisie</p>
                </div>
                <div class="group transition-all duration-300 hover:transform hover:-translate-y-1">
                    <div class="mb-4">
                        <i class="fas fa-shield-alt text-5xl text-secondary group-hover:text-primary transition-colors duration-300"></i>
                    </div>
                    <h4 class="text-lg font-semibold text-gray-800 mb-2 tracking-wide">Paiement sécurisé</h4>
                    <p class="text-gray-600 text-sm">Vos transactions sont 100% protégées</p>
                </div>
                <div class="group transition-all duration-300 hover:transform hover:-translate-y-1">
                    <div class="mb-4">
                        <i class="fas fa-undo text-5xl text-secondary group-hover:text-primary transition-colors duration-300"></i>
                    </div>
                    <h4 class="text-lg font-semibold text-gray-800 mb-2 tracking-wide">Satisfait ou remboursé</h4>
                    <p class="text-gray-600 text-sm">Retour gratuit sous 14 jours</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection