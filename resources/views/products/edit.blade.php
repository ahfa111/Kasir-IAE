<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Product') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="mb-4">
                        <label class="block text-sm font-medium">Name</label>
                        <input type="text" name="name" value="{{ $product->name }}" class="mt-1 block w-full rounded shadow-sm border-gray-300" required>
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium">Price (Rp)</label>
                        <input type="number" name="price" value="{{ $product->price }}" class="mt-1 block w-full rounded shadow-sm border-gray-300" required>
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium">Stock</label>
                        <input type="number" name="stock" value="{{ $product->stock }}" class="mt-1 block w-full rounded shadow-sm border-gray-300" required>
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium">Product Image (Optional)</label>
                        @if($product->image)
                            <div class="mb-2"><img src="{{ asset('storage/' . $product->image) }}" class="h-20 rounded"></div>
                        @endif
                        <input type="file" name="image" class="mt-1 block w-full">
                    </div>
                    <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">Update</button>
                    <a href="{{ route('products.index') }}" class="ml-2 text-gray-600">Cancel</a>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
