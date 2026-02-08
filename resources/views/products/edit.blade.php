<x-public-layout>
    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
        <div class="p-6 text-gray-900">
            <h1 class="text-2xl font-bold mb-4">Edit Product</h1>

            <form method="POST" action="{{ route('products.update', $product) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div>
                    <x-input-label for="name" :value="__('Name')" />
                    <x-text-input id="name" name="name" class="block mt-1 w-full" value="{{ old('name', $product->name) }}" required />
                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
                </div>

                <div class="mt-4">
                    <x-input-label for="description" :value="__('Description')" />
                    <textarea id="description" name="description" class="block mt-1 w-full border rounded-md">{{ old('description', $product->description) }}</textarea>
                    <x-input-error :messages="$errors->get('description')" class="mt-2" />
                </div>

                <div class="mt-4">
                    <x-input-label for="price" :value="__('Price')" />
                    <x-text-input id="price" name="price" class="block mt-1 w-full" value="{{ old('price', $product->price) }}" required />
                    <x-input-error :messages="$errors->get('price')" class="mt-2" />
                </div>

                <div class="mt-4">
                    <x-input-label for="image" :value="__('Image')" />
                    <input id="image" name="image" type="file" class="block mt-1 w-full" />
                    <x-input-error :messages="$errors->get('image')" class="mt-2" />
                </div>

                <div class="mt-6">
                    <x-primary-button class="w-full">{{ __('Update Product') }}</x-primary-button>
                </div>
            </form>

            <form method="POST" action="{{ route('products.destroy', $product) }}" class="mt-4">
                @csrf
                @method('DELETE')
                <button type="submit" class="bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-4 rounded">Delete Product</button>
            </form>
        </div>
    </div>
</x-public-layout>
