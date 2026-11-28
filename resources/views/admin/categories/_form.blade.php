<div class="field">
    <label for="name">Category name</label>
    <input id="name" type="text" name="name" value="{{ old('name', $category?->name) }}" required autofocus>
    <p class="hint">The URL slug is generated automatically.</p>
</div>
