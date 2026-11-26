@extends('layouts.master')

@section('content')

<h1>Tambah Produk</h1>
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
    <div class="card-header">
        Form Tambah Produk
    </div>

    <div class="card-body">
        <form action="/product/store" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Nama Produk</label>
                <input type="text" name="name_product" value="{{ old('name_product') }}"
                    class="form-control @error('name_product') is-invalid @enderror" placeholder="Masukkan nama produk">
                @error('name_product')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Stok</label>
                <input type="number" name="stock_product" value="{{ old('stock_product') }}"
                    class="form-control @error('stock_product') is-invalid @enderror" placeholder="Masukkan jumlah stok">
                @error('stock_product')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Harga</label>
                <input type="number" name="price_product" value="{{ old('price_product') }}"
                    class="form-control @error('price_product') is-invalid @enderror" placeholder="Masukkan harga produk">
                @error('price_product')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Deskripsi</label>
                <textarea name="desc_product" class="form-control @error('desc_product') is-invalid @enderror"
                    rows="3" placeholder="Masukkan deskripsi produk">{{ old('desc_product') }}</textarea>
                @error('desc_product')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Kategori</label>
                <select name="id_category" class="form-control @error('id_category') is-invalid @enderror">
                    <option value="">-- Pilih Kategori --</option>
                    @foreach ($data_kategori as $kategori)
                        <option value="{{ $kategori->id_category }}" {{ old('id_category') == $kategori->id_category ? 'selected' : '' }}>
                            {{ $kategori->category_name }}
                        </option>
                    @endforeach
                </select>
                @error('id_category')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary">
                Simpan Produk
            </button>

            <a href="/product" class="btn btn-secondary">
                Kembali
            </a>
        </form>
    </div>
</div>

@endsection
