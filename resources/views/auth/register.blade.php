@extends('layouts.app')

@section('content')
<div class="min-h-screen relative overflow-hidden flex items-center justify-center p-4" style="background: linear-gradient(135deg, #d4c5a9 0%, #f5e6d3 50%, #e8d4b8 100%);">
    
    <!-- Animated spheres background -->
    <div class="absolute inset-0 overflow-hidden pointer-events-none">
        <!-- Large sphere top left -->
        <div class="absolute w-80 h-80 rounded-full opacity-80 blur-3xl animate-float-slow" 
             style="background: radial-gradient(circle at 30% 30%, #ffd966 0%, #ffb347 50%, #ff9933 100%); 
                    top: -10%; left: 5%; animation-delay: 0s;"></div>
        
        <!-- Medium sphere top right -->
        <div class="absolute w-32 h-32 rounded-full opacity-70 blur-2xl animate-float" 
             style="background: radial-gradient(circle at 30% 30%, #ffe680 0%, #ffc966 50%, #ffb347 100%); 
                    top: 5%; right: 15%; animation-delay: 1s;"></div>
        
        <!-- Medium sphere middle right -->
        <div class="absolute w-48 h-48 rounded-full opacity-75 blur-3xl animate-float-slow" 
             style="background: radial-gradient(circle at 30% 30%, #fff9b3 0%, #ffe680 50%, #ffd966 100%); 
                    top: 30%; right: 5%; animation-delay: 2s;"></div>
        
        <!-- Small sphere middle right -->
        <div class="absolute w-16 h-16 rounded-full opacity-60 blur-xl animate-float" 
             style="background: radial-gradient(circle at 30% 30%, #ffffcc 0%, #fff9b3 50%, #ffe680 100%); 
                    top: 35%; right: 20%; animation-delay: 3s;"></div>
        
        <!-- Large sphere bottom left -->
        <div class="absolute w-64 h-64 rounded-full opacity-70 blur-3xl animate-float-slow" 
             style="background: radial-gradient(circle at 30% 30%, #ffc966 0%, #ffb347 50%, #ff9933 100%); 
                    bottom: -5%; left: -5%; animation-delay: 1.5s;"></div>
        
        <!-- Large sphere bottom right -->
        <div class="absolute w-96 h-96 rounded-full opacity-80 blur-3xl animate-float" 
             style="background: radial-gradient(circle at 30% 30%, #ffe680 0%, #ffd966 50%, #ffc966 100%); 
                    bottom: -15%; right: -10%; animation-delay: 2.5s;"></div>
        
        <!-- Medium sphere middle left -->
        <div class="absolute w-40 h-40 rounded-full opacity-65 blur-2xl animate-float-slow" 
             style="background: radial-gradient(circle at 30% 30%, #ffd966 0%, #ffb347 50%, #ff9933 100%); 
                    top: 50%; left: 8%; animation-delay: 0.5s;"></div>
    </div>

    <!-- Glassmorphism register card -->
    <div class="relative z-10 w-full max-w-md">
        <div class="backdrop-blur-xl bg-white/20 rounded-3xl p-8 shadow-2xl border border-white/30">
            
            <!-- Title -->
            <h2 class="text-4xl font-bold text-white text-center mb-8 tracking-wide">Register</h2>
            
            <!-- Register Form -->
            <form method="POST" action="{{ route('register') }}" class="space-y-5">
                @csrf
                
                <!-- Name Input -->
                <div>
                    <input id="name" 
                           type="text" 
                           name="name" 
                           value="{{ old('name') }}" 
                           required 
                           autocomplete="name" 
                           autofocus
                           placeholder="Name"
                           class="w-full px-5 py-3 bg-white/90 backdrop-blur-sm border-0 rounded-lg text-gray-700 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-orange-300 transition-all @error('name') ring-2 ring-red-400 @enderror">
                    @error('name')
                        <span class="text-xs text-red-200 mt-1 block">{{ $message }}</span>
                    @enderror
                </div>
                
                <!-- Email Input -->
                <div>
                    <input id="email" 
                           type="email" 
                           name="email" 
                           value="{{ old('email') }}" 
                           required 
                           autocomplete="email"
                           placeholder="Email"
                           class="w-full px-5 py-3 bg-white/90 backdrop-blur-sm border-0 rounded-lg text-gray-700 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-orange-300 transition-all @error('email') ring-2 ring-red-400 @enderror">
                    @error('email')
                        <span class="text-xs text-red-200 mt-1 block">{{ $message }}</span>
                    @enderror
                </div>
                
                <!-- Password Input -->
                <div>
                    <input id="password" 
                           type="password" 
                           name="password" 
                           required 
                           autocomplete="new-password"
                           placeholder="Password"
                           class="w-full px-5 py-3 bg-white/90 backdrop-blur-sm border-0 rounded-lg text-gray-700 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-orange-300 transition-all @error('password') ring-2 ring-red-400 @enderror">
                    @error('password')
                        <span class="text-xs text-red-200 mt-1 block">{{ $message }}</span>
                    @enderror
                </div>
                
                <!-- Confirm Password Input -->
                <div>
                    <input id="password-confirm" 
                           type="password" 
                           name="password_confirmation" 
                           required 
                           autocomplete="new-password"
                           placeholder="Confirm Password"
                           class="w-full px-5 py-3 bg-white/90 backdrop-blur-sm border-0 rounded-lg text-gray-700 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-orange-300 transition-all">
                </div>
                
                <!-- Register Button -->
                <div>
                    <button type="submit" 
                            class="w-full py-3 px-6 bg-white/90 backdrop-blur-sm text-orange-400 font-semibold rounded-lg hover:bg-white hover:shadow-lg transform hover:-translate-y-0.5 transition-all duration-200">
                        Register
                    </button>
                </div>
                
                <!-- Login Link -->
                <div class="text-center pt-2">
                    <p class="text-sm text-white/80">
                        Already have an account? 
                        <a href="{{ route('login') }}" 
                           class="text-white font-semibold hover:underline">
                            Login
                        </a>
                    </p>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    @keyframes float {
        0%, 100% {
            transform: translateY(0) translateX(0) scale(1);
        }
        33% {
            transform: translateY(-20px) translateX(10px) scale(1.05);
        }
        66% {
            transform: translateY(10px) translateX(-10px) scale(0.95);
        }
    }

    @keyframes float-slow {
        0%, 100% {
            transform: translateY(0) translateX(0) scale(1);
        }
        50% {
            transform: translateY(-30px) translateX(15px) scale(1.08);
        }
    }

    .animate-float {
        animation: float 8s ease-in-out infinite;
    }

    .animate-float-slow {
        animation: float-slow 12s ease-in-out infinite;
    }
</style>
@endsection