@extends('layouts.app')

@section('title', $car->brand->name . ' ' . $car->model . ' — VSP Market')
@section('meta_description', 'Découvrez la fiche technique de la ' . $car->brand->name . ' ' . $car->model . '. Prix: ' . number_format($car->active_price, 2, ',', ' ') . ' €. Équipements de série, caractéristiques et simulateur de crédit.')

@section('content')
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <!-- Breadcrumb -->
    <nav class="flex mb-8 text-xs font-semibold uppercase tracking-wider text-slate-400" aria-label="Breadcrumb">
        <ol class="inline-flex items-center space-x-1 md:space-x-3">
            <li class="inline-flex items-center">
                <a href="{{ route('home') }}" class="hover:text-blue-600 flex items-center gap-1.5"><i class="fa-solid fa-house"></i> Accueil</a>
            </li>
            <li>
                <div class="flex items-center gap-1.5">
                    <i class="fa-solid fa-chevron-right text-3xs"></i>
                    <a href="{{ route('catalogue.index') }}" class="hover:text-blue-600">Catalogue</a>
                </div>
            </li>
            <li aria-current="page">
                <div class="flex items-center gap-1.5">
                    <i class="fa-solid fa-chevron-right text-3xs"></i>
                    <span class="text-slate-600 font-bold">{{ $car->brand->name }} {{ $car->model }}</span>
                </div>
            </li>
        </ol>
    </nav>

    <!-- Product Main Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 mb-16">
        <!-- Images Gallery (Left side: 7 cols) -->
        <div class="lg:col-span-7" x-data="{ activeImage: '{{ $car->main_image }}' }">
            <!-- Active Image Card -->
            <div class="bg-white rounded-3xl overflow-hidden border border-slate-100 shadow-sm aspect-[16/10] mb-4 relative">
                <img :src="activeImage" alt="{{ $car->brand->name }} {{ $car->model }}" class="w-full h-full object-cover transition-all duration-300">
                
                <span class="absolute top-6 left-6 text-xs uppercase font-extrabold px-4 py-1.5 rounded-full shadow-md {{ $car->condition === 'neuf' ? 'bg-emerald-500 text-white' : 'bg-orange-500 text-white' }}">
                    {{ $car->condition }}
                </span>
            </div>

            <!-- Thumbnail Selector -->
            @php
                $gallery = is_array($car->images) ? $car->images : json_decode($car->images, true) ?: [];
                $allImages = array_merge([$car->main_image], $gallery);
            @endphp
            @if(count($allImages) > 1)
                <div class="flex gap-4 overflow-x-auto pb-2">
                    @foreach($allImages as $img)
                        <button @click="activeImage = '{{ $img }}'" class="h-20 w-28 bg-white border-2 rounded-xl overflow-hidden focus:outline-none flex-shrink-0 transition-all hover:opacity-90" :class="activeImage === '{{ $img }}' ? 'border-blue-600 scale-95 shadow-sm' : 'border-slate-100'">
                            <img src="{{ $img }}" alt="Thumbnail" class="w-full h-full object-cover">
                        </button>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- Product Actions & Summary (Right side: 5 cols) -->
        <div class="lg:col-span-5 flex flex-col justify-between">
            <div>
                <!-- Brand, Title and Stock Status -->
                <div class="flex justify-between items-center mb-3">
                    <span class="text-blue-600 font-extrabold text-xs uppercase tracking-widest">{{ $car->brand->name }}</span>
                    @if($car->stock_count > 0)
                        <span class="bg-emerald-50 text-emerald-800 text-xxs font-extrabold uppercase px-3 py-1 rounded-full border border-emerald-100"><i class="fa-solid fa-circle-check text-emerald-500"></i> Disponible immédiat</span>
                    @else
                        <span class="bg-slate-100 text-slate-500 text-xxs font-extrabold uppercase px-3 py-1 rounded-full"><i class="fa-solid fa-circle-xmark"></i> Victime de son succès</span>
                    @endif
                </div>
                
                <h1 class="font-outfit font-extrabold text-3xl sm:text-4xl text-navy-900 leading-tight mb-4">{{ $car->model }}</h1>
                
                <!-- Ratings Summary -->
                <div class="flex items-center gap-2 mb-6">
                    <div class="flex text-amber-400">
                        @php $avgRating = $car->reviews->avg('rating') ?: 5; @endphp
                        @for($i = 1; $i <= 5; $i++)
                            <i class="{{ $i <= $avgRating ? 'fa-solid' : 'fa-regular' }} fa-star text-sm"></i>
                        @endfor
                    </div>
                    <span class="text-xs text-slate-500 font-bold">({{ $car->reviews->count() }} avis clients)</span>
                </div>

                <hr class="border-slate-100 my-6">

                <!-- Prices Box -->
                <div class="bg-slate-50 p-6 rounded-2xl border border-slate-100 mb-8 flex justify-between items-center">
                    <div>
                        <span class="text-xs text-slate-400 block font-semibold uppercase mb-1">Tarif Unique TTC</span>
                        @if($car->promo_price)
                            <span class="text-slate-400 line-through text-base mr-2 font-semibold">{{ number_format($car->price, 2, ',', ' ') }} €</span>
                            <span class="text-rose-600 font-extrabold text-3xl font-outfit">{{ number_format($car->promo_price, 2, ',', ' ') }} €</span>
                        @else
                            <span class="text-navy-900 font-extrabold text-3xl font-outfit">{{ number_format($car->price, 2, ',', ' ') }} €</span>
                        @endif
                        <span class="text-xxs text-slate-400 block font-semibold mt-1">Clé en main (Frais d'immatriculation inclus)</span>
                    </div>
                    
                    <div class="text-right border-l border-slate-200 pl-6">
                        <span class="text-xxs font-bold text-slate-400 block uppercase">Estimation LOA</span>
                        <span class="text-blue-600 font-extrabold text-xl font-outfit">
                            {{ number_format(($car->active_price * 0.8) / 48, 0, ',', ' ') }} €<span class="text-xs font-semibold">/mois</span>
                        </span>
                        <span class="text-xxs text-slate-400 block font-semibold mt-1">Sans apport / 48 mois</span>
                    </div>
                </div>

                <!-- Short specs icons -->
                <div class="grid grid-cols-3 gap-3 mb-8">
                    <div class="bg-white border border-slate-100 rounded-2xl p-4 text-center">
                        <i class="fa-solid fa-gauge text-blue-500 text-lg mb-2 block"></i>
                        <span class="text-xxs text-slate-400 uppercase font-bold block mb-0.5">Kilométrage</span>
                        <span class="text-xs text-slate-700 font-extrabold">{{ $car->condition === 'neuf' ? '0 km' : number_format($car->mileage, 0, ',', ' ') . ' km' }}</span>
                    </div>
                    <div class="bg-white border border-slate-100 rounded-2xl p-4 text-center">
                        <i class="fa-solid fa-calendar text-blue-500 text-lg mb-2 block"></i>
                        <span class="text-xxs text-slate-400 uppercase font-bold block mb-0.5">Année modèle</span>
                        <span class="text-xs text-slate-700 font-extrabold">{{ $car->year }}</span>
                    </div>
                    <div class="bg-white border border-slate-100 rounded-2xl p-4 text-center">
                        <i class="fa-solid fa-bolt text-blue-500 text-lg mb-2 block"></i>
                        <span class="text-xxs text-slate-400 uppercase font-bold block mb-0.5">Énergie</span>
                        <span class="text-xs text-slate-700 font-extrabold capitalize">{{ $car->fuel_type }}</span>
                    </div>
                </div>
            </div>

            <!-- Booking and Action CTAs -->
            <div class="space-y-3">
                @if($car->stock_count > 0)
                    <a href="{{ route('cart.add', $car->id) }}" class="w-full bg-gradient-to-r from-blue-600 to-blue-500 hover:from-blue-500 hover:to-blue-600 text-white font-extrabold text-center py-4.5 rounded-xl shadow-lg shadow-blue-500/20 transition-all transform hover:-translate-y-0.5 flex items-center justify-center gap-2">
                        <i class="fa-solid fa-basket-shopping"></i> Réserver et Acheter en ligne
                    </a>
                @else
                    <button disabled class="w-full bg-slate-200 text-slate-400 font-extrabold py-4.5 rounded-xl cursor-not-allowed">
                        Rupture temporaire de stock
                    </button>
                @endif
                <div class="grid grid-cols-2 gap-3">
                    <a href="{{ route('contact.show') }}?type=essai&car_id={{ $car->id }}" class="bg-white border border-slate-200 hover:bg-slate-50 text-slate-800 font-bold text-center py-3.5 rounded-xl text-sm transition-colors flex items-center justify-center gap-1.5">
                        <i class="fa-solid fa-clock"></i> Essai gratuit
                    </a>
                    <a href="{{ route('compare.add', $car->id) }}" class="bg-blue-50 hover:bg-blue-100 text-blue-600 font-bold text-center py-3.5 rounded-xl text-sm transition-colors flex items-center justify-center gap-1.5">
                        <i class="fa-solid fa-right-left"></i> Comparer
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Details and Specs Tabs Section -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 mb-16" x-data="{ currentTab: 'description' }">
        <!-- Specs & Equipments (Left side: 7 cols) -->
        <div class="lg:col-span-7">
            <!-- Tabs Headers -->
            <div class="flex border-b border-slate-200 mb-8 font-outfit text-sm font-bold uppercase tracking-wider">
                <button @click="currentTab = 'description'" class="pb-4 pr-6 border-b-2 transition-all" :class="currentTab === 'description' ? 'border-blue-600 text-blue-600' : 'border-transparent text-slate-400 hover:text-slate-600'">Description</button>
                <button @click="currentTab = 'features'" class="pb-4 px-6 border-b-2 transition-all" :class="currentTab === 'features' ? 'border-blue-600 text-blue-600' : 'border-transparent text-slate-400 hover:text-slate-600'">Équipements de Série</button>
                <button @click="currentTab = 'specs'" class="pb-4 px-6 border-b-2 transition-all" :class="currentTab === 'specs' ? 'border-blue-600 text-blue-600' : 'border-transparent text-slate-400 hover:text-slate-600'">Fiche Technique</button>
            </div>

            <!-- Tab Content: Description -->
            <div x-show="currentTab === 'description'" x-transition class="text-slate-600 text-sm sm:text-base leading-relaxed font-light space-y-4">
                <p>{{ $car->description ?: 'Aucune description disponible pour le moment.' }}</p>
                <div class="bg-blue-50/50 p-6 rounded-2xl border border-blue-100/50 mt-6 flex items-start gap-4">
                    <i class="fa-solid fa-shield-halved text-blue-500 text-2xl mt-0.5"></i>
                    <div>
                        <h4 class="font-outfit font-bold text-navy-950 text-base mb-1">Garantie & Sérénité Incluse</h4>
                        <p class="text-xs text-slate-500 leading-normal">
                            Tous nos véhicules sont révisés par nos experts selon 85 points de contrôle stricts. Nos véhicules neufs bénéficient de la garantie constructeur de 2 ans, et nos occasions d'une garantie concessionnaire minimale de 12 mois.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Tab Content: Features (JSON Array) -->
            <div x-show="currentTab === 'features'" x-transition style="display: none;">
                @php
                    $features = is_array($car->features) ? $car->features : json_decode($car->features, true) ?: [];
                @endphp
                @if(count($features) > 0)
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        @foreach($features as $feat)
                            <div class="flex items-center gap-3 bg-white p-4 border border-slate-100 rounded-xl">
                                <div class="h-6 w-6 bg-emerald-50 rounded-full flex items-center justify-center text-emerald-500 text-xs">
                                    <i class="fa-solid fa-check"></i>
                                </div>
                                <span class="text-xs font-semibold text-slate-700">{{ $feat }}</span>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-slate-500 text-sm font-light">Aucun équipement renseigné.</p>
                @endif
            </div>

            <!-- Tab Content: Specs (JSON Key-Value) -->
            <div x-show="currentTab === 'specs'" x-transition style="display: none;">
                @php
                    $specs = is_array($car->specs) ? $car->specs : json_decode($car->specs, true) ?: [];
                @endphp
                @if(count($specs) > 0)
                    <div class="bg-white border border-slate-100 rounded-2xl overflow-hidden divide-y divide-slate-100 text-sm">
                        @foreach($specs as $key => $val)
                            <div class="grid grid-cols-1 sm:grid-cols-2 p-4">
                                <span class="font-bold text-slate-500">{{ $key }}</span>
                                <span class="font-semibold text-slate-800">{{ $val }}</span>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-slate-500 text-sm font-light">Aucune caractéristique technique renseignée.</p>
                @endif
            </div>
        </div>

        <!-- Interactive Credit Simulator (Right side: 5 cols) -->
        <div class="lg:col-span-5">
            <div class="glass-card p-6 sm:p-8 rounded-3xl border border-slate-100 shadow-sm" x-data="{
                price: {{ $car->active_price }},
                apport: Math.round({{ $car->active_price }} * 0.2),
                duree: 48,
                taeg: 3.99,
                get montantCredit() { return Math.max(0, this.price - this.apport); },
                get mensualite() {
                    let r = (this.taeg / 100) / 12;
                    let n = this.duree;
                    if (r === 0) return this.montantCredit / n;
                    let pay = (this.montantCredit * r * Math.pow(1+r, n)) / (Math.pow(1+r, n) - 1);
                    return isNaN(pay) ? 0 : Math.round(pay);
                }
            }">
                <span class="text-blue-600 font-extrabold text-xs uppercase tracking-widest block mb-1">Simulateur de crédit</span>
                <h3 class="font-outfit font-extrabold text-2xl text-navy-900 mb-6">Financez vos mensualités</h3>

                <div class="space-y-6 mb-8 text-sm font-semibold text-slate-600">
                    <!-- Apport Slider -->
                    <div>
                        <div class="flex justify-between items-baseline mb-2">
                            <label for="slider-apport" class="text-xs uppercase font-bold text-slate-400">Votre Apport Initial</label>
                            <span class="text-navy-950 font-extrabold text-base" x-text="new Intl.NumberFormat('fr-FR', {style: 'currency', currency: 'EUR', maximumFractionDigits: 0}).format(apport)"></span>
                        </div>
                        <input id="slider-apport" type="range" min="0" :max="price * 0.7" step="100" x-model.number="apport" class="w-full h-2 bg-slate-200 rounded-lg appearance-none cursor-pointer accent-blue-600">
                        <div class="flex justify-between text-4xs text-slate-400 font-bold uppercase mt-1">
                            <span>0 €</span>
                            <span x-text="new Intl.NumberFormat('fr-FR', {maximumFractionDigits: 0}).format(price * 0.7) + ' € max'"></span>
                        </div>
                    </div>

                    <!-- Duree Selector -->
                    <div>
                        <div class="flex justify-between items-baseline mb-2">
                            <label for="select-duree" class="text-xs uppercase font-bold text-slate-400">Durée du Financement</label>
                            <span class="text-navy-950 font-extrabold text-base"><span x-text="duree"></span> mois</span>
                        </div>
                        <div class="grid grid-cols-4 gap-2">
                            <template x-for="d in [12, 24, 36, 48, 60, 72]">
                                <button type="button" @click="duree = d" class="py-2.5 rounded-xl border text-xs font-extrabold transition-all" :class="duree === d ? 'bg-blue-600 text-white border-blue-600 shadow-md shadow-blue-500/20' : 'bg-white border-slate-200 text-slate-600 hover:bg-slate-50'" x-text="d + ' m'"></button>
                            </template>
                        </div>
                    </div>
                </div>

                <!-- Simulation Results -->
                <div class="bg-navy-900 text-white p-6 rounded-2xl border border-navy-950 flex flex-col justify-center items-center text-center">
                    <span class="text-4xs uppercase tracking-widest text-slate-400 font-black mb-1">Votre mensualité estimée</span>
                    <div class="font-outfit font-extrabold text-4xl mb-4 text-white">
                        <span x-text="mensualite"></span><span class="text-xl"> €<span class="text-xs font-semibold">/mois</span></span>
                    </div>
                    <div class="grid grid-cols-2 gap-4 text-left w-full border-t border-slate-800 pt-4 text-3xs uppercase text-slate-400 font-bold">
                        <div>
                            <span>Montant financé :</span>
                            <span class="block text-xs font-extrabold text-slate-200 font-outfit mt-0.5" x-text="new Intl.NumberFormat('fr-FR', {style: 'currency', currency: 'EUR', maximumFractionDigits: 0}).format(montantCredit)"></span>
                        </div>
                        <div>
                            <span>Taux d'intérêt :</span>
                            <span class="block text-xs font-extrabold text-slate-200 font-outfit mt-0.5"><span x-text="taeg"></span>% TAEG fixe</span>
                        </div>
                    </div>
                </div>
                
                <a href="{{ route('contact.show') }}?type=rdv&car_id={{ $car->id }}" class="w-full text-center block mt-6 text-xs uppercase font-extrabold tracking-wider text-blue-600 hover:text-blue-700">Demander une offre officielle <i class="fa-solid fa-arrow-right text-4xs ml-1"></i></a>
            </div>
        </div>
    </div>

    <hr class="border-slate-100 my-16">

    <!-- Similar Cars Section -->
    @if(count($similarCars) > 0)
        <div class="mb-16">
            <h3 class="font-outfit font-extrabold text-2xl text-navy-900 mb-8">Véhicules similaires recommandés</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @foreach($similarCars as $sim)
                    <div class="bg-white rounded-3xl overflow-hidden shadow-sm hover:shadow-md transition-all border border-slate-100 flex flex-col group">
                        <div class="relative aspect-[16/10] bg-slate-100 overflow-hidden">
                            <img src="{{ $sim->main_image }}" alt="{{ $sim->brand->name }} {{ $sim->model }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        </div>
                        <div class="p-6 flex flex-col justify-between flex-grow">
                            <div>
                                <span class="text-xxs font-semibold text-slate-400 uppercase tracking-widest block mb-0.5">{{ $sim->brand->name }}</span>
                                <h4 class="font-outfit font-bold text-lg text-navy-900 mb-4">{{ $sim->model }}</h4>
                            </div>
                            <div class="flex justify-between items-center mt-2">
                                <span class="font-outfit font-extrabold text-lg text-navy-900">{{ number_format($sim->active_price, 2, ',', ' ') }} €</span>
                                <a href="{{ route('catalogue.show', $sim->slug) }}" class="text-blue-600 hover:text-blue-700 font-bold text-xs uppercase tracking-wider">Voir détails <i class="fa-solid fa-chevron-right text-xxs"></i></a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
        <hr class="border-slate-100 my-16">
    @endif

    <!-- Reviews Section -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">
        <!-- Reviews List (Left side: 7 cols) -->
        <div class="lg:col-span-7">
            <h3 class="font-outfit font-extrabold text-2xl text-navy-900 mb-8">Avis de nos clients ({{ $car->reviews->count() }})</h3>
            
            <div class="space-y-6">
                @forelse($car->reviews as $rev)
                    <div class="bg-white p-6 border border-slate-100 rounded-3xl shadow-3xs">
                        <div class="flex justify-between items-start mb-4">
                            <div>
                                <span class="font-bold text-sm text-slate-800 block">{{ $rev->user->name }}</span>
                                <span class="text-xxs text-slate-400 font-bold uppercase tracking-wider block mt-0.5">{{ $rev->created_at->format('d M Y') }}</span>
                            </div>
                            <div class="flex text-amber-400 text-xs">
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="{{ $i <= $rev->rating ? 'fa-solid' : 'fa-regular' }} fa-star"></i>
                                @endfor
                            </div>
                        </div>
                        <p class="text-slate-600 text-sm font-light leading-relaxed">
                            {{ $rev->comment }}
                        </p>
                    </div>
                @empty
                    <p class="text-slate-500 text-sm font-light py-8 text-center bg-white border border-slate-100 rounded-3xl">Aucun avis n'a encore été déposé pour ce véhicule. Soyez le premier !</p>
                @endif
            </div>
        </div>

        <!-- Add Review Form (Right side: 5 cols) -->
        <div class="lg:col-span-5">
            <div class="bg-white border border-slate-100 p-6 sm:p-8 rounded-3xl shadow-3xs" x-data="{ currentRating: 5 }">
                <h3 class="font-outfit font-extrabold text-xl text-navy-900 mb-6">Déposer votre avis</h3>
                
                @auth
                    <form action="{{ route('catalogue.review.store', $car->id) }}" method="POST" class="space-y-6">
                        @csrf
                        <!-- Star Selection -->
                        <div>
                            <span class="block text-xs uppercase font-bold text-slate-400 mb-3">Note Globale</span>
                            <div class="flex gap-2 text-2xl text-amber-400">
                                <input type="hidden" name="rating" :value="currentRating">
                                <template x-for="star in [1, 2, 3, 4, 5]">
                                    <button type="button" @click="currentRating = star" class="focus:outline-none transition-transform hover:scale-110">
                                        <i class="fa-star" :class="star <= currentRating ? 'fa-solid text-amber-400' : 'fa-regular text-slate-300'"></i>
                                    </button>
                                </template>
                            </div>
                        </div>

                        <!-- Comment -->
                        <div>
                            <label for="review-comment" class="block text-xs uppercase font-bold text-slate-400 mb-2">Votre commentaire</label>
                            <textarea name="comment" id="review-comment" rows="4" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 text-slate-700 font-light" placeholder="Comment s'est passée votre expérience de conduite avec ce modèle ?"></textarea>
                        </div>

                        <button type="submit" class="w-full bg-slate-900 hover:bg-slate-800 text-white font-bold py-3.5 rounded-xl text-sm transition-colors">
                            Soumettre mon avis
                        </button>
                    </form>
                @else
                    <div class="text-center py-6">
                        <i class="fa-solid fa-circle-user text-slate-300 text-5xl mb-4 block"></i>
                        <p class="text-slate-500 text-xs font-semibold mb-4 leading-normal">Vous devez être connecté pour donner votre avis sur un véhicule.</p>
                        <a href="{{ route('login') }}" class="inline-flex bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs uppercase tracking-wider px-6 py-3 rounded-xl shadow-md transition-colors">Se connecter</a>
                    </div>
                @endauth
            </div>
        </div>
    </div>
</section>
@endsection
