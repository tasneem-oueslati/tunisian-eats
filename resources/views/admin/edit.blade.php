<x-app-layout>
<div class="py-12">
    <div class="max-w-3xl mx-auto bg-white p-8 rounded-2xl shadow-lg border border-gray-100">
        <h2 class="text-2xl font-black text-gray-800 mb-6">Modifier : <span class="text-orange-600">{{ $product->title }}</span></h2>

        @if ($errors->any())
        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4">
            <ul>@foreach ($errors->all() as $error)<li>- {{ $error }}</li>@endforeach</ul>
        </div>
        @endif

        <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data">
            @csrf @method('PUT')
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-bold text-gray-700">Nom du plat</label>
                    <input type="text" name="title" value="{{ old('title', $product->title) }}" class="w-full border-gray-300 rounded-lg shadow-sm" required>
                </div>
                <div>
                    <label class="block text-sm font-bold text-gray-700">Catégorie</label>
                    <select name="category_id" class="w-full border-gray-300 rounded-lg shadow-sm">
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ (old('category_id', $product->category_id) == $category->id) ? 'selected' : '' }}>{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-bold text-gray-700">Prix (DT)</label>
                    <input type="number" step="0.001" min="0" name="price" value="{{ old('price', $product->price) }}" class="w-full border-gray-300 rounded-lg shadow-sm" required>
                </div>
                <div>
                    <label class="block text-sm font-bold text-gray-700">Description</label>
                    <textarea name="description" rows="3" class="w-full border-gray-300 rounded-lg shadow-sm" required>{{ old('description', $product->description) }}</textarea>
                </div>
                <div>
                    <label class="block text-sm font-bold text-gray-700">Photo</label>
                    <div class="mt-2 flex items-center space-x-4">
                        <img src="{{ $product->image_url }}" class="w-20 h-20 rounded-lg object-cover border" alt="">
                        <input type="file" name="image" accept="image/*" class="text-sm text-gray-500">
                    </div>
                </div>
            </div>
            <div class="mt-8 flex justify-end space-x-4 items-center">
                <a href="{{ route('admin.products') }}" class="text-gray-500 font-bold">Annuler</a>
                <button type="submit" class="bg-orange-600 text-white font-bold py-2 px-6 rounded-lg hover:bg-orange-700 shadow-md">Sauvegarder</button>
            </div>
        </form>
    </div>
</div>
</x-app-layout>
