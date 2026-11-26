@extends('layouts.master')

@section('content')

@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<h1>Daftar produk kami</h1>
<hr>

<a href="/product/addProduct" class="btn btn-primary mb-3">
    Tambah Data
</a>

<div class="card">
    <div class="card-header">
        Produk Kami
    </div>

    <div class="alert alert-primary m-3">
        <b>Nama Toko : </b> {{$data_toko['nama_toko']}}
        <br>
        <b>Alamat Toko : </b> {{$data_toko['alamat_toko']}}
        <br>
        <b>Status Toko : </b> {{$data_toko['status_toko']}}
    </div>

    <div class="card-body">
        <table class="table table-striped table-bordered text-center align-middle">
            <thead>
                <tr>
                    <th scope="col">No</th>
                    <th scope="col">Nama Produk</th>
                    <th scope="col">Stok</th>
                    <th scope="col">Harga</th>
                    <th scope="col">Deskripsi</th>
                    <th scope="col" style="width: 120px;">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($data_produk as $item)
                <tr>
                    <th scope="row">{{ $loop->iteration }}</th>
                    <td class="text-start">{{ $item->name_product }}</td>
                    <td>{{ $item->stock_product }}</td>
                    <td>Rp. {{ number_format($item->price_product, 0, ',', '.') }}</td>
                    <td class="text-start">{{ $item->desc_product }}</td>
                    <td>
                        <div class="d-grid gap-1" style="max-width: 100px; margin: auto;">
                            <!-- Tombol Hapus memicu Modal -->
                            <button type="button" class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#deleteModal{{ $item->id }}">
                                Hapus
                            </button>

                            <!-- Tombol Edit -->
                            <a href="/product/{{ $item->id }}/edit" class="btn btn-warning btn-sm">
                                Edit
                            </a>

                            <!-- Tombol Detail -->
                            <a href="/product/{{ $item->id }}" class="btn btn-info btn-sm text-white">
                                Detail
                            </a>
                        </div>

                        <!-- Modal Konfirmasi Hapus -->
                        <div class="modal fade" id="deleteModal{{ $item->id }}" tabindex="-1" aria-labelledby="deleteModalLabel{{ $item->id }}" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header bg-danger text-white">
                                        <h5 class="modal-title" id="deleteModalLabel{{ $item->id }}">KONFIRMASI ULANG !!!</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body text-start">
                                        Apakah Anda yakin ingin menghapus produk <strong>{{ $item->name_product }}</strong>?
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                        <form action="/product/{{ $item->id }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger">Hapus</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center">Belum ada data produk.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
