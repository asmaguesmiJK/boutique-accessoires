@extends('layouts.app')

@section('content')
<div class="bg-white min-h-screen">
    <!-- Breadcrumb -->
    <div class="bg-cream py-4 border-b border-gray-200">
        <div class="container mx-auto px-4">
            <nav class="text-sm">
                <ol class="flex items-center space-x-2 text-gray-600">
                    <li><a href="{{ route('home') }}" class="hover:text-primary transition-colors">Accueil</a></li>
                    <li><i class="fas fa-chevron-right text-xs"></i></li>
                    @if($product->category)
                    <li><a href="{{ route('category.show', $product->category->slug) }}" class="hover:text-primary transition-colors">{{ $product->category->name }}</a></li>
                    <li><i class="fas fa-chevron-right text-xs"></i></li>
                    @endif
                    <li class="text-gray-800 font-medium">{{ $product->name }}</li>
                </ol>
            </nav>
        </div>
    </div>

    <!-- Navigation Produit Précédent/Suivant -->
    <div class="container mx-auto px-4 py-4">
        <div class="flex justify-end">
            <a href="#" class="text-gray-600 hover:text-primary transition-colors text-sm flex items-center gap-2">
                Suivant <i class="fas fa-chevron-right text-xs"></i>
            </a>
        </div>
    </div>

    <!-- Contenu Principal -->
    <div class="container mx-auto px-4 pb-16">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
            <!-- Galerie Images -->
            <div class="space-y-4">
                <!-- Image Principale -->
                <div class="relative bg-cream overflow-hidden">
                    @if($product->discount_percentage > 0)
                    <div class="absolute top-4 left-4 bg-red-600 text-white text-sm font-bold px-3 py-1 z-10 rounded">
                        -{{ number_format($product->discount_percentage * 1000, 0) }}
                    </div>
                    @endif
                    
                    @if($product->image)
                    <img src="{{ asset('storage/' . $product->image) }}" 
                         id="mainImage"
                         class="w-full h-auto object-contain" 
                         alt="{{ $product->name }}">
                    @else
                    <div class="w-full aspect-square bg-gray-100 flex items-center justify-center">
                        <i class="fas fa-image text-gray-300 text-8xl"></i>
                    </div>
                    @endif
                </div>
                
                <!-- Thumbnails -->
                <div class="flex gap-3">
                    @if($product->image)
                    <button onclick="changeImage('{{ asset('storage/' . $product->image) }}')" 
                            class="w-20 h-20 border-2 border-primary overflow-hidden hover:opacity-75 transition-opacity">
                        <img src="{{ asset('storage/' . $product->image) }}" class="w-full h-full object-cover">
                    </button>
                    @endif
                    
                    <!-- Placeholder thumbnails -->
                    <div class="w-20 h-20 bg-gray-100 border-2 border-gray-200 flex items-center justify-center">
                        <i class="fas fa-image text-gray-300 text-xl"></i>
                    </div>
                    <div class="w-20 h-20 bg-gray-100 border-2 border-gray-200 flex items-center justify-center">
                        <i class="fas fa-image text-gray-300 text-xl"></i>
                    </div>
                </div>
            </div>

            <!-- Informations Produit -->
            <div class="space-y-6">
                <!-- Titre -->
                <div>
                    <h1 class="text-4xl font-normal text-gray-800 mb-2">{{ $product->name }}</h1>
                </div>
                
                <!-- Prix et Avis -->
                <div class="flex items-center gap-6 flex-wrap">
                    <div class="flex items-center gap-3">
                        @if($product->discount_percentage > 0)
                        <span class="text-4xl font-bold text-red-600">
                            {{ number_format($product->final_price, 3) }} DT
                        </span>
                        <span class="text-2xl text-gray-400 line-through">
                            {{ number_format($product->price, 3) }}
                        </span>
                        @else
                        <span class="text-4xl font-bold text-gray-800">
                            {{ number_format($product->price, 3) }} DT
                        </span>
                        @endif
                    </div>
                    
                    <!-- Avis -->
                    @if(isset($product->reviews_count) && $product->reviews_count > 0)
                    <div class="flex items-center gap-2">
                        <div class="flex text-red-500 text-lg">
                            @for($i = 0; $i < 5; $i++)
                                @if(isset($product->average_rating) && $i < floor($product->average_rating))
                                    <i class="fas fa-star"></i>
                                @else
                                    <i class="far fa-star"></i>
                                @endif
                            @endfor
                        </div>
                        <span class="text-gray-600 text-sm">{{ $product->reviews_count }} avis</span>
                    </div>
                    @endif
                </div>

                <!-- Séparateur -->
                <div class="border-t border-gray-200"></div>

                <!-- Avis Client -->
                @if(isset($product->reviews_count) && $product->reviews_count > 0)
                <div class="flex items-center gap-2">
                    <div class="flex text-teal-600 text-xl">
                        @for($i = 0; $i < 5; $i++)
                            @if(isset($product->average_rating) && $i < floor($product->average_rating))
                                <i class="fas fa-star"></i>
                            @else
                                <i class="far fa-star"></i>
                            @endif
                        @endfor
                    </div>
                    <span class="text-gray-700 font-medium">{{ $product->reviews_count }} avis</span>
                </div>
                @endif

                <!-- Distributeur -->
                <div class="text-gray-600">
                    <span class="font-medium">Distributeur</span> 
                    <a href="{{ route('home') }}" class="text-primary hover:underline">Vente Accessoires chic</a>
                </div>

                <!-- Séparateur -->
                <div class="border-t border-gray-200"></div>

                <!-- Stock -->
                @if($product->stock > 0)
                <p class="text-green-600 flex items-center gap-2">
                    <i class="fas fa-check-circle"></i>
                    <span>En stock ({{ $product->stock }} disponible{{ $product->stock > 1 ? 's' : '' }})</span>
                </p>
                @else
                <p class="text-red-600 flex items-center gap-2">
                    <i class="fas fa-times-circle"></i>
                    <span>Rupture de stock</span>
                </p>
                @endif

                <!-- Quantité -->
                @if($product->stock > 0)
                <form action="{{ route('cart.add', $product->id) }}" method="POST" class="space-y-6">
                    @csrf
                    
                    <div>
                        <label class="block text-gray-700 font-medium mb-3">Quantité</label>
                        <div class="flex items-center gap-3">
                            <button type="button" 
                                    onclick="decrementQuantity()"
                                    class="w-12 h-12 border-2 border-gray-300 hover:border-primary hover:text-primary transition-all duration-300 flex items-center justify-center">
                                <i class="fas fa-minus"></i>
                            </button>
                            <input type="number" 
                                   name="quantity" 
                                   id="quantity" 
                                   value="1" 
                                   min="1" 
                                   max="{{ $product->stock }}" 
                                   class="w-24 h-12 text-center border-2 border-gray-300 focus:border-primary focus:outline-none text-lg font-semibold">
                            <button type="button" 
                                    onclick="incrementQuantity()"
                                    class="w-12 h-12 border-2 border-gray-300 hover:border-primary hover:text-primary transition-all duration-300 flex items-center justify-center">
                                <i class="fas fa-plus"></i>
                            </button>
                        </div>
                    </div>
                    
                    <!-- Boutons d'action -->
<div class="space-y-3">
    <button type="submit" 
            class="w-full bg-white border-2 border-gray-800 text-gray-800 py-4 text-sm font-semibold hover:bg-gray-800 hover:text-white transition-all duration-300 uppercase tracking-widest">
        Ajouter au panier
    </button>
</form>

<!-- Formulaire Acheter Maintenant (séparé) -->
<form action="{{ route('checkout.buyNow', $product->id) }}" method="POST">
    @csrf
    <input type="hidden" name="quantity" id="buyNowQuantity" value="1">
    <button type="submit" 
            onclick="syncBuyNowQuantity()"
            class="w-full bg-gray-800 text-white py-4 text-sm font-semibold hover:bg-gray-700 transition-all duration-300 uppercase tracking-widest">
        Acheter maintenant
    </button>
</form>
                @endif

                <!-- Séparateur -->
                <div class="border-t border-gray-200"></div>

                <!-- Description -->
                @if($product->description)
                <div>
                    <h3 class="text-lg font-semibold text-gray-800 mb-3">Description</h3>
                    <p class="text-gray-600 leading-relaxed">{{ $product->description }}</p>
                </div>
                @endif

                <!-- Avantages -->
                <div class="grid grid-cols-3 gap-4 pt-6 border-t border-gray-200">
                    <div class="text-center group">
                        <i class="fas fa-shipping-fast text-3xl text-gray-400 mb-2 group-hover:text-primary transition-colors"></i>
                        <p class="text-xs text-gray-600">Livraison<br>rapide</p>
                    </div>
                    <div class="text-center group">
                        <i class="fas fa-shield-alt text-3xl text-gray-400 mb-2 group-hover:text-primary transition-colors"></i>
                        <p class="text-xs text-gray-600">Paiement<br>sécurisé</p>
                    </div>
                    <div class="text-center group">
                        <i class="fas fa-undo text-3xl text-gray-400 mb-2 group-hover:text-primary transition-colors"></i>
                        <p class="text-xs text-gray-600">Retour<br>facile</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Produits similaires -->
    @if(isset($relatedProducts) && $relatedProducts->count() > 0)
    <div class="bg-cream py-16 border-t border-gray-200">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl font-light text-center text-gray-800 mb-12">Produits similaires</h2>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                @foreach($relatedProducts as $related)
                <div class="group bg-white shadow-sm hover:shadow-xl transition-all duration-500">
                    <a href="{{ route('products.show', $related->id) }}" class="block">
                        <div class="relative overflow-hidden bg-cream w-full" style="padding-top: 100%;">
                            @if($related->discount_percentage > 0)
                            <div class="absolute top-3 left-3 bg-red-600 text-white text-xs font-bold px-2 py-1 z-10">
                                -{{ number_format($related->discount_percentage * 1000, 0) }}
                            </div>
                            @endif
                            
                            @if($related->image)
                            <img src="{{ asset('storage/' . $related->image) }}" 
                                 class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 group-hover:scale-105" 
                                 alt="{{ $related->name }}">
                            @else
                            <div class="absolute inset-0 w-full h-full flex items-center justify-center">
                                <i class="fas fa-image text-gray-300 text-5xl"></i>
                            </div>
                            @endif
                        </div>
                        
                        <div class="p-6">
                            <h3 class="text-lg text-gray-800 mb-3 group-hover:text-primary transition-colors" style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                                {{ $related->name }}
                            </h3>
                            <p class="text-xl font-semibold text-gray-800 mb-4">
                                {{ number_format($related->price, 3) }} DT
                            </p>
                            <span class="block w-full text-center border-2 border-primary text-primary px-6 py-2 text-xs font-semibold hover:bg-primary hover:text-white transition-all duration-300 uppercase tracking-wider">
                                Voir le produit
                            </span>
                        </div>
                    </a>
                </div>
                @endforeach
            </div>
        </div>
    </div>
    @endif
</div>

<script>
function changeImage(src) {
    document.getElementById('mainImage').src = src;
}

function incrementQuantity() {
    const input = document.getElementById('quantity');
    const max = parseInt(input.max);
    const current = parseInt(input.value);
    if (current < max) {
        input.value = current + 1;
    }
}

function decrementQuantity() {
    const input = document.getElementById('quantity');
    const min = parseInt(input.min);
    const current = parseInt(input.value);
    if (current > min) {
        input.value = current - 1;
    }
}
</script>
@endsection