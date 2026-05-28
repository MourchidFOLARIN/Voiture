<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'VSP Market — Référence Voiture Sans Permis')</title>
    
    <!-- Meta Descriptions for SEO -->
    <meta name="description" content="@yield('meta_description', 'Achetez ou réservez votre voiture sans permis neuve ou d\'occasion sur VSP Market. Concessionnaire VSP Premium d\'Aixam, Ligier, Chatenet, Citroën.')">

    <!-- Fonts (Google Fonts Outfit & Inter) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Outfit:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    <!-- FontAwesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Tailwind CSS (Vite build) -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Alpine.js (bundled with Vite or via CDN for instant fallback) -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <!-- Custom CSS variables and styles -->
    <style>
        :root {
            --color-navy-50: #f0f4f8;
            --color-navy-100: #dbe4ef;
            --color-navy-850: #101c2c;
            --color-navy-900: #0f172a;
            --color-navy-950: #090d16;
            --color-accent: #f97316; /* elegant vibrant orange */
        }
        
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8fafc;
            color: #1e293b;
        }
        
        .font-outfit {
            font-family: 'Outfit', sans-serif;
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.4);
        }

        .glass-card-dark {
            background: rgba(15, 23, 42, 0.85);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.08);
        }

        /* custom scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }
        ::-webkit-scrollbar-track {
            background: #f1f5f9;
        }
        ::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 4px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }
    </style>
</head>
<body class="antialiased min-h-screen flex flex-col">
    <!-- Premium Header / Sticky Navbar -->
    <header class="sticky top-0 z-50 bg-white/90 backdrop-blur-md border-b border-slate-100 shadow-sm transition-all" x-data="{ openMobileMenu: false, openProfileDropdown: false }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <!-- Logo -->
                <div class="flex-shrink-0 flex items-center">
                    <a href="{{ route('home') }}" class="flex items-center gap-2 group">
                        <div class="h-10 w-10 bg-gradient-to-tr from-blue-700 to-blue-500 rounded-xl flex items-center justify-center text-white shadow-md shadow-blue-500/20 group-hover:scale-105 transition-transform">
                            <i class="fa-solid fa-car-side"></i>
                        </div>
                        <span class="font-outfit font-extrabold text-2xl tracking-tight text-slate-900 group-hover:text-blue-600 transition-colors">
                            VSP <span class="text-blue-600">Market</span>
                        </span>
                    </a>
                </div>

                <!-- Navigation Links (Desktop) -->
                <nav class="hidden md:flex space-x-1 font-semibold text-sm text-slate-600">
                    <a href="{{ route('home') }}" class="px-4 py-2 rounded-xl hover:bg-slate-50 hover:text-blue-600 transition-all {{ request()->routeIs('home') ? 'bg-blue-50/50 text-blue-600' : '' }}">Accueil</a>
                    <a href="{{ route('catalogue.index') }}" class="px-4 py-2 rounded-xl hover:bg-slate-50 hover:text-blue-600 transition-all {{ request()->routeIs('catalogue.*') ? 'bg-blue-50/50 text-blue-600' : '' }}">Catalogue</a>
                    <a href="{{ route('compare.index') }}" class="px-4 py-2 rounded-xl hover:bg-slate-50 hover:text-blue-600 transition-all {{ request()->routeIs('compare.*') ? 'bg-blue-50/50 text-blue-600' : '' }}">
                        Comparateur
                        @if(session()->has('compare') && count(session('compare')) > 0)
                            <span class="bg-blue-600 text-white text-xxs px-1.5 py-0.5 rounded-full ml-1">{{ count(session('compare')) }}</span>
                        @endif
                    </a>
                    <a href="{{ route('blog.index') }}" class="px-4 py-2 rounded-xl hover:bg-slate-50 hover:text-blue-600 transition-all {{ request()->routeIs('blog.*') ? 'bg-blue-50/50 text-blue-600' : '' }}">Blog Actu</a>
                    <a href="{{ route('contact.show') }}" class="px-4 py-2 rounded-xl hover:bg-slate-50 hover:text-blue-600 transition-all {{ request()->routeIs('contact.show') ? 'bg-blue-50/50 text-blue-600' : '' }}">Contact & Essai</a>
                    <a href="{{ route('about') }}" class="px-4 py-2 rounded-xl hover:bg-slate-50 hover:text-blue-600 transition-all {{ request()->routeIs('about') ? 'bg-blue-50/50 text-blue-600' : '' }}">À propos</a>
                </nav>

                <!-- Actions and Account -->
                <div class="hidden md:flex items-center gap-4">
                    <!-- Cart -->
                    <a href="{{ route('cart.index') }}" class="relative p-2.5 bg-slate-50 hover:bg-slate-100 text-slate-600 rounded-xl transition-all group">
                        <i class="fa-solid fa-basket-shopping text-lg group-hover:scale-105 transition-transform"></i>
                        @if(session()->has('cart') && !empty(session('cart')))
                            <span class="absolute -top-1.5 -right-1.5 bg-rose-600 text-white font-black text-3xs h-5 w-5 rounded-full flex items-center justify-center border border-white">1</span>
                        @endif
                    </a>

                    <!-- User Account -->
                    @auth
                        <div class="relative">
                            <button @click="openProfileDropdown = !openProfileDropdown" @click.away="openProfileDropdown = false" class="flex items-center gap-2 bg-slate-900 text-white hover:bg-slate-800 font-bold px-5 py-3 rounded-xl transition-all shadow-sm">
                                <i class="fa-solid fa-user-circle text-lg"></i>
                                <span class="max-w-[120px] truncate text-sm">{{ Auth::user()->name }}</span>
                                <i class="fa-solid fa-chevron-down text-xxs transition-transform duration-300" :class="openProfileDropdown ? 'rotate-180' : ''"></i>
                            </button>
                            
                            <!-- Dropdown Menu -->
                            <div x-show="openProfileDropdown" x-transition:enter="transition ease-out duration-150" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100" x-transition:leave="transition ease-in duration-100" x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95" class="absolute right-0 mt-2 w-52 bg-white rounded-2xl border border-slate-100 shadow-xl py-2 z-50" style="display: none;">
                                @if(Auth::user()->isAdmin())
                                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-4 py-3 text-sm font-bold text-blue-600 hover:bg-slate-50">
                                        <i class="fa-solid fa-screwdriver-wrench"></i> Panel Concessionnaire
                                    </a>
                                    <hr class="border-slate-100">
                                @endif
                                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-4 py-3 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                                    <i class="fa-solid fa-chart-line"></i> Mon Espace VSP
                                </a>
                                <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 px-4 py-3 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                                    <i class="fa-solid fa-user-gear"></i> Paramètres Profil
                                </a>
                                <hr class="border-slate-100">
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="w-full text-left flex items-center gap-3 px-4 py-3 text-sm font-bold text-rose-600 hover:bg-rose-50">
                                        <i class="fa-solid fa-right-from-bracket"></i> Déconnexion
                                    </button>
                                </form>
                            </div>
                        </div>
                    @else
                        <div class="flex items-center gap-2">
                            <a href="{{ route('login') }}" class="text-slate-700 hover:text-blue-600 font-bold text-sm px-4 py-2.5 rounded-xl transition-all">Connexion</a>
                            <a href="{{ route('register') }}" class="bg-gradient-to-r from-blue-600 to-blue-500 hover:from-blue-500 hover:to-blue-600 text-white font-bold text-sm px-5 py-3 rounded-xl shadow-md transition-all">S'inscrire</a>
                        </div>
                    @endauth
                </div>

                <!-- Hamburger Button (Mobile) -->
                <div class="md:hidden flex items-center gap-3">
                    <!-- Cart mobile -->
                    <a href="{{ route('cart.index') }}" class="relative p-2 bg-slate-50 hover:bg-slate-100 text-slate-600 rounded-xl transition-all">
                        <i class="fa-solid fa-basket-shopping text-lg"></i>
                        @if(session()->has('cart') && !empty(session('cart')))
                            <span class="absolute -top-1 -right-1 bg-rose-600 text-white font-black text-4xs h-4 w-4 rounded-full flex items-center justify-center border border-white">1</span>
                        @endif
                    </a>
                    
                    <button @click="openMobileMenu = !openMobileMenu" class="p-2 bg-slate-50 hover:bg-slate-100 text-slate-700 rounded-xl focus:outline-none transition-colors">
                        <i class="fa-solid fa-bars text-xl" x-show="!openMobileMenu"></i>
                        <i class="fa-solid fa-xmark text-xl" x-show="openMobileMenu" style="display: none;"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Navigation Menu -->
        <div x-show="openMobileMenu" x-transition class="md:hidden border-t border-slate-100 bg-white" style="display: none;">
            <div class="px-4 py-4 space-y-2 font-semibold text-slate-600">
                <a href="{{ route('home') }}" class="block px-4 py-2.5 rounded-xl hover:bg-slate-50 hover:text-blue-600 {{ request()->routeIs('home') ? 'bg-blue-50 text-blue-600' : '' }}">Accueil</a>
                <a href="{{ route('catalogue.index') }}" class="block px-4 py-2.5 rounded-xl hover:bg-slate-50 hover:text-blue-600 {{ request()->routeIs('catalogue.*') ? 'bg-blue-50 text-blue-600' : '' }}">Catalogue</a>
                <a href="{{ route('compare.index') }}" class="block px-4 py-2.5 rounded-xl hover:bg-slate-50 hover:text-blue-600 {{ request()->routeIs('compare.*') ? 'bg-blue-50 text-blue-600' : '' }}">
                    Comparateur
                    @if(session()->has('compare') && count(session('compare')) > 0)
                        <span class="bg-blue-600 text-white text-xxs px-2 py-0.5 rounded-full ml-1">{{ count(session('compare')) }}</span>
                    @endif
                </a>
                <a href="{{ route('blog.index') }}" class="block px-4 py-2.5 rounded-xl hover:bg-slate-50 hover:text-blue-600 {{ request()->routeIs('blog.*') ? 'bg-blue-50 text-blue-600' : '' }}">Blog Actu</a>
                <a href="{{ route('contact.show') }}" class="block px-4 py-2.5 rounded-xl hover:bg-slate-50 hover:text-blue-600 {{ request()->routeIs('contact.show') ? 'bg-blue-50 text-blue-600' : '' }}">Contact & Essai</a>
                <a href="{{ route('about') }}" class="block px-4 py-2.5 rounded-xl hover:bg-slate-50 hover:text-blue-600 {{ request()->routeIs('about') ? 'bg-blue-50 text-blue-600' : '' }}">À propos</a>
                <hr class="border-slate-100 my-2">
                @auth
                    @if(Auth::user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="block px-4 py-2.5 rounded-xl font-bold text-blue-600 hover:bg-slate-50">
                            <i class="fa-solid fa-screwdriver-wrench mr-2"></i> Panel Concessionnaire
                        </a>
                    @endif
                    <a href="{{ route('dashboard') }}" class="block px-4 py-2.5 rounded-xl hover:bg-slate-50 hover:text-blue-600">
                        <i class="fa-solid fa-chart-line mr-2"></i> Mon Espace VSP
                    </a>
                    <a href="{{ route('profile.edit') }}" class="block px-4 py-2.5 rounded-xl hover:bg-slate-50 hover:text-blue-600">
                        <i class="fa-solid fa-user-gear mr-2"></i> Paramètres Profil
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full text-left block px-4 py-2.5 rounded-xl font-bold text-rose-600 hover:bg-rose-50">
                            <i class="fa-solid fa-right-from-bracket mr-2"></i> Déconnexion
                        </button>
                    </form>
                @else
                    <div class="grid grid-cols-2 gap-2 pt-2">
                        <a href="{{ route('login') }}" class="block text-center font-bold text-sm px-4 py-3 rounded-xl border border-slate-200 hover:bg-slate-50 text-slate-700">Connexion</a>
                        <a href="{{ route('register') }}" class="block text-center bg-blue-600 hover:bg-blue-700 text-white font-bold text-sm px-4 py-3 rounded-xl">S'inscrire</a>
                    </div>
                @endauth
            </div>
        </div>
    </header>

    <!-- Success and Error Alerts -->
    @if(session()->has('success') || session()->has('error') || session()->has('info'))
        <div class="max-w-4xl mx-auto px-4 sm:px-6 mt-6 w-full">
            @if(session()->has('success'))
                <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-2xl p-4 flex items-center gap-3 shadow-sm animate-fade-in">
                    <i class="fa-solid fa-circle-check text-emerald-500 text-xl flex-shrink-0"></i>
                    <p class="text-sm font-semibold">{{ session('success') }}</p>
                </div>
            @endif
            @if(session()->has('error'))
                <div class="bg-rose-50 border border-rose-200 text-rose-800 rounded-2xl p-4 flex items-center gap-3 shadow-sm animate-fade-in">
                    <i class="fa-solid fa-circle-exclamation text-rose-500 text-xl flex-shrink-0"></i>
                    <p class="text-sm font-semibold">{{ session('error') }}</p>
                </div>
            @endif
            @if(session()->has('info'))
                <div class="bg-blue-50 border border-blue-200 text-blue-800 rounded-2xl p-4 flex items-center gap-3 shadow-sm animate-fade-in">
                    <i class="fa-solid fa-circle-info text-blue-500 text-xl flex-shrink-0"></i>
                    <p class="text-sm font-semibold">{{ session('info') }}</p>
                </div>
            @endif
        </div>
    @endif

    <!-- Main Content Slot / Yield -->
    <main class="flex-grow">
        @yield('content')
        {{ $slot ?? '' }}
    </main>

    <!-- Premium Footer -->
    <footer class="bg-slate-900 text-white border-t border-slate-800 pt-16 pb-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-12 mb-12">
                <!-- Concession Info -->
                <div>
                    <a href="{{ route('home') }}" class="flex items-center gap-2 mb-6">
                        <div class="h-10 w-10 bg-gradient-to-tr from-blue-700 to-blue-500 rounded-xl flex items-center justify-center text-white">
                            <i class="fa-solid fa-car-side"></i>
                        </div>
                        <span class="font-outfit font-extrabold text-2xl tracking-tight">
                            VSP <span class="text-blue-500">Market</span>
                        </span>
                    </a>
                    <p class="text-slate-400 text-sm font-light leading-relaxed mb-6">
                        Votre concessionnaire haut de gamme national spécialisé en voitures sans permis neuves et d'occasion. Sécurité, mobilité et services premium.
                    </p>
                    <div class="flex gap-4">
                        <a href="#" class="h-10 w-10 bg-slate-800 hover:bg-blue-600 rounded-full flex items-center justify-center transition-colors text-slate-300 hover:text-white"><i class="fa-brands fa-facebook-f"></i></a>
                        <a href="#" class="h-10 w-10 bg-slate-800 hover:bg-blue-400 rounded-full flex items-center justify-center transition-colors text-slate-300 hover:text-white"><i class="fa-brands fa-twitter"></i></a>
                        <a href="#" class="h-10 w-10 bg-slate-800 hover:bg-pink-600 rounded-full flex items-center justify-center transition-colors text-slate-300 hover:text-white"><i class="fa-brands fa-instagram"></i></a>
                        <a href="#" class="h-10 w-10 bg-slate-800 hover:bg-blue-700 rounded-full flex items-center justify-center transition-colors text-slate-300 hover:text-white"><i class="fa-brands fa-linkedin-in"></i></a>
                    </div>
                </div>

                <!-- Navigation Links -->
                <div>
                    <h3 class="font-outfit font-bold text-lg mb-6 uppercase tracking-wider text-slate-200">Navigation</h3>
                    <ul class="space-y-3 font-semibold text-sm text-slate-400">
                        <li><a href="{{ route('home') }}" class="hover:text-blue-400 transition-colors">Accueil</a></li>
                        <li><a href="{{ route('catalogue.index') }}" class="hover:text-blue-400 transition-colors">Catalogue Véhicules</a></li>
                        <li><a href="{{ route('compare.index') }}" class="hover:text-blue-400 transition-colors">Comparateur</a></li>
                        <li><a href="{{ route('blog.index') }}" class="hover:text-blue-400 transition-colors">Blog Actualités</a></li>
                        <li><a href="{{ route('contact.show') }}" class="hover:text-blue-400 transition-colors">Contact & Réservations</a></li>
                    </ul>
                </div>

                <!-- Assistance / FAQ -->
                <div>
                    <h3 class="font-outfit font-bold text-lg mb-6 uppercase tracking-wider text-slate-200">Aide & Services</h3>
                    <ul class="space-y-3 font-semibold text-sm text-slate-400">
                        <li><a href="{{ route('faq') }}" class="hover:text-blue-400 transition-colors">Questions Fréquentes (FAQ)</a></li>
                        <li><a href="{{ route('about') }}" class="hover:text-blue-400 transition-colors">Qui sommes-nous ?</a></li>
                        <li><a href="{{ route('contact.show') }}?type=essai" class="hover:text-blue-400 transition-colors">Réserver un Essai</a></li>
                        <li><a href="{{ route('cgv') }}" class="hover:text-blue-400 transition-colors">Conditions Générales de Vente</a></li>
                        <li><a href="{{ route('privacy') }}" class="hover:text-blue-400 transition-colors">Politique de Confidentialité</a></li>
                    </ul>
                </div>

                <!-- Concession Coordinates -->
                <div>
                    <h3 class="font-outfit font-bold text-lg mb-6 uppercase tracking-wider text-slate-200">Contact Concession</h3>
                    <ul class="space-y-4 text-sm font-light text-slate-400">
                        <li class="flex gap-3">
                            <i class="fa-solid fa-map-pin text-blue-500 text-lg mt-0.5"></i>
                            <span>15 Avenue de l'Automobile, 69002 Lyon, France</span>
                        </li>
                        <li class="flex gap-3">
                            <i class="fa-solid fa-phone text-blue-500 text-lg"></i>
                            <span class="font-semibold text-slate-300">04 72 80 90 00</span>
                        </li>
                        <li class="flex gap-3">
                            <i class="fa-solid fa-envelope text-blue-500 text-lg"></i>
                            <span class="hover:text-blue-400 transition-colors font-semibold">contact@vspmarket.com</span>
                        </li>
                        <li class="flex gap-3">
                            <i class="fa-solid fa-clock text-blue-500 text-lg"></i>
                            <span>Lun - Sam : 9:00 - 19:00</span>
                        </li>
                    </ul>
                </div>
            </div>

            <hr class="border-slate-800 my-8">

            <div class="flex flex-col md:flex-row justify-between items-center gap-4 text-xs font-semibold text-slate-500">
                <p>&copy; {{ date('Y') }} VSP Market. Tous droits réservés.</p>
                <div class="flex gap-6">
                    <a href="{{ route('cgv') }}" class="hover:text-slate-400 transition-colors">CGV</a>
                    <a href="{{ route('privacy') }}" class="hover:text-slate-400 transition-colors">Confidentialité</a>
                    <a href="{{ route('faq') }}" class="hover:text-slate-400 transition-colors">FAQ</a>
                </div>
            </div>
        </div>
    </footer>
</body>
</html>
