@if ($errors->any())
  <div role="alert" style="border-color:#ef4444;color:#fca5a5;background:rgba(239,68,68,.12)">
    Please fix the errors below.
  </div>
@endif

<div>
  <label for="name">Name</label>
  <input type="text" id="name" name="name" value="{{ old('name', $product->name ?? '') }}">
  @error('name') <span class="field-error">{{ $message }}</span> @enderror
</div>

<div>
  <label for="category">Category</label>
  <input type="text" id="category" name="category" list="cats" value="{{ old('category', $product->category ?? '') }}">
  <datalist id="cats">
    <option value="Upgrades"><option value="Accessories"><option value="Cellphone Repair">
    <option value="Maintenance"><option value="Diagnostics">
  </datalist>
  @error('category') <span class="field-error">{{ $message }}</span> @enderror
</div>

<div>
  <label for="description">Description</label>
  <textarea id="description" name="description">{{ old('description', $product->description ?? '') }}</textarea>
  @error('description') <span class="field-error">{{ $message }}</span> @enderror
</div>

<div>
  <label for="price">Price (₱)</label>
  <input type="number" step="0.01" id="price" name="price" value="{{ old('price', $product->price ?? '') }}">
  @error('price') <span class="field-error">{{ $message }}</span> @enderror
</div>
