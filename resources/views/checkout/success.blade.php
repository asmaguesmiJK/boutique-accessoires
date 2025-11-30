@extends('layouts.app')

@section('content')
<div class="bg-cream min-h-screen py-20">
    <div class="container mx-auto px-4">
        <div class="max-w-2xl mx-auto bg-white shadow-xl rounded-lg p-12 text-center">
            <div class="mb-6">
                <i class="fas fa-check-circle text-green-500 text-8xl"></i>
            </div>
            <h1 class="text-4xl font-light text-gray-800 mb-4">Commande confirmée !</h1>
            <p class="text-gray-600 text-lg mb-8">Merci pour votre commande. Vous recevrez un email de confirmation sous peu.</p>
            
            <div class="space-y-4">
                <a href="{{ route('home') }}" 
                   class="inline-block bg-primary text-white px-8 py-4 text-sm font-semibold hover:bg-gray-700 transition-all duration-300 uppercase tracking-widest rounded-lg">
                    Retour à l'accueil
                </a>
            </div>
        </div>
    </div>
</div>
@endsection