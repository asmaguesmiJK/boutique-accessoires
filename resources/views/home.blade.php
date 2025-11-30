@extends('layouts.app')

@section('content')
<!-- Hero Section avec Slider d'Images -->
<div class="relative h-screen overflow-hidden">
    <!-- Slides -->
    <div id="slider" class="relative h-full">
        
        <!-- Slide 1 - Collection Exclusive (fond rose) -->
        <div class="slide absolute inset-0 transition-opacity duration-1000" style="background: linear-gradient(135deg, #FFE5E5 0%, #FFB6C1 100%);">
            <div class="relative z-10 flex items-center justify-center h-full">
                <div class="text-center max-w-4xl px-4">
                    <img src="{{ asset('storage/slider/slide1.jpg') }}" 
                         alt="Shopping" 
                         class="max-w-lg w-full mx-auto mb-8 drop-shadow-2xl rounded-lg object-contain h-96">
                    <h2 class="text-6xl font-light text-gray-800 mb-6">Collection Exclusive</h2>
                    <p class="text-xl text-gray-700 mb-8">Découvrez nos dernières tendances</p>
                    <a href="#" class="inline-block bg-pink-500 text-white px-12 py-4 text-lg font-semibold hover:bg-pink-600 transition-all duration-300 shadow-lg hover:shadow-2xl rounded-full">
                        <i class="fab fa-whatsapp mr-2"></i> Contactez-nous
                    </a>
                </div>
            </div>
        </div>

        <!-- Slide 2 - Mode Sophistiquée (sac et chaussures) -->
        <div class="slide absolute inset-0 transition-opacity duration-1000 opacity-0" style="background: linear-gradient(135deg, #2C3E50 0%, #475566 100%);">
            <div class="relative z-10 grid grid-cols-1 lg:grid-cols-2 h-full items-center max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 gap-12">
                <div class="order-2 lg:order-1 text-center lg:text-left">
                    <p class="text-accent text-sm tracking-[4px] uppercase mb-4 font-semibold">STYLE & ÉLÉGANCE</p>
                    <h2 class="text-5xl lg:text-6xl font-light text-white mb-6">Mode Sophistiquée</h2>
                    <p class="text-xl text-gray-300 mb-8">Des tenues qui reflètent votre personnalité</p>
                    <a href="{{ route('category.show', 'sacs') }}" class="inline-block bg-accent text-white px-10 py-4 text-sm font-semibold hover:bg-opacity-90 transition-all duration-300 uppercase tracking-widest shadow-lg">
                        Voir la Collection
                    </a>
                </div>
                <div class="order-1 lg:order-2 flex justify-center items-center">
                    <img src="{{ asset('storage/slider/slide2.jpg') }}" 
                         alt="Sac et chaussures élégants" 
                         class="w-full max-w-xl drop-shadow-2xl rounded-lg object-contain h-96">
                </div>
            </div>
        </div>

        <!-- Slide 3 - Collection Bijoux -->
        <div class="slide absolute inset-0 transition-opacity duration-1000 opacity-0" style="background: linear-gradient(135deg, #F8F8F8 0%, #E8E8E8 100%);">
            <div class="relative z-10 flex items-center justify-center h-full">
                <div class="text-center max-w-5xl px-4">
                    <img src="{{ asset('storage/slider/slide3.jpg') }}" 
                         alt="Bijoux" 
                         class="w-full max-w-2xl mx-auto mb-8 drop-shadow-2xl rounded-lg object-contain h-96">
                    <h2 class="text-6xl font-light text-gray-800 mb-6">Collection Bijoux</h2>
                    <p class="text-xl text-gray-700 mb-8">Des pièces uniques pour briller de mille feux</p>
                    <a href="{{ route('category.show', 'bijoux') }}" class="inline-block border-2 border-accent text-accent px-10 py-4 text-sm font-semibold hover:bg-accent hover:text-white transition-all duration-300 uppercase tracking-widest">
                        Explorer
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Navigation Arrows -->
    <button onclick="changeSlide(-1)" class="absolute left-4 md:left-8 top-1/2 transform -translate-y-1/2 z-20 text-white text-3xl md:text-5xl hover:text-accent transition-colors duration-300 bg-black bg-opacity-30 w-12 h-12 md:w-16 md:h-16 flex items-center justify-center rounded-full hover:bg-opacity-50">
        <i class="fas fa-chevron-left"></i>
    </button>
    <button onclick="changeSlide(1)" class="absolute right-4 md:right-8 top-1/2 transform -translate-y-1/2 z-20 text-white text-3xl md:text-5xl hover:text-accent transition-colors duration-300 bg-black bg-opacity-30 w-12 h-12 md:w-16 md:h-16 flex items-center justify-center rounded-full hover:bg-opacity-50">
        <i class="fas fa-chevron-right"></i>
    </button>

    <!-- Indicateurs (3 points) -->
    <div class="absolute bottom-8 left-1/2 transform -translate-x-1/2 z-20 flex gap-3">
        <button onclick="goToSlide(0)" class="indicator w-3 h-3 rounded-full bg-white bg-opacity-50 hover:bg-opacity-100 transition-all duration-300"></button>
        <button onclick="goToSlide(1)" class="indicator w-3 h-3 rounded-full bg-white bg-opacity-50 hover:bg-opacity-100 transition-all duration-300"></button>
        <button onclick="goToSlide(2)" class="indicator w-3 h-3 rounded-full bg-white bg-opacity-50 hover:bg-opacity-100 transition-all duration-300"></button>
    </div>
</div>

<!-- Section Collections -->
<div class="bg-cream py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-5xl font-light text-center text-gray-800 mb-16 tracking-[3px]">Collections</h2>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-20">
            <!-- Nos sacs à main -->
            <div class="relative group overflow-hidden shadow-lg hover:shadow-2xl transition-all duration-500 rounded-lg">
                <div class="relative h-96 bg-cover bg-center" style="background-image: url('https://images.unsplash.com/photo-1548036328-c9fa89d128fa?w=800');">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
                    <div class="absolute bottom-0 left-0 right-0 p-8 transform translate-y-4 group-hover:translate-y-0 transition-transform duration-300">
                        <p class="text-white text-xs tracking-[3px] uppercase mb-3">GALLERY</p>
                        <h3 class="text-white text-4xl font-light mb-6 tracking-wide">Nos sacs à main</h3>
                        <a href="{{ route('category.show', 'sacs') }}" class="inline-block bg-white/20 backdrop-blur-sm text-white px-8 py-3 tracking-[2px] text-xs uppercase hover:bg-white hover:text-gray-800 transition-all duration-300 font-semibold">
                            CATALOGUE
                        </a>
                    </div>
                </div>
            </div>

            <!-- Nos boîtes à bijoux -->
            <div class="relative group overflow-hidden shadow-lg hover:shadow-2xl transition-all duration-500 rounded-lg">
                <div class="relative h-96 bg-cover bg-center" style="background-image: url('https://images.unsplash.com/photo-1515562141207-7a88fb7ce338?w=800');">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
                    <div class="absolute bottom-0 left-0 right-0 p-8 transform translate-y-4 group-hover:translate-y-0 transition-transform duration-300">
                        <p class="text-white text-xs tracking-[3px] uppercase mb-3">GALLERY</p>
                        <h3 class="text-white text-4xl font-light mb-6 tracking-wide">Nos boîtes à bijoux</h3>
                        <a href="{{ route('category.show', 'boite-a-bijoux') }}" class="inline-block bg-white/20 backdrop-blur-sm text-white px-8 py-3 tracking-[2px] text-xs uppercase hover:bg-white hover:text-gray-800 transition-all duration-300 font-semibold">
                            CATALOGUE
                        </a>
                    </div>
                </div>
            </div>

            <!-- Nos sacs soirée -->
            <div class="relative group overflow-hidden shadow-lg hover:shadow-2xl transition-all duration-500 rounded-lg">
                <div class="relative h-96 bg-cover bg-center" style="background-image: url('https://images.unsplash.com/photo-1566150905458-1bf1fc113f0d?w=800');">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
                    <div class="absolute bottom-0 left-0 right-0 p-8 transform translate-y-4 group-hover:translate-y-0 transition-transform duration-300">
                        <p class="text-white text-xs tracking-[3px] uppercase mb-3">GALLERY</p>
                        <h3 class="text-white text-4xl font-light mb-6 tracking-wide">Nos sacs soirée</h3>
                        <a href="{{ route('category.show', 'sacs') }}" class="inline-block bg-white/20 backdrop-blur-sm text-white px-8 py-3 tracking-[2px] text-xs uppercase hover:bg-white hover:text-gray-800 transition-all duration-300 font-semibold">
                            CATALOGUE
                        </a>
                    </div>
                </div>
            </div>

            <!-- Nos bijoux -->
            <div class="relative group overflow-hidden shadow-lg hover:shadow-2xl transition-all duration-500 rounded-lg">
                <div class="relative h-96 bg-cover bg-center" style="background-image: url('https://images.unsplash.com/photo-1535632066927-ab7c9ab60908?w=800');">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
                    <div class="absolute bottom-0 left-0 right-0 p-8 transform translate-y-4 group-hover:translate-y-0 transition-transform duration-300">
                        <p class="text-white text-xs tracking-[3px] uppercase mb-3">GALLERY</p>
                        <h3 class="text-white text-4xl font-light mb-6 tracking-wide">Nos bijoux</h3>
                        <a href="{{ route('category.show', 'bijoux') }}" class="inline-block bg-white/20 backdrop-blur-sm text-white px-8 py-3 tracking-[2px] text-xs uppercase hover:bg-white hover:text-gray-800 transition-all duration-300 font-semibold">
                            CATALOGUE
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Section Produits -->
<div class="bg-white py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- En-tête avec navigation -->
        <div class="flex items-center justify-between mb-12">
            <button class="text-gray-400 hover:text-primary text-3xl transition-colors duration-300">
                <i class="fas fa-chevron-left"></i>
            </button>
            <div class="text-center">
                <h2 class="text-4xl font-light text-gray-800 mb-2 tracking-[3px]">Nos  Produits</h2>
                <a href="{{ route('category.show', 'sacs') }}" class="text-secondary text-sm tracking-[2px] uppercase hover:text-primary transition-colors duration-300">TOUS</a>
            </div>
            <button class="text-gray-400 hover:text-primary text-3xl transition-colors duration-300">
                <i class="fas fa-chevron-right"></i>
            </button>
        </div>

        <!-- Grille de produits -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($products as $product)
            <div class="group bg-white overflow-hidden shadow-sm hover:shadow-2xl transition-all duration-500 hover:-translate-y-2 rounded-lg">
                <div class="relative overflow-hidden">
                    @if($product->discount_percentage > 0)
                    <div class="absolute top-3 left-3 bg-red-600 text-white text-xs font-bold px-3 py-1 z-10 rounded">
                        -{{ number_format($product->discount_percentage * 100, 0) }}%
                    </div>
                    @endif
                    
                    @if($product->image)
                    <img src="{{ asset('storage/' . $product->image) }}" 
                         class="w-full h-80 object-cover transition-transform duration-700 group-hover:scale-110" 
                         alt="{{ $product->name }}">
                    @else
                    <div class="w-full h-80 bg-gray-100 flex items-center justify-center">
                        <i class="fas fa-image text-gray-300 text-6xl"></i>
                    </div>
                    @endif
                </div>
                
                <div class="p-6">
                    <h5 class="text-lg text-gray-800 mb-3 tracking-wide font-normal">
                        {{ $product->name }}
                    </h5>
                    
                    <div class="mb-4">
                        @if($product->discount_percentage > 0)
                        <div class="flex items-center gap-2 flex-wrap">
                            <span class="text-xl font-semibold text-primary">
                                {{ number_format($product->final_price, 3) }} DT
                            </span>
                            <span class="text-sm text-gray-400 line-through">
                                {{ number_format($product->price, 3) }} DT
                            </span>
                            <span class="bg-red-100 text-red-600 text-xs px-2 py-0.5 font-semibold rounded">
                                Offre
                            </span>
                        </div>
                        @else
                        <span class="text-xl font-semibold text-primary">
                            {{ number_format($product->price, 3) }} DT
                        </span>
                        @endif
                    </div>
                    
                    @if(isset($product->reviews_count) && $product->reviews_count > 0)
                    <div class="flex items-center mb-4">
                        <div class="flex text-yellow-400 text-sm">
                            @for($i = 0; $i < 5; $i++)
                                @if(isset($product->average_rating) && $i < $product->average_rating)
                                    <i class="fas fa-star"></i>
                                @else
                                    <i class="far fa-star"></i>
                                @endif
                            @endfor
                        </div>
                        <span class="text-gray-500 text-xs ml-2">{{ $product->reviews_count }} avis</span>
                    </div>
                    @endif
                    
                    <a href="{{ route('products.show', $product->id) }}" 
                       class="block w-full text-center border-2 border-primary text-primary px-4 py-2.5 text-xs tracking-[2px] font-semibold hover:bg-primary hover:text-white transition-all duration-300 uppercase rounded">
                        Voir le produit
                    </a>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>

<!-- Section Avantages -->
<div class="bg-cream py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8 text-center">
            <div class="group">
                <div class="mb-4">
                    <i class="fas fa-shipping-fast text-5xl text-secondary group-hover:text-primary transition-colors duration-300"></i>
                </div>
                <h5 class="text-lg font-semibold text-gray-800 mb-2 tracking-wide">Livraison rapide</h5>
                <p class="text-gray-600 text-sm">Expédition sous 24-48h</p>
            </div>
            
            <div class="group">
                <div class="mb-4">
                    <i class="fas fa-star text-5xl text-secondary group-hover:text-primary transition-colors duration-300"></i>
                </div>
                <h5 class="text-lg font-semibold text-gray-800 mb-2 tracking-wide">New styles</h5>
                <p class="text-gray-600 text-sm">Collections mises à jour</p>
            </div>
            
            <div class="group">
                <div class="mb-4">
                    <i class="fas fa-gem text-5xl text-secondary group-hover:text-primary transition-colors duration-300"></i>
                </div>
                <h5 class="text-lg font-semibold text-gray-800 mb-2 tracking-wide">Qualité premium</h5>
                <p class="text-gray-600 text-sm">Satisfaction garantie</p>
            </div>
            
            <div class="group">
                <div class="mb-4">
                    <i class="fas fa-undo text-5xl text-secondary group-hover:text-primary transition-colors duration-300"></i>
                </div>
                <h5 class="text-lg font-semibold text-gray-800 mb-2 tracking-wide">Satisfait ou remboursé</h5>
                <p class="text-gray-600 text-sm">Retour sous 14 jours</p>
            </div>
        </div>
    </div>
</div>

<script>
// Slider Script
let currentSlide = 0;
const slides = document.querySelectorAll('.slide');
const indicators = document.querySelectorAll('.indicator');
const totalSlides = slides.length;

function showSlide(n) {
    slides.forEach(slide => slide.style.opacity = '0');
    indicators.forEach(indicator => indicator.classList.remove('bg-opacity-100'));
    
    currentSlide = (n + totalSlides) % totalSlides;
    slides[currentSlide].style.opacity = '1';
    indicators[currentSlide].classList.add('bg-opacity-100');
}

function changeSlide(direction) {
    showSlide(currentSlide + direction);
}

function goToSlide(n) {
    showSlide(n);
}

// Auto-play toutes les 5 secondes
setInterval(() => {
    changeSlide(1);
}, 5000);

// Initialiser le premier slide
showSlide(0);

// Animation au scroll
document.addEventListener('DOMContentLoaded', function() {
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -100px 0px'
    };

    const observer = new IntersectionObserver(function(entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('animate-fadeInUp');
            }
        });
    }, observerOptions);

    document.querySelectorAll('.group').forEach(el => {
        observer.observe(el);
    });
});
</script>
@endsection