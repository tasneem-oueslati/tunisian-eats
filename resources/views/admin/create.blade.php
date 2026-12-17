<x-app-layout>
<div class="max-w-2xl mx-auto mt-10 bg-white p-8 rounded-lg shadow-md">
    <h2 class="text-2xl font-bold mb-6 text-gray-800">Ajouter un plat</h2>

    @if ($errors->any())
    <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4" role="alert">
        <p class="font-bold">Le formulaire contient des erreurs :</p>
        <ul>@foreach ($errors->all() as $error)<li>- {{ $error }}</li>@endforeach</ul>
    </div>
    @endif

    <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2">Nom du plat</label>
            <input type="text" name="title" value="{{ old('title') }}" class="w-full p-2 border rounded" placeholder="ex : Couscous" required>
        </div>
        <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2">Catégorie</label>
            <select name="category_id" class="w-full p-2 border rounded" required>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ (old('category_id') == $category->id) ? 'selected' : '' }}>{{ $category->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2">Prix (DT)</label>
            <input type="number" step="0.001" min="0" name="price" value="{{ old('price') }}" class="w-full p-2 border rounded" required>
        </div>
        <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2">Description</label>
            <textarea name="description" class="w-full p-2 border rounded" rows="4" required>{{ old('description') }}</textarea>
        </div>
        <div class="mb-6">
            <label class="block text-gray-700 font-bold mb-2">Photo (optionnelle)</label>
            <input type="file" name="image" accept="image/*" class="w-full text-gray-700">
        </div>
        <div class="flex justify-end gap-4 items-center">
            <a href="{{ route('admin.products') }}" class="text-gray-500 font-bold">Annuler</a>
            <button type="submit" class="bg-orange-600 text-white font-bold py-2 px-6 rounded hover:bg-orange-700 transition">Enregistrer</button>
        </div>
    </form>
</div>
</x-app-layout>
