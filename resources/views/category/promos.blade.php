@extends('layouts.app')

@section('title', 'Promos - Vente Accessoires chic')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800 mb-4">Promotions</h1>
        <p class="text-gray-600">Découvrez nos meilleures offres et promotions</p>
    </div>

    @if($products->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            @foreach($products as $product)
                <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-shadow duration-300 relative">
                    <!-- Badge Promo -->
                    <div class="absolute top-2 right-2 bg-red-500 text-white px-2 py-1 rounded-full text-sm font-bold">
                        PROMO
                    </div>
                    
                    @if($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-48 object-cover">
                    @else
                        <div class="w-full h-48 bg-gray-200 flex items-center justify-center">
                            <i class="fas fa-tag text-gray-400 text-4xl"></i>
                        </div>
                    @endif
                    <div class="p-4">
                        <h3 class="font-semibold text-lg mb-2">{{ $product->name }}</h3>
                        <p class="text-gray-600 text-sm mb-3">{{ \Illuminate\Support\Str::limit($product->description, 80) }}</p>
                        <div class="flex items-center justify-between">
                            <div>
                                @if($product->original_price)
                                    <span class="text-lg font-bold text-accent">{{ $product->price }} €</span>
                                    <span class="text-sm text-gray-500 line-through ml-2">{{ $product->original_price }} €</span>
                                @else
                                    <span class="text-lg font-bold text-accent">{{ $product->price }} €</span>
                                @endif
                            </div>
                            <a href="{{ route('products.show', $product->id) }}" class="bg-secondary text-white px-4 py-2 rounded hover:bg-accent transition-colors duration-300">
                                Voir détails
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="text-center py-12">
            <i class="fas fa-tag text-6xl text-gray-300 mb-4"></i>
            <h3 class="text-xl font-semibold text-gray-600 mb-2">Aucune promotion disponible</h3>
            <p class="text-gray-500">Revenez bientôt pour découvrir nos promotions</p>
        </div>
    @endif
</div>
@endsection