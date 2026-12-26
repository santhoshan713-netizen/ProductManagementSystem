<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">Edit Product</h2>
    </x-slot>

    <div class="py-10">
        <div class="mx-auto max-w-2xl px-4 sm:px-6 lg:px-8">
            <form method="POST" action="{{ url('/products/' . $product->id) }}" enctype="multipart/form-data"
                class="rounded-xl bg-white p-6 shadow">
                @method('PUT')
                @include('products._form')
            </form>
        </div>
    </div>
</x-app-layout>