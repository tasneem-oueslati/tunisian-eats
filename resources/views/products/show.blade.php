<x-app-layout>
<div class="max-w-5xl mx-auto px-4 py-8">
    <a href="{{ route('catalogue') }}" class="text-orange-600 font-bold">← Retour au menu</a>

    <div class="flex flex-col md:flex-row gap-12 bg-white p-8 rounded-3xl shadow-xl mt-4">
        <div class="md:w-1/2">
            <img src="{{ $product->image_url }}" class="rounded-2xl shadow-md w-full h-[400px] object-cover" alt="{{ $product->title }}">
        </div>
        <div class="md:w-1/2">
            <span class="bg-orange-100 text-orange-700 px-3 py-1 rounded-full text-sm font-bold uppercase">{{ $product->category->name ?? 'Spécialité' }}</span>
            <h1 class="text-4xl font-black text-gray-900 mt-4">{{ $product->title }}</h1>
            <p class="text-gray-600 mt-6 text-lg leading-relaxed">{{ $product->description }}</p>
            <div class="mt-10 flex items-center justify-between border-t pt-6">
                <span class="text-3xl font-black text-gray-900">{{ number_format($product->price, 3) }} DT</span>
                <form action="{{ route('cart.add', $product->id) }}" method="POST">
                    @csrf
                    <button class="bg-orange-600 text-white px-10 py-4 rounded-full font-bold hover:bg-orange-700 transition shadow-lg">Ajouter au panier</button>
                </form>
            </div>
        </div>
    </div>

    <div class="mt-12 bg-white p-8 rounded-3xl shadow-lg border border-gray-100">
        <h2 class="text-2xl font-bold mb-6">Avis et commentaires</h2>

        @auth
        <form action="{{ route('product.comment', $product->id) }}" method="POST" class="mb-8">
            @csrf
            <textarea name="comment" rows="3" class="w-full p-4 border rounded-xl focus:ring-2 focus:ring-orange-500 outline-none" placeholder="Laissez un avis sur ce plat...">{{ old('comment') }}</textarea>
            @error('comment')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            <button type="submit" class="mt-3 bg-gray-900 text-white px-6 py-2 rounded-lg font-bold hover:bg-orange-600 transition">Publier l'avis</button>
        </form>
        @else
        <p class="bg-gray-100 p-4 rounded-lg text-sm text-gray-600 mb-6">
            <a href="{{ route('login') }}" class="text-orange-600 font-bold underline">Connectez-vous</a> pour laisser un commentaire.
        </p>
        @endauth

        <div class="space-y-6">
            @forelse($product->comments as $comment)
                <div class="border-b pb-4">
                    <div class="flex items-center gap-2 mb-2">
                        <span class="font-bold text-gray-900">{{ $comment->user->name ?? 'Client' }}</span>
                        <span class="text-gray-400 text-xs">{{ $comment->created_at->diffForHumans() }}</span>
                    </div>
                    <p class="text-gray-600">{{ $comment->content }}</p>
                </div>
            @empty
                <p class="text-gray-500 italic">Soyez le premier à donner votre avis sur ce plat !</p>
            @endforelse
        </div>
    </div>
</div>
</x-app-layout>
