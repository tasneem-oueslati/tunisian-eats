<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl text-gray-800 leading-tight">
            Explorez la Gastronomie Tunisienne 🇹🇳
        </h2>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 py-8">
        <h1 class="text-4xl font-extrabold text-gray-900 mb-8 text-center">Notre Catalogue</h1>

        <div class="bg-gray-100 p-6 rounded-xl mb-10 shadow-sm">
            <form action="{{ route('catalogue') }}" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <input type="text" name="search" value="{{ request('search') }}" 
                       placeholder="Rechercher un produit..." class="p-2 border rounded-lg focus:ring-2 focus:ring-blue-500">

                <select name="category" class="p-2 border rounded-lg">
                    <option value="">Toutes les catégories</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>

                <select name="sort" class="p-2 border rounded-lg">
                    <option value="">Trier par</option>
                    <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>Prix croissant</option>
                    <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>Prix décroissant</option>
                </select>

                <button type="submit" class="bg-blue-600 text-white font-bold py-2 rounded-lg hover:bg-blue-700 transition">
                    Filtrer
                </button>
            </form>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            @forelse($products as $product)
                <div class="bg-white border rounded-xl overflow-hidden shadow hover:shadow-lg transition">
                    
                    <a href="{{ route('product.show', $product->id) }}">
                        <div class="h-48 bg-gray-200">
                            <img src="{{ $product->image_url }}" class="w-full h-full object-cover" alt="{{ $product->title }}">
                        </div>
                    </a>

                    <div class="p-4">
                        <span class="text-xs font-bold text-blue-500 uppercase">{{ $product->category->name ?? 'Tunisian Food' }}</span>
                        
                        <a href="{{ route('product.show', $product->id) }}">
                            <h2 class="text-lg font-bold text-gray-800 mt-1 hover:text-blue-600 cursor-pointer">{{ $product->title }}</h2>
                        </a>
                        
                        <p class="text-gray-600 text-sm mt-2 line-clamp-2">{{ $product->description }}</p>
                        
                        <div class="mt-4 flex items-center justify-between">
                            <span class="text-xl font-bold text-green-600">{{ number_format($product->price, 3) }} DT</span>
                            
                            <form action="{{ route('cart.add', $product->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="bg-yellow-500 text-white p-2 rounded-lg hover:bg-orange-600">
                                    Ajouter
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center py-12">
                    <p class="text-gray-500 text-xl">Aucun produit trouvé.</p>
                </div>
            @endforelse
        </div>
    </div>
</x-app-layout>