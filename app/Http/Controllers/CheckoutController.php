<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        
        if (empty($cart)) {
            return redirect()->route('cart.index')->withErrors(['error' => 'Your cart is empty']);
        }
        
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
        
        $tax = $total * 0.10;
        $shipping = $total > 50 ? 0 : 10;
        $grandTotal = $total + $tax + $shipping;
        
        return view('checkout.index', compact('cartItems', 'total', 'tax', 'shipping', 'grandTotal'));
    }
    
    public function process(Request $request)
    {
        $validated = $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'required|email',
            'customer_phone' => 'required|string|max:20',
            'shipping_address' => 'required|string',
            'shipping_city' => 'required|string|max:100',
            'shipping_state' => 'required|string|max:100',
            'shipping_zip' => 'required|string|max:20',
            'payment_method' => 'required|in:credit_card,paypal,bank_transfer,cash_on_delivery'
        ]);
        
        $cart = session()->get('cart', []);
        
        if (empty($cart)) {
            return redirect()->route('cart.index')->withErrors(['error' => 'Your cart is empty']);
        }
        
        $total = 0;
        $orderItems = [];
        
        foreach ($cart as $id => $quantity) {
            $product = Product::find($id);
            
            if (!$product || !$product->active || $product->stock < $quantity) {
                return back()->withErrors(['error' => 'Some products are no longer available']);
            }
            
            $orderItems[] = [
                'product_id' => $product->id,
                'quantity' => $quantity,
                'price' => $product->price,
                'subtotal' => $product->price * $quantity
            ];
            
            $total += $product->price * $quantity;
        }
        
        $tax = $total * 0.10;
        $shipping = $total > 50 ? 0 : 10;
        $grandTotal = $total + $tax + $shipping;
        
        $order = Order::create([
            'customer_name' => $validated['customer_name'],
            'customer_email' => $validated['customer_email'],
            'customer_phone' => $validated['customer_phone'],
            'shipping_address' => $validated['shipping_address'],
            'shipping_city' => $validated['shipping_city'],
            'shipping_state' => $validated['shipping_state'],
            'shipping_zip' => $validated['shipping_zip'],
            'payment_method' => $validated['payment_method'],
            'subtotal' => $total,
            'tax' => $tax,
            'shipping' => $shipping,
            'total' => $grandTotal,
            'status' => 'pending',
            'order_number' => 'ORD-' . strtoupper(uniqid())
        ]);
        
        foreach ($orderItems as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item['product_id'],
                'quantity' => $item['quantity'],
                'price' => $item['price'],
                'subtotal' => $item['subtotal']
            ]);
            
            $product = Product::find($item['product_id']);
            $product->stock -= $item['quantity'];
            $product->save();
        }
        
        session()->forget('cart');
        
        return redirect()->route('checkout.success', $order->id);
    }
    
    public function success($orderId)
    {
        $order = Order::with('items.product')->findOrFail($orderId);
        return view('checkout.success', compact('order'));
    }
}