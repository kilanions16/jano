<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Product;
class OrderController extends Controller
{
    // Afficher le formulaire de commande
    public function create()
    {
        $cartItems = auth()->user()->cartItems()->with('brand')->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index');
        }

        $total = 0;

        foreach ($cartItems as $item) {
            $total += $item->price * $item->pivot->quantity;
        }

        return view('orders.create', compact('cartItems', 'total'));
    }

    // Enregistrer la commande
    public function store(Request $request)
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'address' => 'required|string|max:255',
            'city' => 'required|string|max:100',
        ]);

        $cartItems = auth()->user()->cartItems()->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index');
        }
        foreach ($cartItems as $item) {
    $product = Product::findOrFail($item->id);

    if ($product->stock < $item->pivot->quantity) {
        return redirect()->route('cart.index')
                         ->with('error', 'Insufficient stock for ' . $item->name);
    }
}

        DB::transaction(function () use ($validated, $cartItems) {

            $total = 0;

            foreach ($cartItems as $item) {
                $total += $item->price * $item->pivot->quantity;
            }

            $order = Order::create([
                'user_id' => auth()->id(),
                'full_name' => $validated['full_name'],
                'phone' => $validated['phone'],
                'address' => $validated['address'],
                'city' => $validated['city'],
                'total' => $total,
                'status' => 'pending',
            ]);

            foreach ($cartItems as $item) {

    $product = Product::findOrFail($item->id);

    // Enregistrer le produit dans la commande
    OrderItem::create([
        'order_id' => $order->id,
        'product_id' => $item->id,
        'quantity' => $item->pivot->quantity,
        'price' => $item->price,
    ]);

    // Diminuer le stock
    $product->decrement('stock', $item->pivot->quantity);
}

            auth()->user()->cartItems()->detach();
        });

        return redirect()->route('home')
                         ->with('success', 'Your order has been placed successfully.');
    }
}
