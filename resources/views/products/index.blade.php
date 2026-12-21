@extends('layouts.app')

@section('title', 'Products')

@section('content')
    <div class="bg-white shadow-sm rounded-lg border border-gray-200 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
            <h1 class="text-lg font-semibold text-gray-800">Products</h1>
            <span class="text-sm text-gray-500">Total: {{ $products->total() }}</span>
        </div>

        @if ($products->isEmpty())
            <div class="p-8 text-center text-gray-500">
                No products found. <a href="{{ route('products.create') }}" class="text-indigo-600 hover:underline">Create one</a>.
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-200 text-xs uppercase text-gray-500">
                            <th class="px-6 py-3">Name</th>
                            <th class="px-6 py-3">Price</th>
                            <th class="px-6 py-3">Stock</th>
                            <th class="px-6 py-3 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 text-sm">
                        @foreach ($products as $product)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 font-medium text-gray-900">
                                    <a href="{{ route('products.show', $product) }}" class="hover:text-indigo-600">
                                        {{ $product->name }}
                                    </a>
                                </td>
                                <td class="px-6 py-4 text-gray-700">${{ number_format($product->price, 2) }}</td>
                                <td class="px-6 py-4 text-gray-700">{{ $product->stock }}</td>
                                <td class="px-6 py-4 text-right space-x-2">
                                    <a href="{{ route('products.show', $product) }}" class="text-gray-600 hover:text-gray-900">View</a>
                                    <a href="{{ route('products.edit', $product) }}" class="text-indigo-600 hover:text-indigo-900">Edit</a>
                                    <form action="{{ route('products.destroy', $product) }}" method="POST" class="inline" onsubmit="return confirm('Delete this product?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-900">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="px-6 py-4 border-t border-gray-200">
                {{ $products->links() }}
            </div>
        @endif
    </div>
@endsection
