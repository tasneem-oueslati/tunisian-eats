<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Comment;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $products = Product::with('category')
            ->when($request->filled('search'), function ($q) use ($request) {
                $q->where('title', 'LIKE', '%' . $request->search . '%');
            })
            ->when($request->filled('category'), function ($q) use ($request) {
                $q->where('category_id', $request->category);
            })
            ->when($request->sort === 'price_asc', fn ($q) => $q->orderBy('price', 'asc'))
            ->when($request->sort === 'price_desc', fn ($q) => $q->orderBy('price', 'desc'))
            ->when(!in_array($request->sort, ['price_asc', 'price_desc']), fn ($q) => $q->latest())
            ->get();

        $categories = Category::all();

        return view('shop', compact('products', 'categories'));
    }

    public function show($id)
    {
        $product = Product::with(['category', 'comments.user'])->findOrFail($id);
        return view('products.show', compact('product'));
    }

    public function addComment(Request $request, $id)
    {
        $request->validate(['comment' => 'required|min:3|max:1000']);

        $product = Product::findOrFail($id);

        Comment::create([
            'user_id'    => auth()->id(),
            'product_id' => $product->id,
            'content'    => $request->comment,
        ]);

        return redirect()->back()->with('success', 'Votre avis a été enregistré !');
    }
}
