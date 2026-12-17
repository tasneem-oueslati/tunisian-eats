<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <nav class="bg-white shadow-lg mb-8">
        <div class="max-w-6xl mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <div>
                    <a href="{{ url('/catalogue') }}" class="text-2xl font-black text-orange-600 tracking-tighter">
                        TUNISIAN <span class="text-gray-800">EATS</span> 🇹🇳
                    </a>
                </div>

                <div class="flex items-center space-x-8 font-bold text-gray-700">
                    <a href="{{ url('/catalogue') }}" class="hover:text-orange-600 transition">Catalogue</a>
                    
                    <a href="{{ route('cart.index') }}" class="relative group flex items-center text-orange-600 bg-orange-50 px-4 py-2 rounded-full border border-orange-100 hover:bg-orange-100 transition">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                        Panier
                        @if(session('cart'))
                            <span class="ml-2 bg-orange-600 text-white text-xs rounded-full px-2 py-1">
                                {{ count(session('cart')) }}
                            </span>
                        @endif
                    </a>
                </div>
            </div>
        </div>
    </nav>
    @if(session('success'))
        <div class="max-w-6xl mx-auto px-4 mt-4">
            <div class="bg-green-500 text-white px-6 py-4 rounded-lg shadow-lg flex justify-between items-center animate-bounce">
                <span>✨ {{ session('success') }}</span>
                <button onclick="this.parentElement.remove()" class="font-bold">&times;</button>
            </div>
        </div>
    @endif
    @if(session('success'))
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4 mx-6 mt-4" role="alert">
        <strong class="font-bold">Succès!</strong>
        <span class="block sm:inline">{{ session('success') }}</span>
    </div>
@endif
    <script src="https://cdn.tailwindcss.com"></script>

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
                <div class="h-48 bg-gray-200">
                    @if($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}" class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full flex items-center justify-center text-gray-400">Pas d'image</div>
                    @endif
                </div>

                <div class="p-4">
                    <span class="text-xs font-bold text-blue-500 uppercase">{{ $product->category->name }}</span>
                    <h2 class="text-lg font-bold text-gray-800 mt-1">{{ $product->title }}</h2>
                    <p class="text-gray-600 text-sm mt-2 line-clamp-2">{{ $product->description }}</p>
                    
                    <div class="mt-4 flex items-center justify-between">
                        <span class="text-xl font-bold text-green-600">{{ number_format($product->price, 3) }} DT</span>
                        
                        <form action="{{ route('cart.add', $product->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="bg-orange-500 text-white p-2 px-4 rounded-lg hover:bg-orange-600 flex items-center gap-2 transition">
                                <span>🛒</span> Ajouter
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

</body>
</html>
