<div class="mb-3">
    <label for="name" class="form-label">Nama Produk</label>
    <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $product->name ?? '') }}">
    @error('name')
        <div class="text-danger">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="price" class="form-label">Harga</label>
    <input type="number" class="form-control" id="price" name="price" value="{{ old('price', $product->price ?? '') }}" step="0.01">
    @error('price')
        <div class="text-danger">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="description" class="form-label">Deskripsi</label>
    <textarea class="form-control" id="description" name="description" rows="3">{{ old('description', $product->description ?? '') }}</textarea>
    @error('description')
        <div class="text-danger">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="image" class="form-label">Foto Produk</label>
    <input class="form-control" type="file" id="image" name="image">
    @error('image')
        <div class="text-danger">{{ $message }}</div>
    @enderror
    @if(isset($product) && $product->image)
        <img src="{{ Storage::url($product->image) }}" alt="Foto Saat Ini" class="mt-2 img-thumbnail" style="width: 150px;">
    @endif
</div>

<button type="submit" class="btn btn-primary">Simpan Produk</button>