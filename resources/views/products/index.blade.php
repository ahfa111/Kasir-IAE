<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Products') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                <a href="{{ route('products.create') }}" class="inline-block mb-4 bg-blue-500 text-white px-4 py-2 rounded shadow hover:bg-blue-600 font-semibold">+ Add Product</a>
                
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50 border-b">
                            <th class="py-3 px-4">Image</th>
                            <th class="py-3 px-4">Name</th>
                            <th class="py-3 px-4">Price</th>
                            <th class="py-3 px-4">Stock</th>
                            <th class="py-3 px-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($products as $product)
                        <tr class="hover:bg-gray-50 border-b">
                            <td class="py-2 px-4">
                                @if($product->image)
                                    <img src="{{ asset('storage/' . $product->image) }}" class="h-12 w-12 object-cover rounded shadow">
                                @else
                                    <div class="h-12 w-12 bg-gray-200 rounded flex items-center justify-center text-xs text-gray-500">No Img</div>
                                @endif
                            </td>
                            <td class="py-2 px-4 font-medium">{{ $product->name }}</td>
                            <td class="py-2 px-4 text-green-600 font-semibold">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                            <td class="py-2 px-4">{{ $product->stock }}</td>
                            <td class="py-2 px-4 flex items-center space-x-3">
                                <a href="{{ route('products.edit', $product->id) }}" class="text-blue-500 hover:text-blue-700 font-semibold">Edit</a>
                                <form action="{{ route('products.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Silahkan konfirmasi untuk hapus data?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-500 hover:text-red-700 font-semibold">Delete</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
