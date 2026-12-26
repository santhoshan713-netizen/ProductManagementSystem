<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">Product Details</h2>
    </x-slot>

    <div class="py-10">
        <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">
            <div class="grid overflow-hidden rounded-xl bg-white shadow md:grid-cols-2">
                @if ($product->image_path)
                    <img src="{{ asset('storage/' . $product->image_path) }}" alt="{{ $product->title }}"
                        class="h-80 w-full object-cover md:h-full">
                @else
                    <div class="flex h-80 items-center justify-center bg-blue-50 text-blue-400">
                        No image
                    </div>
                @endif

                <div class="flex flex-col p-6">
                    <h3 class="text-2xl font-bold text-gray-900">{{ $product->title }}</h3>
                    <p class="mt-2 text-2xl font-bold text-blue-700">
                        Rs. {{ number_format($product->price, 2) }}
                    </p>
                    <p class="mt-4 flex-1 whitespace-pre-line text-gray-600">{{ $product->description }}</p>

                    <div class="mt-6 flex items-center gap-4 border-t pt-4 text-sm font-medium">
                        @can('edit products')
                            <a href="{{ url('/products/' . $product->id . '/edit') }}"
                                class="rounded-lg bg-blue-700 px-4 py-2 text-white hover:bg-blue-800">Edit</a>
                        @endcan
                        <a href="{{ route('products.index') }}" class="text-gray-600 hover:underline">
                            Back to products
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>