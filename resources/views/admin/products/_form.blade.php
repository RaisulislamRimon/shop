<div class="form-grid">
    <div class="field">
        <label for="name">Product name</label>
        <input id="name" type="text" name="name" value="{{ old('name', $product?->name) }}" required autofocus>
    </div>

    <div class="field">
        <label for="category_id">Category</label>
        <select id="category_id" name="category_id">
            <option value="">Uncategorised</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected((int) old('category_id', $product?->category_id) === $category->id)>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="field">
        <label for="price">Price ({{ config('shop.currency') }})</label>
        <input id="price" type="number" name="price" step="0.01" min="0"
               value="{{ old('price', $product?->price) }}" required>
    </div>

    <div class="field">
        <label for="stock">Stock quantity</label>
        <input id="stock" type="number" name="stock" min="0"
               value="{{ old('stock', $product?->stock ?? 0) }}" required>
    </div>
</div>

<div class="field">
    <label for="description">Description</label>
    <textarea id="description" name="description" required>{{ old('description', $product?->description) }}</textarea>
</div>

<div class="field">
    <label for="image">Product image</label>
    <input id="image" type="file" name="image" accept="image/jpeg,image/png,image/webp">
    <p class="hint">JPG, PNG or WebP, up to 2 MB. Leave empty to keep the current image.</p>

    @if ($product?->image)
        <div class="image-preview">
            <img src="{{ $product->imageUrl() }}" alt="{{ $product->name }}">
            <span class="muted small">Current image</span>
        </div>
    @endif
</div>

<div class="field">
    <label class="checkbox-field">
        <input type="checkbox" name="is_active" value="1" @checked((bool) old('is_active', $product?->is_active ?? true))>
        Visible in the shop
    </label>
</div>
