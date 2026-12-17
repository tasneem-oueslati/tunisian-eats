<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    public function index()
    {
        $cart = session('cart', []);
        $total = collect($cart)->sum(fn ($i) => $i['price'] * $i['quantity']);

        return view('cart.index', compact('cart', 'total'));
    }

    public function add($id)
    {
        $product = Product::findOrFail($id);
        $cart = session('cart', []);

        if (isset($cart[$id])) {
            $cart[$id]['quantity']++;
        } else {
            $cart[$id] = [
                'title'    => $product->title,
                'quantity' => 1,
                'price'    => $product->price,
                'image'    => $product->image_url,
            ];
        }

        session(['cart' => $cart]);

        return redirect()->back()->with('success', 'Le plat a été ajouté au panier !');
    }

    public function update(Request $request)
    {
        $request->validate([
            'id'       => 'required',
            'quantity' => 'required|integer|min:1|max:50',
        ]);

        $cart = session('cart', []);
        if (isset($cart[$request->id])) {
            $cart[$request->id]['quantity'] = (int) $request->quantity;
            session(['cart' => $cart]);
        }

        return redirect()->route('cart.index');
    }

    public function remove(Request $request)
    {
        $cart = session('cart', []);
        unset($cart[$request->id]);
        session(['cart' => $cart]);

        return redirect()->route('cart.index')->with('success', 'Plat retiré du panier.');
    }

    public function checkout(Request $request)
    {
        $data = $request->validate([
            'customer_phone' => ['required', 'regex:/^[0-9 +]{8,15}$/'],
        ], [
            'customer_phone.required' => 'Le numéro de téléphone est obligatoire pour la livraison.',
            'customer_phone.regex'    => 'Numéro de téléphone invalide.',
        ]);

        $cart = session('cart', []);
        if (empty($cart)) {
            return redirect()->route('catalogue')->with('error', 'Votre panier est vide !');
        }

        // On relit les prix en base : on ne fait jamais confiance au prix stocké en session.
        $products = Product::whereIn('id', array_keys($cart))->get()->keyBy('id');

        $order = DB::transaction(function () use ($cart, $products, $data) {
            $total = 0;
            foreach ($cart as $id => $line) {
                if (isset($products[$id])) {
                    $total += $products[$id]->price * $line['quantity'];
                }
            }

            $order = Order::create([
                'user_id'        => auth()->id(),
                'customer_name'  => auth()->user()->name,
                'customer_phone' => $data['customer_phone'],
                'total_price'    => $total,
                'status'         => 'en attente',
            ]);

            foreach ($cart as $id => $line) {
                if (!isset($products[$id])) {
                    continue; // plat supprimé entre-temps
                }
                OrderItem::create([
                    'order_id'   => $order->id,
                    'product_id' => $id,
                    'quantity'   => $line['quantity'],
                    'price'      => $products[$id]->price,
                ]);
            }

            return $order;
        });

        session()->forget('cart');

        return redirect()->route('orders.index')
            ->with('success', 'Commande n°' . $order->id . ' enregistrée ! Elle sera livrée dans environ 30 minutes.');
    }
}
