@extends('layouts.master')

@section('content')

<h1>Edit Produk</h1>
<hr>

@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="card">
    <div class="card-header bg-warning">
        Form Edit Produk: <strong>{{ $product->name_product }}</strong>
    </div>

    <div class="card-body">
        <form action="/product/{{ $product->id }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Nama Produk</label>
                <input type="text" name="name_product" value="{{ old('name_product', $product->name_product) }}"
                    class="form-control @error('name_product') is-invalid @enderror" required>
                @error('name_product')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Stok</label>
                <input type="number" name="stock_product" value="{{ old('stock_product', $product->stock_product) }}"
                    class="form-control @error('stock_product') is-invalid @enderror" required>
                @error('stock_product')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Harga</label>
                <input type="number" name="price_product" value="{{ old('price_product', $product->price_product) }}"
                    class="form-control @error('price_product') is-invalid @enderror" required>
                @error('price_product')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Deskripsi</label>
                <textarea name="desc_product" class="form-control @error('desc_product') is-invalid @enderror"
                    rows="3" required>{{ old('desc_product', $product->desc_product) }}</textarea>
                @error('desc_product')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Kategori</label>
                <select name="id_category" class="form-control @error('id_category') is-invalid @enderror" required>
                    <option value="">-- Pilih Kategori --</option>
                    @foreach ($data_kategori as $kategori)
                        <option value="{{ $kategori->id_category }}" {{ old('id_category', $product->id_category) == $kategori->id_category ? 'selected' : '' }}>
                            {{ $kategori->category_name }}
                        </option>
                    @endforeach
                </select>
                @error('id_category')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary">
                Update Data
            </button>

            <a href="/product" class="btn btn-secondary">
                Kembali
            </a>
        </form>
    </div>
</div>

@endsection
