<x-public-layout>
    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
        <div class="p-6 text-gray-900">
            @auth
                <a href="{{ route('products.create') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded mb-4 inline-block">Add Product</a>
                <p class="mb-4">Your Balance: ${{ auth()->user()->balance }}</p>
                @if(auth()->user()->is_admin)
                    <a href="{{ route('admin.dashboard') }}" class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded mb-4 inline-block ml-4">Admin Panel</a>
                @endif
            @endauth
            <h1 class="text-3xl font-bold mb-8">Available Products</h1>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($products as $product)
                    <div class="bg-gray-100 p-4 rounded-lg">
                        @if($product->image)
                            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-48 object-cover mb-4">
                        @endif
                        <h3 class="text-lg font-semibold">{{ $product->name }}</h3>
                        <p class="text-gray-600">{{ $product->description }}</p>
                        <p class="text-green-600 font-bold">${{ $product->price }}</p>
                        <p class="text-sm text-gray-500">By: @if($product->user) {{ $product->user->name }} @else Unknown @endif</p>
                        <a href="{{ route('products.show', $product) }}" class="text-blue-500">View</a>
                        @php $canModify = auth()->check() && (auth()->user()->is_admin || auth()->id() == $product->user_id); @endphp
                        @if($canModify)
                            <a href="{{ route('products.edit', $product) }}" class="text-indigo-600 ml-2">Edit</a>
                            <form action="{{ route('products.destroy', $product) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 ml-2">Delete</button>
                            </form>
                        @endif
                        @if(auth()->check() && auth()->id() != $product->user_id && $product->user && auth()->user()->balance >= $product->price)
                            <form action="{{ route('cart.add', $product) }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-1 px-2 rounded ml-2">Add to Cart</button>
                            </form>
                        @endif
                        {{-- Buy button removed: use cart/checkout flow instead --}}
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</x-public-layout>