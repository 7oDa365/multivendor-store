<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function index(Request $request)
    {
        $cart = $request->session()->get('cart', []);

        if (empty($cart)) {
            $products = collect();
            $total = 0;
        } else {
            $products = Product::whereIn('id', array_keys($cart))->with('user')->get();
            $total = 0;
            foreach ($products as $p) {
                $qty = $cart[$p->id] ?? 0;
                $total += $p->price * $qty;
            }
        }

        return view('cart.index', compact('products', 'total', 'cart'));
    }

    public function add(Request $request, Product $product)
    {
        if (! Auth::check()) {
            return redirect()->route('login.user');
        }

        if (Auth::id() === $product->user_id) {
            return back()->with('error', 'You cannot add your own product to the cart.');
        }

        // total in cart 
        $cart = $request->session()->get('cart', []);
        $cartProductIds = array_keys($cart);
        $currentTotal = 0;
        if (! empty($cartProductIds)) {
            // Quantities
            $productsForTotal = Product::whereIn('id', $cartProductIds)->get();
            foreach ($productsForTotal as $p) {
                $qty = $cart[$p->id] ?? 0;
                $currentTotal += $p->price * $qty;
            }
        }

        $user = Auth::user();
        $addedPrice = $product->price;
        if ($user->balance < $addedPrice) {
            return back()->with('error', 'Insufficient balance to add this product to the cart.');
        }

        // calculation 
        $user->balance -= $addedPrice;
        $user->save();

        $qty = $cart[$product->id] ?? 0;
        $qty++;
        $cart[$product->id] = $qty; // store quantity
        $request->session()->put('cart', $cart);

        $reserved = $request->session()->get('reserved', []);
        if (isset($reserved[$product->id])) {
            $reserved[$product->id]['price'] += $addedPrice;
            $reserved[$product->id]['quantity'] = $qty;
        } else {
            $reserved[$product->id] = [
                'price' => $addedPrice,
                'seller_id' => $product->user_id,
                'quantity' => $qty,
            ];
        }
        $request->session()->put('reserved', $reserved);

        return back()->with('success', 'Product added to cart and amount reserved.');
    }

    public function remove(Request $request, Product $product)
    {
        $cart = $request->session()->get('cart', []);
        if (isset($cart[$product->id])) {
            $cart[$product->id]--;
            if ($cart[$product->id] <= 0) {
                unset($cart[$product->id]);
            }
            $request->session()->put('cart', $cart);
        }

        $reserved = $request->session()->get('reserved', []);
        if (isset($reserved[$product->id])) {
            // refund buyer one unit price
            $refundAmount = $product->price;
            $user = Auth::user();
            $user->balance += $refundAmount;
            $user->save();

            $reserved[$product->id]['price'] -= $refundAmount;
            $reserved[$product->id]['quantity'] = max(0, ($reserved[$product->id]['quantity'] ?? 1) - 1);
            if ($reserved[$product->id]['quantity'] <= 0) {
                unset($reserved[$product->id]);
            }
            $request->session()->put('reserved', $reserved);
        }

        return back()->with('success', 'Product removed from cart. Amount refunded if reserved.');
    }

    public function checkout(Request $request)
    {
        $user = Auth::user();
        if (! $user) {
            return redirect()->route('login.user');
        }
        $cart = $request->session()->get('cart', []);
        if (empty($cart)) {
            return back()->with('error', 'Your cart is empty.');
        }

        $reserved = $request->session()->get('reserved', []);
        // If reserved exists, use reserved amounts; otherwise fallback to previous behavior
        if (! empty($reserved)) {
           
            foreach ($reserved as $productId => $data) {
                $product = Product::with('user')->find($productId);
                if (! $product) {
                    continue;
                }
                $seller = $product->user;
                if ($seller) {
                    $seller->balance += $data['price'];
                    $seller->save();
                }
               // Keep product available again 
            }

            // Clear cart and reserved
            $request->session()->forget('cart');
            $request->session()->forget('reserved');

            return redirect()->route('dashboard')->with('success', 'Checkout completed successfully.');
        }

        // Fallback: no reserved payments present — perform old behavior
        $products = Product::whereIn('id', array_keys($cart))->with('user')->get();
        $total = $products->sum('price');

        if ($user->balance < $total) {
            return back()->with('error', 'Insufficient balance for checkout.');
        }

        // Calculte total from buyer
        $user->balance -= $total;
        $user->save();

        // Pay each seller but keep the products available
        foreach ($products as $product) {
            if ($product->user) {
                $seller = $product->user;
                $seller->balance += $product->price;
                $seller->save();
            }
           
        }

        // Clear cart
        $request->session()->forget('cart');

        return redirect()->route('dashboard')->with('success', 'Checkout completed successfully.');
    }
}
