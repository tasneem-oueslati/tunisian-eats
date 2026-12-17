<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

// L'accès admin est protégé une seule fois, par le middleware IsAdmin dans routes/web.php.
class AdminController extends Controller
{
    public function index()
    {
        $products = Product::with('category')->latest()->get();
        return view('admin.products', compact('products'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('admin.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'       => 'required|string|max:255',
            'price'       => 'required|numeric|min:0',
            'description' => 'required|string',
            'category_id' => 'required|exists:categories,id',
            'image'       => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        Product::create($data);

        return redirect()->route('admin.products')->with('success', 'Plat ajouté au menu !');
    }

    public function edit(Product $product)
    {
        $categories = Category::all();
        return view('admin.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'title'       => 'required|string|max:255',
            'price'       => 'required|numeric|min:0',
            'description' => 'required|string',
            'category_id' => 'required|exists:categories,id',
            'image'       => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
        ]);

        if ($request->hasFile('image')) {
            $this->deleteStoredImage($product);
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        $product->update($data);

        return redirect()->route('admin.products')->with('success', 'Plat mis à jour !');
    }

    public function destroy(Product $product)
    {
        try {
            $this->deleteStoredImage($product);
            $product->delete();
        } catch (QueryException $e) {
            // order_items.product_id n'a pas de cascade : un plat déjà commandé ne peut pas être supprimé.
            return redirect()->back()->with('error', 'Ce plat figure dans des commandes, il ne peut pas être supprimé.');
        }

        return redirect()->back()->with('success', 'Plat supprimé.');
    }

    public function orders()
    {
        $orders = Order::with('items.product')->latest()->get();
        return view('admin.orders', ['orders' => $orders, 'statuses' => Order::STATUSES]);
    }

    public function updateOrder(Request $request, Order $order)
    {
        $data = $request->validate([
            'status' => 'required|in:' . implode(',', Order::STATUSES),
        ]);

        $order->update($data);

        return redirect()->back()->with('success', 'Statut de la commande mis à jour.');
    }

    private function deleteStoredImage(Product $product): void
    {
        $isLocalFile = $product->image && !preg_match('#^https?://#', $product->image);
        if ($isLocalFile) {
            Storage::disk('public')->delete($product->image);
        }
    }
}
