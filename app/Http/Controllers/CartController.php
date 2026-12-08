<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    // Afficher le panier
    public function index()
    {
        $cartItems = auth()->user()->cartItems()->with('brand')->get();

        return view('cart.index', compact('cartItems'));
    }

    // Ajouter un produit au panier
    public function add($id)
    {
        $product = Product::findOrFail($id);

        $cart = auth()->user()->cartItems();

        $existingProduct = $cart->where('product_id', $id)->first();

        if ($existingProduct) {
            $cart->updateExistingPivot($id, [
                'quantity' => $existingProduct->pivot->quantity + 1
            ]);
        } else {
            $cart->attach($id, ['quantity' => 1]);
        }

        return redirect()->route('cart.index')
                         ->with('success', 'Product added to your bag.');
    }

    // Modifier la quantité
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        auth()->user()->cartItems()->updateExistingPivot($id, [
            'quantity' => $validated['quantity']
        ]);

        return redirect()->route('cart.index');
    }

    // Supprimer un produit
    public function remove($id)
    {
        auth()->user()->cartItems()->detach($id);

        return redirect()->route('cart.index');
    }
}
