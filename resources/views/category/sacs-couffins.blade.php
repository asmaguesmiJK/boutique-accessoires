@extends('layouts.app')

@section('title', 'Sacs couffins - Vente Accessoires chic')

@section('content')
<div class="min-h-screen bg-white">
    <!-- Hero Slider Sacs couffins - Version élégante -->
    <div class="relative bg-gray-900 text-white h-[80vh] overflow-hidden">
        <!-- Container pour centrer l'image -->
        <div class="absolute inset-0 flex items-center justify-center">
            <!-- Image du slider avec object-cover pour une image très grande -->
            <img id="slider-image" src="https://iili.io/fowsJLP.md.jpg" 
                 alt="Traditional Coffin Bags" 
                 class="w-full h-full object-cover transition-all duration-1000 ease-in-out">
            <div class="absolute inset-0 bg-black opacity-40"></div>
        </div>
        
        <div class="relative max-w-7xl mx-auto px-4 h-full flex items-center justify-center text-center">
            <div class="z-10">
                <h1 class="text-5xl md:text-6xl font-bold mb-4 tracking-wide">ARTISANAL CRAFTS</h1>
                <p class="text-xl md:text-2xl mb-8">Traditional coffin bags with modern elegance</p>
                <div class="w-24 h-1 bg-white mx-auto"></div>
            </div>
        </div>

        <!-- Slider Controls -->
        <div class="absolute bottom-8 left-1/2 transform -translate-x-1/2 flex space-x-3">
            <button class="w-4 h-4 rounded-full bg-white bg-opacity-50 slider-dot active hover:bg-opacity-100 transition-all" data-index="0"></button>
            <button class="w-4 h-4 rounded-full bg-white bg-opacity-50 slider-dot hover:bg-opacity-100 transition-all" data-index="1"></button>
            <button class="w-4 h-4 rounded-full bg-white bg-opacity-50 slider-dot hover:bg-opacity-100 transition-all" data-index="2"></button>
        </div>

        <!-- Navigation arrows -->
        <button id="prev-slide" class="absolute left-4 top-1/2 transform -translate-y-1/2 bg-white bg-opacity-20 hover:bg-opacity-40 text-white p-3 rounded-full transition-all z-10">
            <i class="fas fa-chevron-left"></i>
        </button>
        <button id="next-slide" class="absolute right-4 top-1/2 transform -translate-y-1/2 bg-white bg-opacity-20 hover:bg-opacity-40 text-white p-3 rounded-full transition-all z-10">
            <i class="fas fa-chevron-right"></i>
        </button>
    </div>

    <!-- Products Section - Style Coach -->
    <div class="bg-white py-12">
        <div class="max-w-[1400px] mx-auto px-6">
            <!-- Header avec titre et compteur -->
            <div class="mb-8">
                <h2 class="text-2xl font-light text-gray-900 mb-2">Sacs couffins</h2>
                <p class="text-sm text-gray-600">{{ $products->count() }} Produits</p>
            </div>
            
            @if($products->count() > 0)
                <!-- Grid 4 colonnes comme Coach -->
                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 md:gap-6">
                    @foreach($products as $product)
                        <div class="group relative">
                            <!-- Image Container -->
                            <a href="{{ route('products.show', $product->id) }}" class="block mb-3 relative overflow-hidden bg-gray-50">
                                @if($product->image)
                                    <img src="{{ asset('storage/' . $product->image) }}" 
                                         alt="{{ $product->name }}" 
                                         class="w-full aspect-square object-cover group-hover:scale-105 transition-transform duration-500">
                                @else
                                    <div class="w-full aspect-square bg-gray-100 flex items-center justify-center">
                                        <i class="fas fa-shopping-bag text-gray-300 text-4xl"></i>
                                    </div>
                                @endif
                                
                                <!-- Quick View Button (apparaît au hover) -->
                                <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-10 transition-all duration-300 flex items-end justify-center pb-4 opacity-0 group-hover:opacity-100">
                                    <button class="bg-white text-black px-6 py-2 text-sm font-medium hover:bg-gray-100 transition-colors">
                                        APERÇU RAPIDE
                                    </button>
                                </div>
                            </a>
                            
                            <!-- Product Info -->
                            <div class="text-left">
                                <h3 class="text-sm font-normal text-gray-900 mb-1 group-hover:underline">
                                    <a href="{{ route('products.show', $product->id) }}">{{ $product->name }}</a>
                                </h3>
                                <p class="text-sm text-gray-600 font-medium">{{ $product->price }} €</p>
                            </div>

                            <!-- Wishlist Icon -->
                            <button class="wishlist-btn absolute top-2 right-2 w-9 h-9 bg-white rounded-full flex items-center justify-center shadow-sm hover:shadow-md transition-all opacity-0 group-hover:opacity-100" data-product-id="{{ $product->id }}">
                                <i class="far fa-heart text-gray-700 text-sm"></i>
                            </button>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-20">
                    <i class="fas fa-shopping-bag text-6xl text-gray-200 mb-4"></i>
                    <h3 class="text-xl font-light text-gray-700 mb-2">Aucun produit disponible</h3>
                    <p class="text-gray-500 text-sm">Revenez bientôt pour découvrir notre nouvelle collection</p>
                </div>
            @endif
        </div>
    </div>
</div>

<style>
    .slider-dot.active {
        background-color: white;
        opacity: 1;
        transform: scale(1.2);
    }
    
    .fade-in {
        animation: fadeIn 1s ease-in-out;
    }
    
    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }

    /* Wishlist Animation */
    .wishlist-btn.active i {
        animation: heartBeat 0.3s ease-in-out;
    }

    .wishlist-btn.liked i {
        color: #ef4444;
    }

    @keyframes heartBeat {
        0% { transform: scale(1); }
        25% { transform: scale(1.3); }
        50% { transform: scale(0.9); }
        75% { transform: scale(1.1); }
        100% { transform: scale(1); }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // ============ SLIDER CODE ============
        // URLs des sacs couffins converties
        const sliderImages = [
            'https://iili.io/fowsJLP.md.jpg',
            'https://iili.io/fowQQ1t.md.jpg', 
            'https://iili.io/fowtrVp.md.jpg'
        ];
        
        let currentSlide = 0;
        const sliderElement = document.getElementById('slider-image');
        const dots = document.querySelectorAll('.slider-dot');
        const prevButton = document.getElementById('prev-slide');
        const nextButton = document.getElementById('next-slide');
        
        function changeSlide(direction = 1) {
            currentSlide = (currentSlide + direction + sliderImages.length) % sliderImages.length;
            updateSlider();
        }
        
        function updateSlider() {
            sliderElement.classList.remove('fade-in');
            void sliderElement.offsetWidth;
            sliderElement.classList.add('fade-in');
            sliderElement.src = sliderImages[currentSlide];
            
            dots.forEach((dot, index) => {
                dot.classList.toggle('active', index === currentSlide);
            });
        }
        
        prevButton.addEventListener('click', () => changeSlide(-1));
        nextButton.addEventListener('click', () => changeSlide(1));

        dots.forEach((dot, index) => {
            dot.addEventListener('click', () => {
                currentSlide = index;
                updateSlider();
            });
        });

        let slideInterval = setInterval(() => changeSlide(1), 6000);

        sliderElement.addEventListener('mouseenter', () => clearInterval(slideInterval));
        sliderElement.addEventListener('mouseleave', () => {
            slideInterval = setInterval(() => changeSlide(1), 6000);
        });

        // ============ WISHLIST CODE ============
        // Récupérer les favoris depuis localStorage
        let wishlist = JSON.parse(localStorage.getItem('wishlist')) || [];

        // Fonction pour mettre à jour l'affichage des boutons
        function updateWishlistButtons() {
            document.querySelectorAll('.wishlist-btn').forEach(btn => {
                const productId = btn.getAttribute('data-product-id');
                const icon = btn.querySelector('i');
                
                if (wishlist.includes(productId)) {
                    icon.classList.remove('far');
                    icon.classList.add('fas');
                    btn.classList.add('liked');
                } else {
                    icon.classList.remove('fas');
                    icon.classList.add('far');
                    btn.classList.remove('liked');
                }
            });
        }

        // Initialiser l'affichage au chargement
        updateWishlistButtons();

        // Gérer les clics sur les boutons wishlist
        document.querySelectorAll('.wishlist-btn').forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                
                const productId = this.getAttribute('data-product-id');
                const icon = this.querySelector('i');
                
                // Ajouter l'animation
                this.classList.add('active');
                setTimeout(() => this.classList.remove('active'), 300);
                
                // Toggle wishlist
                if (wishlist.includes(productId)) {
                    // Retirer des favoris
                    wishlist = wishlist.filter(id => id !== productId);
                    icon.classList.remove('fas');
                    icon.classList.add('far');
                    this.classList.remove('liked');
                    showNotification('Retiré des favoris', false);
                } else {
                    // Ajouter aux favoris
                    wishlist.push(productId);
                    icon.classList.remove('far');
                    icon.classList.add('fas');
                    this.classList.add('liked');
                    showNotification('Ajouté aux favoris', true);
                }
                
                // Sauvegarder dans localStorage
                localStorage.setItem('wishlist', JSON.stringify(wishlist));
            });
        });

        // Fonction pour afficher une notification
        function showNotification(message, isAdded) {
            // Supprimer l'ancienne notification si elle existe
            const oldNotif = document.querySelector('.wishlist-notification');
            if (oldNotif) oldNotif.remove();
            
            const notification = document.createElement('div');
            notification.className = 'wishlist-notification fixed top-20 right-4 bg-white shadow-lg rounded-lg px-6 py-3 flex items-center gap-3 z-50 transform translate-x-0 transition-all duration-300';
            notification.innerHTML = `
                <i class="fas fa-heart ${isAdded ? 'text-red-500' : 'text-gray-400'}"></i>
                <span class="text-sm font-medium text-gray-800">${message}</span>
            `;
            
            document.body.appendChild(notification);
            
            // Animation d'apparition
            setTimeout(() => {
                notification.style.transform = 'translateX(0)';
            }, 10);
            
            // Disparition après 3 secondes
            setTimeout(() => {
                notification.style.opacity = '0';
                notification.style.transform = 'translateX(100%)';
                setTimeout(() => notification.remove(), 300);
            }, 3000);
        }
    });
</script>
@endsection