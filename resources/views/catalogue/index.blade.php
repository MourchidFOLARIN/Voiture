@extends('layouts.app')

@section('title', 'Catalogue des Voitures Sans Permis')

@section('content')
<section class="bg-navy-950 py-12 text-white relative">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center md:text-left relative z-10">
        <h1 class="font-outfit font-extrabold text-3xl sm:text-5xl mb-2">Notre Catalogue VSP</h1>
        <p class="text-slate-300 font-light text-sm sm:text-base max-w-xl">
            Explorez notre sélection rigoureuse de voitures sans permis neuves et d'occasion. Utilisez les filtres pour trouver le véhicule idéal en quelques clics.
        </p>
    </div>
</section>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="flex flex-col lg:flex-row gap-8">
        <!-- Sidebar filters -->
        <aside class="w-full lg:w-1/4 bg-white rounded-3xl p-6 shadow-sm border border-slate-100 h-fit sticky top-24 z-30">
            <h2 class="font-outfit font-bold text-lg text-navy-900 border-b border-slate-100 pb-4 mb-6 flex items-center justify-between">
                <span>Filtres</span>
                <i class="fa-solid fa-sliders text-slate-400"></i>
            </h2>

            <form action="{{ route('catalogue.index') }}" method="GET" class="space-y-6">
                <!-- Keyword search -->
                <div>
                    <label for="keyword" class="block text-xs font-semibold text-slate-500 uppercase mb-2">Recherche</label>
                    <div class="relative">
                        <input type="text" name="keyword" id="keyword" value="{{ request('keyword') }}" placeholder="Ex: Ligier JS60..." class="w-full bg-slate-50 border border-slate-200 rounded-xl pl-10 pr-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-3.5 text-slate-400 text-sm"></i>
                    </div>
                </div>

                <!-- Brand -->
                <div>
                    <label for="brand" class="block text-xs font-semibold text-slate-500 uppercase mb-2">Marque</label>
                    <select name="brand_id" id="brand" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">Toutes les marques</option>
                        @foreach($brands as $brand)
                            <option value="{{ $brand->id }}" {{ request('brand_id') == $brand->id ? 'selected' : '' }}>{{ $brand->name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Condition -->
                <div>
                    <label for="condition" class="block text-xs font-semibold text-slate-500 uppercase mb-2">État</label>
                    <select name="condition" id="condition" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">Neuf & Occasion</option>
                        <option value="neuf" {{ request('condition') == 'neuf' ? 'selected' : '' }}>Neuf</option>
                        <option value="occasion" {{ request('condition') == 'occasion' ? 'selected' : '' }}>Occasion</option>
                    </select>
                </div>

                <!-- Fuel Type -->
                <div>
                    <label for="fuel_type" class="block text-xs font-semibold text-slate-500 uppercase mb-2">Motorisation</label>
                    <select name="fuel_type" id="fuel_type" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">Tous types</option>
                        <option value="diesel" {{ request('fuel_type') == 'diesel' ? 'selected' : '' }}>Diesel</option>
                        <option value="electrique" {{ request('fuel_type') == 'electrique' ? 'selected' : '' }}>Électrique</option>
                        <option value="essence" {{ request('fuel_type') == 'essence' ? 'selected' : '' }}>Essence</option>
                    </select>
                </div>

                <!-- Transmission -->
                <div>
                    <label for="transmission" class="block text-xs font-semibold text-slate-500 uppercase mb-2">Boîte de vitesse</label>
                    <select name="transmission" id="transmission" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">Tous types</option>
                        <option value="automatique" {{ request('transmission') == 'automatique' ? 'selected' : '' }}>Automatique</option>
                        <option value="manuelle" {{ request('transmission') == 'manuelle' ? 'selected' : '' }}>Manuelle</option>
                    </select>
                </div>

                <!-- Price Min/Max -->
                <div>
                    <label class="block text-xs font-semibold text-slate-500 uppercase mb-2">Budget (€)</label>
                    <div class="grid grid-cols-2 gap-2">
                        <input type="number" name="price_min" value="{{ request('price_min') }}" placeholder="Min" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <input type="number" name="price_max" value="{{ request('price_max') }}" placeholder="Max" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>

                <div class="pt-2">
                    <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 rounded-xl transition-all shadow-md flex items-center justify-center gap-2">
                        Appliquer
                    </button>
                    <a href="{{ route('catalogue.index') }}" class="w-full text-center block text-slate-400 hover:text-slate-600 text-xs font-bold mt-3">
                        Réinitialiser
                    </a>
                </div>
            </form>
        </aside>

        <!-- Product Listing -->
        <main class="w-full lg:w-3/4">
            <!-- Toolbar -->
            <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-100 flex flex-col sm:flex-row justify-between items-center gap-4 mb-8">
                <span class="text-sm font-semibold text-slate-500">
                    <span class="text-navy-900 font-extrabold">{{ $cars->total() }}</span> véhicules correspondent à vos critères
                </span>
                
                <form action="{{ route('catalogue.index') }}" method="GET" class="flex items-center gap-3">
                    <!-- Preserve existing inputs -->
                    @foreach(request()->except('sort', 'page') as $key => $val)
                        <input type="hidden" name="{{ $key }}" value="{{ $val }}">
                    @endforeach

                    <label for="sort" class="text-xs font-bold text-slate-400 uppercase whitespace-nowrap">Trier par :</label>
                    <select name="sort" id="sort" onchange="this.form.submit()" class="bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-xs focus:outline-none focus:ring-2 focus:ring-blue-500 text-slate-700 font-semibold cursor-pointer">
                        <option value="default" {{ request('sort') == 'default' ? 'selected' : '' }}>Pertinence</option>
                        <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>Prix : Croissant</option>
                        <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>Prix : Décroissant</option>
                        <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>Plus Récents</option>
                        <option value="mileage_asc" {{ request('sort') == 'mileage_asc' ? 'selected' : '' }}>Kilométrage : Faible</option>
                    </select>
                </form>
            </div>

            <!-- Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
                @forelse($cars as $car)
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
                                <span class="text-xs text-slate-400 font-semibold tracking-wider uppercase block mb-1">{{ $car->brand->name }}</span>
                                <h3 class="font-outfit font-bold text-lg text-navy-900 mb-3">{{ $car->model }}</h3>

                                <!-- Specs Grid -->
                                <div class="grid grid-cols-3 gap-1 py-3 px-2 bg-slate-50 rounded-2xl mb-6 text-slate-500 text-xxs font-bold">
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

                            <!-- Pricing -->
                            <div>
                                <div class="flex justify-between items-baseline mb-6">
                                    <div>
                                        @if($car->promo_price)
                                            <span class="text-slate-400 line-through text-xs mr-1 font-semibold">{{ number_format($car->price, 2, ',', ' ') }} €</span>
                                            <span class="text-rose-600 font-extrabold text-xl font-outfit">{{ number_format($car->promo_price, 2, ',', ' ') }} €</span>
                                        @else
                                            <span class="text-navy-900 font-extrabold text-xl font-outfit">{{ number_format($car->price, 2, ',', ' ') }} €</span>
                                        @endif
                                        <span class="text-xxs text-slate-400 block font-semibold">TTC Clé en main</span>
                                    </div>
                                    <div class="text-right">
                                        <span class="text-xxs font-bold text-slate-400 block uppercase">Dès seulement</span>
                                        <span class="text-blue-600 font-bold text-base font-outfit">
                                            {{ number_format(($car->active_price * 0.8) / 48, 0, ',', ' ') }} €<span class="text-xxs">/m</span>
                                        </span>
                                    </div>
                                </div>

                                <!-- Actions -->
                                <div class="grid grid-cols-2 gap-2">
                                    <a href="{{ route('catalogue.show', $car->slug) }}" class="bg-slate-100 hover:bg-slate-200 text-navy-900 font-bold text-center py-2.5 rounded-xl text-xs transition-colors">
                                        Détails
                                    </a>
                                    <a href="{{ route('compare.add', $car->id) }}" class="bg-blue-50 hover:bg-blue-100 text-blue-600 font-bold text-center py-2.5 rounded-xl text-xs transition-colors">
                                        <i class="fa-solid fa-right-left"></i> Comparer
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-3 text-center py-24 text-slate-500 bg-white rounded-3xl shadow-sm border border-slate-100">
                        <i class="fa-solid fa-car-tunnel text-4xl text-slate-300 mb-4 block animate-pulse"></i>
                        <span>Aucun véhicule ne correspond à vos critères de recherche.</span>
                    </div>
                @endforelse
            </div>

            <!-- Pagination -->
            <div class="mt-8">
                {{ $cars->links() }}
            </div>
        </main>
    </div>
</div>
@endsection
