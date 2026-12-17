<x-app-layout>
<div class="max-w-7xl mx-auto py-10 px-4">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">Suivi des commandes 🧾</h1>

    <div class="bg-white shadow rounded-lg overflow-hidden">
        <table class="min-w-full">
            <thead class="bg-orange-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-bold text-orange-800 uppercase">N°</th>
                    <th class="px-6 py-3 text-left text-xs font-bold text-orange-800 uppercase">Client</th>
                    <th class="px-6 py-3 text-left text-xs font-bold text-orange-800 uppercase">Plats</th>
                    <th class="px-6 py-3 text-left text-xs font-bold text-orange-800 uppercase">Total</th>
                    <th class="px-6 py-3 text-left text-xs font-bold text-orange-800 uppercase">Date</th>
                    <th class="px-6 py-3 text-left text-xs font-bold text-orange-800 uppercase">Statut</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($orders as $order)
                <tr class="align-top">
                    <td class="px-6 py-4 font-bold">#{{ $order->id }}</td>
                    <td class="px-6 py-4">
                        <div class="font-medium">{{ $order->customer_name }}</div>
                        <div class="text-xs text-gray-500">{{ $order->customer_phone }}</div>
                    </td>
                    <td class="px-6 py-4 text-sm">
                        @foreach($order->items as $item)
                            <div>{{ $item->quantity }} × {{ $item->product->title ?? 'Plat supprimé' }}</div>
                        @endforeach
                    </td>
                    <td class="px-6 py-4 font-bold text-green-600">{{ number_format($order->total_price, 3) }} DT</td>
                    <td class="px-6 py-4 text-sm text-gray-500">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                    <td class="px-6 py-4">
                        <form action="{{ route('admin.orders.update', $order) }}" method="POST" class="flex gap-2">
                            @csrf @method('PATCH')
                            <select name="status" class="border rounded p-1 text-sm">
                                @foreach($statuses as $s)
                                    <option value="{{ $s }}" {{ ($order->status === $s) ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                                @endforeach
                            </select>
                            <button class="bg-gray-900 text-white text-xs px-3 rounded hover:bg-orange-600">OK</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="p-12 text-center text-gray-400 italic">Aucune commande pour le moment.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
</x-app-layout>
