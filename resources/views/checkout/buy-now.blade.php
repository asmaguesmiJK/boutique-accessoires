@extends('layouts.app')

@section('content')
<div class="bg-cream min-h-screen py-12">
    <div class="container mx-auto px-4">
        <h1 class="text-4xl font-light text-gray-800 mb-8 text-center">Finaliser votre achat</h1>
        
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Formulaire de commande -->
            <div class="lg:col-span-2">
                <div class="bg-white shadow-lg rounded-lg p-8">
                    <h2 class="text-2xl font-semibold text-gray-800 mb-6">Informations de livraison</h2>
                    
                    <form action="{{ route('order.process') }}" method="POST">
                        @csrf
                        
                        <div class="space-y-4">
                            <div>
                                <label class="block text-gray-700 font-medium mb-2">Nom complet *</label>
                                <input type="text" name="name" required 
                                       class="w-full border-2 border-gray-300 px-4 py-3 focus:border-primary focus:outline-none rounded">
                            </div>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-gray-700 font-medium mb-2">Email *</label>
                                    <input type="email" name="email" required 
                                           class="w-full border-2 border-gray-300 px-4 py-3 focus:border-primary focus:outline-none rounded">
                                </div>
                                
                                <div>
                                    <label class="block text-gray-700 font-medium mb-2">Téléphone *</label>
                                    <input type="tel" name="phone" required 
                                           class="w-full border-2 border-gray-300 px-4 py-3 focus:border-primary focus:outline-none rounded">
                                </div>
                            </div>
                            
                            <div>
                                <label class="block text-gray-700 font-medium mb-2">Adresse *</label>
                                <textarea name="address" required rows="3"
                                          class="w-full border-2 border-gray-300 px-4 py-3 focus:border-primary focus:outline-none rounded"></textarea>
                            </div>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-gray-700 font-medium mb-2">Ville *</label>
                                    <input type="text" name="city" required 
                                           class="w-full border-2 border-gray-300 px-4 py-3 focus:border-primary focus:outline-none rounded">
                                </div>
                                
                                <div>
                                    <label class="block text-gray-700 font-medium mb-2">Code postal *</label>
                                    <input type="text" name="postal_code" required 
                                           class="w-full border-2 border-gray-300 px-4 py-3 focus:border-primary focus:outline-none rounded">
                                </div>
                            </div>
                            
                            <div>
                                <label class="block text-gray-700 font-medium mb-2">Méthode de paiement *</label>
                                <div class="space-y-2">
                                    <label class="flex items-center p-4 border-2 border-gray-300 rounded cursor-pointer hover:border-primary transition-colors">
                                        <input type="radio" name="payment_method" value="cod" required class="mr-3">
                                        <span class="font-medium">Paiement à la livraison (Cash)</span>
                                    </label>
                                    <label class="flex items-center p-4 border-2 border-gray-300 rounded cursor-pointer hover:border-primary transition-colors">
                                        <input type="radio" name="payment_method" value="card" class="mr-3">
                                        <span class="font-medium">Carte bancaire</span>
                                    </label>
                                </div>
                            </div>
                        </div>
                        
                        <button type="submit" 
                                class="w-full mt-8 bg-gray-800 text-white py-4 text-sm font-semibold hover:bg-gray-700 transition-all duration-300 uppercase tracking-widest rounded-lg">
                            Confirmer la commande
                        </button>
                    </form>
                </div>
            </div>
            
            <!-- Résumé de la commande -->
            <div class="lg:col-span-1">
                <div class="bg-white shadow-lg rounded-lg p-6 sticky top-4">
                    <h2 class="text-xl font-semibold text-gray-800 mb-6">Résumé de la commande</h2>
                    
                    <div class="space-y-4 mb-6">
                        <div class="flex gap-4">
                            @if($item['image'])
                            <img src="{{ asset('storage/' . $item['image']) }}" 
                                 class="w-20 h-20 object-cover rounded" 
                                 alt="{{ $item['name'] }}">
                            @else
                            <div class="w-20 h-20 bg-gray-200 flex items-center justify-center rounded">
                                <i class="fas fa-image text-gray-400"></i>
                            </div>
                            @endif
                            
                            <div class="flex-1">
                                <h3 class="font-medium text-gray-800">{{ $item['name'] }}</h3>
                                <p class="text-sm text-gray-600">Quantité: {{ $item['quantity'] }}</p>
                                <p class="text-lg font-semibold text-primary">{{ number_format($item['price'], 3) }} DT</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="border-t border-gray-200 pt-4 space-y-2">
                        <div class="flex justify-between text-gray-700">
                            <span>Sous-total</span>
                            <span>{{ number_format($total, 3) }} DT</span>
                        </div>
                        <div class="flex justify-between text-gray-700">
                            <span>Livraison</span>
                            <span>7.000 DT</span>
                        </div>
                        <div class="flex justify-between text-xl font-bold text-gray-800 pt-4 border-t border-gray-200">
                            <span>Total</span>
                            <span>{{ number_format($total + 7, 3) }} DT</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection