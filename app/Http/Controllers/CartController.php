<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        $total = 0;
        $cartItems = [];
        
        foreach ($cart as $id => $quantity) {
            $product = Product::find($id);
            if ($product && $product->active && $product->stock >= $quantity) {
                $cartItems[] = [
                    'product' => $product,
                    'quantity' => $quantity,
                    'subtotal' => $product->price * $quantity
                ];
                $total += $product->price * $quantity;
            }
        }
        
        return view('cart.index', compact('cartItems', 'total'));
    }
    
    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1'
        ]);
        
        $product = Product::findOrFail($request->product_id);
        
        if (!$product->active) {
            return back()->withErrors(['error' => 'Product is not available']);
        }
        
        $cart = session()->get('cart', []);
        $currentQuantity = isset($cart[$product->id]) ? $cart[$product->id] : 0;
        $newQuantity = $currentQuantity + $request->quantity;
        
        if ($newQuantity > $product->stock) {
            return back()->withErrors(['error' => 'Not enough stock available']);
        }
        
        $cart[$product->id] = $newQuantity;
        session()->put('cart', $cart);
        
        return back()->with('success', 'Product added to cart!');
    }
    
    public function update(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1'
        ]);
        
        $product = Product::findOrFail($request->product_id);
        
        if ($request->quantity > $product->stock) {
            return back()->withErrors(['error' => 'Not enough stock available']);
        }
        
        $cart = session()->get('cart', []);
        $cart[$product->id] = $request->quantity;
        session()->put('cart', $cart);
        
        return back()->with('success', 'Cart updated!');
    }
    
    public function remove(Request $request)
    {
        $request->validate(['product_id' => 'required']);
        
        $cart = session()->get('cart', []);
        unset($cart[$request->product_id]);
        session()->put('cart', $cart);
        
        return back()->with('success', 'Product removed from cart');
    }
    
    public function clear()
    {
        session()->forget('cart');
        return redirect()->route('cart.index')->with('success', 'Cart cleared');
    }
}