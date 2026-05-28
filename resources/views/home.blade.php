@extends('layouts.app')

@section('title', 'VSP Market — Votre concession VSP de référence')

@section('content')
<!-- Hero Slider & Promotional Area -->
<section class="relative bg-navy-950 text-white overflow-hidden py-24 sm:py-32" x-data="{ currentSlide: 0, slides: [
    {
        title: 'L\'expérience ultime du Sans Permis',
        subtitle: 'Découvrez la nouvelle Ligier JS60 Sport Ultimate. Design agressif, confort haut de gamme et motorisation DCI de pointe.',
        image: 'https://images.unsplash.com/photo-1617788138017-80ad40651399?auto=format&fit=crop&q=80&w=1200',
        badge: 'Nouveauté 2026',
        link: '/catalogue?brand_id=1'
    },
    {
        title: 'Roulez 100% Électrique dès 14 Ans',
        subtitle: 'Citroën Ami & Aixam e-City : le futur de la mobilité urbaine accessible sans permis de conduire.',
        image: 'https://images.unsplash.com/photo-1563720223185-11003d516935?auto=format&fit=crop&q=80&w=1200',
        badge: 'Écologique & Citadin',
        link: '/catalogue?fuel_type=electrique'
    }
] }" x-init="setInterval(() => { currentSlide = (currentSlide + 1) % slides.length }, 8000)">
    <!-- Background overlay gradients -->
    <div class="absolute inset-0 z-0 bg-cover bg-center transition-all duration-1000 ease-in-out" :style="'background-image: linear-gradient(to right, rgba(15, 23, 42, 0.95), rgba(15, 23, 42, 0.4)), url(' + slides[currentSlide].image + ')'"></div>
    <div class="absolute inset-0 bg-gradient-to-t from-navy-950 via-transparent to-transparent z-0"></div>

    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-2xl">
            <!-- Slide Badge -->
            <span class="inline-flex items-center gap-1.5 bg-accent-500 text-white font-semibold text-xs uppercase px-3 py-1 rounded-full tracking-wider mb-6 animate-pulse" x-text="slides[currentSlide].badge"></span>
            
            <!-- Slide Title -->
            <h1 class="font-outfit font-extrabold text-4xl sm:text-6xl tracking-tight leading-none mb-6" x-text="slides[currentSlide].title"></h1>
            
            <!-- Slide Description -->
            <p class="text-lg sm:text-xl text-slate-300 mb-10 leading-relaxed font-light" x-text="slides[currentSlide].subtitle"></p>
            
            <!-- Slide Buttons -->
            <div class="flex flex-col sm:flex-row gap-4">
                <a :href="slides[currentSlide].link" class="bg-gradient-to-r from-blue-600 to-blue-500 hover:from-blue-500 hover:to-blue-600 text-white font-bold text-center px-8 py-4 rounded-xl shadow-lg shadow-blue-900/50 transition-all transform hover:-translate-y-0.5">
                    Découvrir l'offre <i class="fa-solid fa-arrow-right ml-2"></i>
                </a>
                <a href="{{ route('contact.show') }}?type=essai" class="bg-white/10 hover:bg-white/20 border border-white/20 text-white font-semibold text-center px-8 py-4 rounded-xl backdrop-blur-sm transition-all">
                    Réserver un Essai
                </a>
            </div>
        </div>
    </div>

    <!-- Slider Dot Indicators -->
    <div class="absolute bottom-8 left-1/2 -translate-x-1/2 flex gap-3 z-20">
        <template x-for="(slide, index) in slides" :key="index">
            <button @click="currentSlide = index" class="h-2.5 rounded-full transition-all duration-300" :class="currentSlide === index ? 'w-8 bg-accent-500' : 'w-2.5 bg-white/40 hover:bg-white/70'"></button>
        </template>
    </div>
</section>

<!-- Quick Search filter -->
<section class="relative z-20 -mt-10 max-w-6xl mx-auto px-4 sm:px-6">
    <div class="glass-card rounded-2xl shadow-xl p-6 sm:p-8">
        <form action="{{ route('catalogue.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
            <!-- Brand -->
            <div>
                <label for="search-brand" class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Marque</label>
                <select name="brand_id" id="search-brand" class="w-full bg-slate-100 border border-slate-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 text-slate-700 font-medium">
                    <option value="">Toutes les marques</option>
                    @foreach($brands as $brand)
                        <option value="{{ $brand->id }}">{{ $brand->name }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Condition -->
            <div>
                <label for="search-condition" class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">État du véhicule</label>
                <select name="condition" id="search-condition" class="w-full bg-slate-100 border border-slate-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 text-slate-700 font-medium">
                    <option value="">Neuf & Occasion</option>
                    <option value="neuf">Neuf</option>
                    <option value="occasion">Occasion</option>
                </select>
            </div>

            <!-- Max Price -->
            <div>
                <label for="search-price" class="block text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Budget maximum</label>
                <select name="price_max" id="search-price" class="w-full bg-slate-100 border border-slate-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 text-slate-700 font-medium">
                    <option value="">Aucune limite</option>
                    <option value="6000">6 000 €</option>
                    <option value="9000">9 000 €</option>
                    <option value="12000">12 000 €</option>
                    <option value="15000">15 000 €</option>
                    <option value="20000">20 000 €</option>
                </select>
            </div>

            <!-- Submit Button -->
            <div>
                <button type="submit" class="w-full bg-gradient-to-r from-blue-600 to-blue-500 hover:from-blue-500 hover:to-blue-600 text-white font-bold px-6 py-3.5 rounded-xl shadow-md transition-all flex items-center justify-center gap-2">
                    <i class="fa-solid fa-magnifying-glass"></i> Rechercher
                </button>
            </div>
        </form>
    </div>
</section>

<!-- Featured Cars Grid -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
    <div class="flex flex-col md:flex-row justify-between items-start md:items-end mb-12 gap-4">
        <div>
            <span class="text-blue-600 font-bold text-xs uppercase tracking-widest block mb-2">Les exclusivités</span>
            <h2 class="font-outfit font-extrabold text-3xl sm:text-4xl text-navy-900 leading-none">Nos Véhicules en Vedette</h2>
        </div>
        <a href="{{ route('catalogue.index') }}" class="text-blue-600 hover:text-blue-700 font-bold text-sm flex items-center gap-2 group">
            Voir tout le catalogue <i class="fa-solid fa-arrow-right group-hover:translate-x-1 transition-transform"></i>
        </a>
    </div>

    <!-- Cars Grid -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        @forelse($featuredCars as $car)
            <div class="bg-white rounded-3xl overflow-hidden shadow-sm hover:shadow-xl transition-all border border-slate-100 flex flex-col group">
                <!-- Image Wrapper -->
                <div class="relative overflow-hidden aspect-[16/10] bg-slate-100">
                    <img src="{{ $car->main_image }}" alt="{{ $car->brand->name }} {{ $car->model }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    
                    <!-- Badges -->
                    <div class="absolute top-4 left-4 flex gap-2">
                        <span class="text-xs uppercase font-extrabold px-3 py-1 rounded-full shadow-sm {{ $car->condition === 'neuf' ? 'bg-emerald-500 text-white' : 'bg-orange-500 text-white' }}">
                            {{ $car->condition }}
                        </span>
                        @if($car->promo_price)
                            <span class="bg-rose-600 text-white text-xs uppercase font-extrabold px-3 py-1 rounded-full shadow-sm">
                                Promo
                            </span>
                        @endif
                    </div>
                </div>

                <!-- Card Body -->
                <div class="p-6 flex-grow flex flex-col justify-between">
                    <div>
                        <!-- Brand & Title -->
                        <span class="text-xs text-slate-400 font-semibold tracking-wider uppercase block mb-1">{{ $car->brand->name }}</span>
                        <h3 class="font-outfit font-bold text-xl text-navy-900 mb-4">{{ $car->model }}</h3>

                        <!-- Specs Grid -->
                        <div class="grid grid-cols-3 gap-2 py-3 px-4 bg-slate-50 rounded-2xl mb-6 text-slate-500 text-xs font-semibold">
                            <div class="flex flex-col items-center justify-center gap-1 text-center">
                                <i class="fa-solid fa-gauge text-blue-500"></i>
                                <span>{{ $car->condition === 'neuf' ? '0 km' : number_format($car->mileage, 0, ',', ' ') . ' km' }}</span>
                            </div>
                            <div class="flex flex-col items-center justify-center gap-1 text-center">
                                <i class="fa-solid fa-bolt text-blue-500"></i>
                                <span class="capitalize">{{ $car->fuel_type }}</span>
                            </div>
                            <div class="flex flex-col items-center justify-center gap-1 text-center">
                                <i class="fa-solid fa-cog text-blue-500"></i>
                                <span class="capitalize">{{ $car->transmission }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Pricing & Buttons -->
                    <div>
                        <div class="flex justify-between items-baseline mb-6">
                            <div>
                                @if($car->promo_price)
                                    <span class="text-slate-400 line-through text-sm mr-2 font-medium">{{ number_format($car->price, 2, ',', ' ') }} €</span>
                                    <span class="text-rose-600 font-extrabold text-2xl font-outfit">{{ number_format($car->promo_price, 2, ',', ' ') }} €</span>
                                @else
                                    <span class="text-navy-900 font-extrabold text-2xl font-outfit">{{ number_format($car->price, 2, ',', ' ') }} €</span>
                                @endif
                                <span class="text-xxs text-slate-400 block font-semibold">TTC Clé en main</span>
                            </div>
                            <!-- Monthly simulated payment estimation -->
                            <div class="text-right">
                                <span class="text-xxs font-bold text-slate-400 block uppercase">Dès seulement</span>
                                <span class="text-blue-600 font-bold text-lg font-outfit">
                                    {{ number_format(($car->active_price * 0.8) / 48, 0, ',', ' ') }} €<span class="text-xs">/mois</span>
                                </span>
                            </div>
                        </div>

                        <!-- Card Action buttons -->
                        <div class="grid grid-cols-2 gap-3">
                            <a href="{{ route('catalogue.show', $car->slug) }}" class="bg-slate-100 hover:bg-slate-200 text-navy-900 font-bold text-center py-3 rounded-xl text-sm transition-colors">
                                Détails
                            </a>
                            <a href="{{ route('compare.add', $car->id) }}" class="bg-blue-50 hover:bg-blue-100 text-blue-600 font-bold text-center py-3 rounded-xl text-sm transition-colors">
                                <i class="fa-solid fa-right-left"></i> Comparer
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-3 text-center py-12 text-slate-500">
                Aucun véhicule disponible pour le moment.
            </div>
        @endforelse
    </div>
</section>

<!-- Promotional Banner / Credit Simulator Highlight -->
<section class="bg-navy-900 text-white relative overflow-hidden py-20">
    <div class="absolute right-0 top-0 bottom-0 w-1/3 bg-cover bg-center hidden md:block" style="background-image: url('https://images.unsplash.com/photo-1549399542-7e3f8b79c341?auto=format&fit=crop&q=80&w=800')"></div>
    <div class="absolute right-0 top-0 bottom-0 w-1/3 bg-gradient-to-r from-navy-900 to-transparent hidden md:block z-10"></div>
    
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-20">
        <div class="max-w-xl">
            <span class="text-accent-500 font-extrabold text-xs uppercase tracking-widest block mb-2">Financement Souple</span>
            <h2 class="font-outfit font-extrabold text-3xl sm:text-4xl leading-tight mb-6">Financez votre voiture sans permis en toute sérénité</h2>
            <p class="text-slate-300 leading-relaxed font-light mb-8">
                Grâce à notre partenaire financier, accédez à des crédits adaptés avec ou sans apport. Ajustez vos mensualités sur une durée allant jusqu'à 72 mois, et roulez l'esprit tranquille.
            </p>
            <div class="flex flex-wrap gap-6 items-center">
                <a href="{{ route('contact.show') }}?type=rdv" class="bg-gradient-to-r from-blue-600 to-blue-500 hover:from-blue-500 hover:to-blue-600 text-white font-bold px-8 py-3.5 rounded-xl shadow-lg transition-colors">
                    Demander une simulation <i class="fa-solid fa-calculator ml-2"></i>
                </a>
                <span class="text-sm font-semibold text-slate-400">Taux préférentiel de 3.99% TAEG</span>
            </div>
        </div>
    </div>
</section>

<!-- Interactive Services highlight -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
    <div class="text-center mb-16 max-w-2xl mx-auto">
        <span class="text-blue-600 font-bold text-xs uppercase tracking-widest block mb-2">Nos Services Exclusifs</span>
        <h2 class="font-outfit font-extrabold text-3xl sm:text-4xl text-navy-900">Pourquoi faire confiance à VSP Market ?</h2>
        <p class="text-slate-500 mt-4 font-light">
            Bien plus qu'un simple catalogue, nous vous accompagnons à chaque étape de votre mobilité.
        </p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
        <!-- Service 1 -->
        <div class="bg-white rounded-3xl p-8 border border-slate-100 shadow-sm hover:shadow-md transition-all text-center">
            <div class="h-16 w-16 bg-blue-50 rounded-2xl flex items-center justify-center text-blue-600 text-2xl mx-auto mb-6">
                <i class="fa-solid fa-truck-ramp-box"></i>
            </div>
            <h3 class="font-outfit font-bold text-lg text-navy-900 mb-3">Livraison Clé en Main</h3>
            <p class="text-slate-500 text-sm font-light leading-relaxed">
                Votre véhicule livré directement à votre domicile partout en France sous 14 jours, prêt à rouler.
            </p>
        </div>

        <!-- Service 2 -->
        <div class="bg-white rounded-3xl p-8 border border-slate-100 shadow-sm hover:shadow-md transition-all text-center">
            <div class="h-16 w-16 bg-orange-50 rounded-2xl flex items-center justify-center text-orange-500 text-2xl mx-auto mb-6">
                <i class="fa-solid fa-shield-circle-check"></i>
            </div>
            <h3 class="font-outfit font-bold text-lg text-navy-900 mb-3">Extension de Garantie</h3>
            <p class="text-slate-500 text-sm font-light leading-relaxed">
                Optez pour notre extension de garantie jusqu'à 36 mois pour couvrir toutes les pannes mécaniques.
            </p>
        </div>

        <!-- Service 3 -->
        <div class="bg-white rounded-3xl p-8 border border-slate-100 shadow-sm hover:shadow-md transition-all text-center">
            <div class="h-16 w-16 bg-emerald-50 rounded-2xl flex items-center justify-center text-emerald-500 text-2xl mx-auto mb-6">
                <i class="fa-solid fa-user-shield"></i>
            </div>
            <h3 class="font-outfit font-bold text-lg text-navy-900 mb-3">Assurance Partenaire</h3>
            <p class="text-slate-500 text-sm font-light leading-relaxed">
                Bénéficiez de tarifs préférentiels négociés auprès des plus grands assureurs spécialisés VSP.
            </p>
        </div>

        <!-- Service 4 -->
        <div class="bg-white rounded-3xl p-8 border border-slate-100 shadow-sm hover:shadow-md transition-all text-center">
            <div class="h-16 w-16 bg-indigo-50 rounded-2xl flex items-center justify-center text-indigo-600 text-2xl mx-auto mb-6">
                <i class="fa-solid fa-screwdriver-wrench"></i>
            </div>
            <h3 class="font-outfit font-bold text-lg text-navy-900 mb-3">Réseau d'Entretien</h3>
            <p class="text-slate-500 text-sm font-light leading-relaxed">
                Un réseau national de garages partenaires agréés pour réviser et entretenir votre véhicule sans permis.
            </p>
        </div>
    </div>
</section>

<!-- Latest Blog Posts -->
<section class="bg-slate-100 py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-end mb-12 gap-4">
            <div>
                <span class="text-blue-600 font-bold text-xs uppercase tracking-widest block mb-2">Conseils & Actus</span>
                <h2 class="font-outfit font-extrabold text-3xl sm:text-4xl text-navy-900 leading-none">Le Blog Auto VSP</h2>
            </div>
            <a href="{{ route('blog.index') }}" class="text-blue-600 hover:text-blue-700 font-bold text-sm flex items-center gap-2 group">
                Voir toutes les actualités <i class="fa-solid fa-arrow-right group-hover:translate-x-1 transition-transform"></i>
            </a>
        </div>

        <!-- Posts Grid -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @forelse($posts as $post)
                <article class="bg-white rounded-3xl overflow-hidden shadow-sm hover:shadow-md transition-all flex flex-col h-full group">
                    <div class="relative aspect-[16/9] bg-slate-100 overflow-hidden">
                        <img src="{{ $post->image ?: 'https://images.unsplash.com/photo-1542282088-fe8426682b8f?auto=format&fit=crop&q=80&w=800' }}" alt="{{ $post->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    </div>
                    <div class="p-6 flex-grow flex flex-col justify-between">
                        <div>
                            <span class="text-xxs font-semibold text-slate-400 uppercase tracking-widest block mb-2">{{ $post->created_at->format('d M Y') }}</span>
                            <h3 class="font-outfit font-bold text-lg text-navy-900 mb-3 group-hover:text-blue-600 transition-colors">
                                <a href="{{ route('blog.show', $post->slug) }}">{{ $post->title }}</a>
                            </h3>
                            <p class="text-slate-500 text-sm leading-relaxed font-light line-clamp-3 mb-4">
                                {{ strip_tags($post->content) }}
                            </p>
                        </div>
                        <a href="{{ route('blog.show', $post->slug) }}" class="text-blue-600 hover:text-blue-700 font-bold text-xs uppercase tracking-wider flex items-center gap-1 mt-2">
                            Lire l'article <i class="fa-solid fa-chevron-right text-xxs"></i>
                        </a>
                    </div>
                </article>
            @empty
                <div class="col-span-3 text-center py-12 text-slate-500">
                    Aucun article de blog disponible actuellement.
                </div>
            @endforelse
        </div>
    </div>
</section>
@endsection
