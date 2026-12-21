@extends('layouts.app')

@section('title', $product->name)

@section('content')
    <div class="bg-white shadow-sm rounded-lg border border-gray-200 p-6 max-w-2xl mx-auto">
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-xl font-semibold text-gray-800">{{ $product->name }}</h1>
            <a href="{{ route('products.edit', $product) }}" class="text-sm text-indigo-600 hover:underline">Edit</a>
        </div>

        <dl class="space-y-4 text-sm">
            <div>
                <dt class="text-gray-500 font-medium">Description</dt>
                <dd class="mt-1 text-gray-800">{{ $product->description ?: 'No description provided.' }}</dd>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <dt class="text-gray-500 font-medium">Price</dt>
                    <dd class="mt-1 text-gray-800 font-semibold">${{ number_format($product->price, 2) }}</dd>
                </div>

                <div>
                    <dt class="text-gray-500 font-medium">Stock</dt>
                    <dd class="mt-1 text-gray-800 font-semibold">{{ $product->stock }}</dd>
                </div>
            </div>
        </dl>

        <div class="mt-6 pt-4 border-t border-gray-200">
            <a href="{{ route('products.index') }}" class="text-sm text-gray-600 hover:text-gray-900">&larr; Back to Products</a>
        </div>
    </div>
@endsection
