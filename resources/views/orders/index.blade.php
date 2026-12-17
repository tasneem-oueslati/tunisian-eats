<x-app-layout>
<div class="max-w-4xl mx-auto py-10 px-4">
    <h1 class="text-3xl font-bold mb-8 text-gray-800">Mes commandes 🧾</h1>

    @forelse($orders as $order)
        <div class="bg-white rounded-xl shadow mb-6 overflow-hidden">
            <div class="flex justify-between items-center px-6 py-4 bg-orange-50">
                <div>
                    <span class="font-bold">Commande n°{{ $order->id }}</span>
                    <span class="text-sm text-gray-500 ml-3">{{ $order->created_at->format('d/m/Y H:i') }}</span>
                </div>
                @php
                    $colors = ['en attente' => 'bg-yellow-100 text-yellow-800', 'en préparation' => 'bg-blue-100 text-blue-800', 'livré' => 'bg-green-100 text-green-800', 'annulé' => 'bg-red-100 text-red-800'];
                @endphp
                <span class="px-3 py-1 rounded-full text-xs font-bold {{ $colors[$order->status] ?? 'bg-gray-100 text-gray-700' }}">{{ ucfirst($order->status) }}</span>
            </div>
            <ul class="divide-y">
                @foreach($order->items as $item)
                    <li class="px-6 py-3 flex justify-between text-sm">
                        <span>{{ $item->quantity }} × {{ $item->product->title ?? 'Plat supprimé' }}</span>
                        <span class="text-gray-600">{{ number_format($item->price * $item->quantity, 3) }} DT</span>
                    </li>
                @endforeach
            </ul>
            <div class="px-6 py-3 text-right font-bold">Total : <span class="text-green-600">{{ number_format($order->total_price, 3) }} DT</span></div>
        </div>
    @empty
        <div class="text-center py-16 bg-white rounded-lg shadow">
            <p class="text-gray-600 mb-4">Vous n'avez pas encore passé de commande.</p>
            <a href="{{ route('catalogue') }}" class="bg-orange-600 text-white px-6 py-2 rounded hover:bg-orange-700">Voir le menu</a>
        </div>
    @endforelse
</div>
</x-app-layout>
