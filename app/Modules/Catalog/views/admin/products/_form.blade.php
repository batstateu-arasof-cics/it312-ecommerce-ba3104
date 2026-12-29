<div class="space-y-4">
    <div>
        <label for="name" class="block text-sm font-medium mb-1">Product Name</label>
        <input type="text" name="name" id="name" value="{{ old('name', $product->name ?? '') }}" required
               class="w-full border rounded px-3 py-2 text-sm @error('name') border-red-500 @enderror">
        @error('name') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="category_id" class="block text-sm font-medium mb-1">Category</label>
        <select name="category_id" id="category_id" required
                class="w-full border rounded px-3 py-2 text-sm @error('category_id') border-red-500 @enderror">
            <option value="">Select a category</option>
            @foreach ($categories as $cat)
                <option value="{{ $cat->id }}" {{ (int) old('category_id', $product->category_id ?? 0) === $cat->id ? 'selected' : '' }}>
                    {{ $cat->name }}
                </option>
            @endforeach
        </select>
        @error('category_id') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
    </div>

    <div class="grid grid-cols-2 gap-4">
        <div>
            <label for="price" class="block text-sm font-medium mb-1">Price (₱)</label>
            <input type="number" name="price" id="price" step="0.01" min="0.01"
                   value="{{ old('price', $product->price ?? '') }}" required
                   class="w-full border rounded px-3 py-2 text-sm @error('price') border-red-500 @enderror">
            @error('price') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="stock" class="block text-sm font-medium mb-1">Stock</label>
            <input type="number" name="stock" id="stock" min="0"
                   value="{{ old('stock', $product->stock ?? 0) }}" required
                   class="w-full border rounded px-3 py-2 text-sm @error('stock') border-red-500 @enderror">
            @error('stock') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
        </div>
    </div>

    <div>
        <label for="description" class="block text-sm font-medium mb-1">Description</label>
        <textarea name="description" id="description" rows="4"
                  class="w-full border rounded px-3 py-2 text-sm @error('description') border-red-500 @enderror">{{ old('description', $product->description ?? '') }}</textarea>
        @error('description') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
    </div>
</div>
