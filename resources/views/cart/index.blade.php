<x-app-layout>
<div class="max-w-5xl mx-auto py-10 px-4">
    <h1 class="text-3xl font-bold mb-8 text-gray-800">Mon Panier 🛒</h1>

    @if(count($cart) > 0)
        <div class="bg-white rounded-lg shadow-lg overflow-hidden">
            <table class="w-full text-left">
                <thead class="bg-gray-100 border-b">
                    <tr>
                        <th class="px-6 py-4">Plat</th>
                        <th class="px-6 py-4 text-center">Quantité</th>
                        <th class="px-6 py-4 text-right">Prix unitaire</th>
                        <th class="px-6 py-4 text-right">Total</th>
                        <th class="px-6 py-4"></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($cart as $id => $item)
                    <tr class="border-b hover:bg-gray-50">
                        <td class="px-6 py-4 flex items-center">
                            <img src="{{ $item['image'] }}" class="w-16 h-16 object-cover rounded mr-4" alt="">
                            <span class="font-semibold">{{ $item['title'] }}</span>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <form action="{{ route('cart.update') }}" method="POST" class="inline-flex items-center gap-2">
                                @csrf @method('PATCH')
                                <input type="hidden" name="id" value="{{ $id }}">
                                <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="1" max="50"
                                       class="w-16 border rounded p-1 text-center" onchange="this.form.submit()">
                            </form>
                        </td>
                        <td class="px-6 py-4 text-right">{{ number_format($item['price'], 3) }} DT</td>
                        <td class="px-6 py-4 text-right font-bold text-blue-600">{{ number_format($item['price'] * $item['quantity'], 3) }} DT</td>
                        <td class="px-6 py-4 text-center">
                            <form action="{{ route('cart.remove') }}" method="POST">
                                @csrf @method('DELETE')
                                <input type="hidden" name="id" value="{{ $id }}">
                                <button type="submit" class="text-red-500 hover:text-red-700" title="Retirer">🗑️</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="p-6 bg-gray-50 md:flex justify-between items-start gap-8">
                <a href="{{ route('catalogue') }}" class="text-blue-600 hover:underline">← Continuer mes achats</a>

                <div class="md:w-96 mt-6 md:mt-0">
                    <p class="text-xl font-bold text-right">Total : <span class="text-green-600">{{ number_format($total, 3) }} DT</span></p>

                    @auth
                        <form action="{{ route('checkout') }}" method="POST" class="mt-4">
                            @csrf
                            <label class="block text-sm font-bold text-gray-700 mb-1">Téléphone pour la livraison</label>
                            <input type="tel" name="customer_phone" value="{{ old('customer_phone') }}" placeholder="ex : 29 531 001"
                                   class="w-full border rounded-lg p-2 @error('customer_phone') border-red-500 @enderror" required>
                            @error('customer_phone')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                            <p class="text-xs text-gray-500 mt-2">Paiement à la livraison.</p>
                            <button type="submit" class="mt-4 w-full bg-green-600 text-white px-8 py-3 rounded-lg font-bold hover:bg-green-700 transition">
                                Valider la commande
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="mt-4 block text-center bg-orange-600 text-white px-8 py-3 rounded-lg font-bold hover:bg-orange-700 transition">
                            Connectez-vous pour commander
                        </a>
                        <p class="text-xs text-gray-500 mt-2 text-right">Votre panier est conservé.</p>
                    @endauth
                </div>
            </div>
        </div>
    @else
        <div class="text-center py-20 bg-white rounded-lg shadow">
            <p class="text-xl text-gray-600 mb-4">Votre panier est vide... pour l'instant ! 😋</p>
            <a href="{{ route('catalogue') }}" class="bg-orange-600 text-white px-6 py-2 rounded shadow hover:bg-orange-700">Voir le menu</a>
        </div>
    @endif
</div>
</x-app-layout>
