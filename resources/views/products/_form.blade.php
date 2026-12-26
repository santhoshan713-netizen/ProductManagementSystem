@csrf

<div class="space-y-6">
    <div>
        <x-input-label for="title" value="Title" />
        <x-text-input id="title" name="title" type="text" class="mt-1 block w-full"
            :value="old('title', $product->title ?? '')" required />
        <x-input-error :messages="$errors->get('title')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="description" value="Description" />
        <textarea id="description" name="description" rows="4"
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">{{ old('description', $product->description ?? '') }}</textarea>
        <x-input-error :messages="$errors->get('description')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="price" value="Price (Rs.)" />
        <x-text-input id="price" name="price" type="number" step="0.01" min="0" class="mt-1 block w-full"
            :value="old('price', $product->price ?? '')" required />
        <x-input-error :messages="$errors->get('price')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="image" value="Image (JPG, PNG or WEBP, up to 2 MB)" />

        <img id="preview" alt="Image preview"
            src="{{ !empty($product->image_path) ? asset('storage/' . $product->image_path) : '' }}"
            class="mt-2 h-40 rounded-lg object-cover {{ empty($product->image_path) ? 'hidden' : '' }}">

        <input id="image" name="image" type="file" accept="image/jpeg,image/png,image/webp"
            class="mt-2 block w-full text-sm text-gray-600">
        <x-input-error :messages="$errors->get('image')" class="mt-2" />
    </div>

    <div class="flex items-center gap-4">
        <button class="rounded-lg bg-blue-700 px-5 py-2 text-sm font-semibold text-white hover:bg-blue-800">
            Save
        </button>
        <a href="{{ route('products.index') }}" class="text-sm text-gray-600 hover:underline">Cancel</a>
    </div>
</div>

<script>
    document.getElementById('image').addEventListener('change', function () {
        const preview = document.getElementById('preview');

        if (this.files[0]) {
            preview.src = URL.createObjectURL(this.files[0]);
            preview.classList.remove('hidden');
        }
    });
</script>