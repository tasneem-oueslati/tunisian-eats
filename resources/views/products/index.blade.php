<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <script src="https://cdn.tailwindcss.com"></script>

    <div class="max-w-6xl mx-auto p-8">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-bold">Gestion des Produits</h1>
            <a href="{{ route('products.create') }}" class="bg-green-500 text-white px-4 py-2 rounded shadow">+ Nouveau Produit</a>
        </div>

            @if(session('success'))
                <div class="bg-green-100 text-green-700 p-3 mb-4 rounded">{{ session('success') }}</div>
            @endif

        <table class="w-full border-collapse bg-white shadow rounded-lg overflow-hidden">
            <thead class="bg-gray-100">
                <tr>
                    <th class="p-4 text-left">Image</th>
                    <th class="p-4 text-left">Titre</th>
                    <th class="p-4 text-left">Catégorie</th>
                    <th class="p-4 text-left">Prix</th>
                    <th class="p-4 text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($products as $product)
                <tr class="border-t">
                    <td class="p-4">
                        @if($product->image)
                            <img src="{{ asset('storage/' . $product->image) }}" class="w-16 h-16 object-cover rounded">
                        @else
                            <span class="text-gray-400 text-xs">No image</span>
                        @endif
                    </td>
                    <td class="p-4 font-semibold">{{ $product->title }}</td>
                    <td class="p-4">{{ $product->category->name }}</td>
                    <td class="p-4 text-blue-600 font-bold">{{ $product->price }} DT</td>
                    <td class="p-4 text-center">
                        <form action="{{ route('products.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Supprimer ce produit ?')">
                            @csrf
                            @method('DELETE')
                            <button class="text-red-500 hover:underline">Supprimer</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</body>
</html>