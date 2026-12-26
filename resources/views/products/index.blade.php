<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold text-gray-800">Products</h2>
            @can('create products')
                <a href="{{ url('/products/create') }}"
                    class="rounded-lg bg-blue-700 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-800">
                    + Add Product
                </a>
            @endcan
            @role('Viewer')
                <span class="text-sm text-gray-500">Read-only access</span>
            @endrole
        </div>
    </x-slot>

    <div class="py-10">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-6 rounded-lg bg-green-100 px-4 py-3 text-green-800">
                    {{ session('success') }}
                </div>
            @endif

            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @forelse ($products as $product)
                    <div class="flex flex-col overflow-hidden rounded-xl bg-white shadow">
                        @if ($product->image_path)
                            <img src="{{ asset('storage/' . $product->image_path) }}" alt="{{ $product->title }}"
                                class="h-48 w-full object-cover">
                        @else
                            <div class="flex h-48 items-center justify-center bg-blue-50 text-blue-400">
                                No image
                            </div>
                        @endif

                        <div class="flex flex-1 flex-col p-5">
                            <h3 class="text-lg font-semibold text-gray-900">{{ $product->title }}</h3>
                            <p class="mt-1 flex-1 text-sm text-gray-600">
                                {{ Str::limit($product->description, 80) }}
                            </p>
                            <p class="mt-3 text-xl font-bold text-blue-700">
                                Rs. {{ number_format($product->price, 2) }}
                            </p>

                            <div class="mt-4 flex items-center gap-4 border-t pt-4 text-sm font-medium">
                                <a href="{{ url('/products/' . $product->id) }}"
                                    class="text-gray-700 hover:underline">View</a>
                                @can('edit products')
                                    <a href="{{ url('/products/' . $product->id . '/edit') }}"
                                        class="text-blue-700 hover:underline">Edit</a>
                                @endcan
                                @can('delete products')
                                    <form method="POST" action="{{ url('/products/' . $product->id) }}"
                                        class="ml-auto" onsubmit="return confirm('Delete this product?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="text-red-600 hover:underline">Delete</button>
                                    </form>
                                @endcan
                            </div>
                        </div>
                    </div>
                @empty
                    <p class="text-gray-600">No products yet.</p>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>