<x-public-layout>
    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
        <div class="p-6 text-gray-900">
            @if($product->image)
                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-64 object-cover mb-4">
            @endif
            <h3 class="text-2xl font-semibold">{{ $product->name }}</h3>
            <p class="text-gray-600 mb-4">{{ $product->description }}</p>
            <p class="text-green-600 font-bold text-xl">${{ $product->price }}</p>
            <p class="text-sm text-gray-500">By: @if($product->user) {{ $product->user->name }} @else Unknown @endif</p>
            <a href="{{ route('home') }}" class="text-blue-500">Back to Products</a>
            @php $canModify = auth()->check() && (auth()->user()->is_admin || auth()->id() == $product->user_id); @endphp
            @if($canModify)
                <a href="{{ route('products.edit', $product) }}" class="text-indigo-600 ml-4">Edit</a>
                <form action="{{ route('products.destroy', $product) }}" method="POST" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-red-600 ml-2">Delete</button>
                </form>
            @endif
            @if(auth()->check() && auth()->id() != $product->user_id && $product->user && auth()->user()->balance >= $product->price)
                <form action="{{ route('cart.add', $product) }}" method="POST" class="inline ml-4">
                    @csrf
                    <button type="submit" class="bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-2 px-4 rounded">Add to Cart</button>
                </form>
            @endif
            {{-- Buy Now removed: use cart/checkout flow instead --}}
        </div>
    </div>
</x-public-layout>