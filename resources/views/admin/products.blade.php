<x-app-layout>
<div class="pb-20">
    <div class="max-w-7xl mx-auto py-10 px-4">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-black text-gray-800 border-l-8 border-orange-600 pl-4">Gestion du catalogue 🥣</h1>
            <a href="{{ route('admin.products.create') }}" class="bg-orange-600 hover:bg-orange-700 text-white font-bold py-2 px-6 rounded-full shadow-lg">
                + Ajouter un plat
            </a>
        </div>

        <div class="bg-white shadow-xl rounded-2xl overflow-hidden border border-gray-100">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase">Image</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase">Plat</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase">Catégorie</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase">Prix</th>
                        <th class="px-6 py-4 text-center text-xs font-bold text-gray-500 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($products as $product)
                    <tr class="hover:bg-orange-50">
                        <td class="px-6 py-4"><img src="{{ $product->image_url }}" alt="{{ $product->title }}" class="w-16 h-16 rounded-lg object-cover border"></td>
                        <td class="px-6 py-4 text-sm font-bold text-gray-900">{{ $product->title }}</td>
                        <td class="px-6 py-4 text-sm text-gray-500">{{ $product->category->name ?? '—' }}</td>
                        <td class="px-6 py-4 text-sm font-extrabold text-orange-600">{{ number_format($product->price, 3) }} DT</td>
                        <td class="px-6 py-4 text-center text-sm">
                            <div class="flex justify-center space-x-4">
                                <a href="{{ route('admin.products.edit', $product) }}" class="text-blue-600 bg-blue-50 px-3 py-1 rounded-md hover:text-blue-900">Modifier</a>
                                <form action="{{ route('admin.products.destroy', $product) }}" method="POST" onsubmit="return confirm('Supprimer ce plat de la carte ?');">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-red-600 bg-red-50 px-3 py-1 rounded-md hover:text-red-900">Supprimer</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="p-20 text-center text-gray-400 italic">Le catalogue est vide. Ajoutez votre premier plat !</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
</x-app-layout>
