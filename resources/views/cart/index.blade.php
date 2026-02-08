@extends('layouts.app')

@section('content')
<div class="container mx-auto p-4">
    <h1 class="text-2xl font-bold mb-4">Your Cart</h1>

    @if($products->isEmpty())
        <div class="p-4 bg-white rounded shadow">Your cart is empty.</div>
    @else
        <div class="space-y-4">
            @foreach($products as $product)
                @php $qty = $cart[$product->id] ?? 1; @endphp
                <div class="flex items-center bg-white rounded shadow p-4">
                    @if($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-20 h-20 object-cover rounded mr-4">
                    @endif
                    <div class="flex-1">
                        <a href="{{ route('products.show', $product) }}" class="font-semibold text-lg">{{ $product->name }}</a>
                        <div class="text-sm text-gray-600">{{ $product->description }}</div>
                        <div class="mt-2 font-medium">EGP {{ number_format($product->price, 2) }}</div>
                        <div class="text-sm text-gray-500">Quantity: {{ $qty }}</div>
                    </div>
                    <form method="POST" action="{{ route('cart.remove', $product) }}" class="mr-4">
                        @csrf
                        <button type="submit" class="px-3 py-2 bg-red-600 text-white rounded">Remove one</button>
                    </form>
                </div>
            @endforeach

            <div class="p-4 bg-white rounded shadow flex items-center justify-between">
                <div class="text-lg font-semibold">Total: EGP {{ number_format($total, 2) }}</div>
                <form method="POST" action="{{ route('cart.checkout') }}">
                    @csrf
                    <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded">Checkout</button>
                </form>
            </div>
        </div>
    @endif
</div>
@endsection
