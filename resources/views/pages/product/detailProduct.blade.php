@extends('layouts.master')

@section('content')

<h1>Detail Produk</h1>
<hr>

<div class="card">
    <div class="card-header bg-info text-white">
        Detail: {{ $product->name_product }}
    </div>
    <div class="card-body">
        <table class="table table-bordered">
            <tr>
                <th style="width: 200px;">ID Produk</th>
                <td>{{ $product->id }}</td>
            </tr>
            <tr>
                <th>Nama Produk</th>
                <td>{{ $product->name_product }}</td>
            </tr>
            <tr>
                <th>Stok</th>
                <td>{{ $product->stock_product }}</td>
            </tr>
            <tr>
                <th>Harga</th>
                <td>Rp. {{ number_format($product->price_product, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <th>Deskripsi</th>
                <td>{{ $product->desc_product }}</td>
            </tr>
            <tr>
                <th>ID Kategori</th>
                <td>{{ $product->id_category }}</td>
            </tr>
            <tr>
                <th>Dibuat Pada</th>
                <td>{{ $product->created_at }}</td>
            </tr>
        </table>

        <a href="/product/{{ $product->id }}/edit" class="btn btn-warning">Edit Data</a>
        <a href="/product" class="btn btn-secondary">Kembali</a>
    </div>
</div>

@endsection
