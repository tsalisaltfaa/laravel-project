@extends('layouts.master')

@section('content')

<h1>Daftar Kategori</h1>
<hr>

<div class="card">
    <div class="card-header">
        Kategori Kami
    </div>

    <div class="card-body">
        <table class="table table-striped table-bordered align-middle">
            <thead>
                <tr>
                    <th scope="col" style="width: 60px;">No</th>
                    <th scope="col">Nama Kategori</th>
                    <th scope="col">Deskripsi</th>
                    <th scope="col" style="width: 150px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($categories as $cat)
                <tr>
                    <th scope="row">{{ $loop->iteration }}</th>
                    <td>{{ $cat->category_name }}</td>
                    <td>{{ $cat->description }}</td>
                    <td>
                        <button type="button" class="btn btn-warning btn-sm">Edit</button>
                        <button type="button" class="btn btn-danger btn-sm">Hapus</button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center">Belum ada data kategori.</td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <div class="mt-3 text-muted">
            <p class="mb-1">Halaman : {{ $categories->currentPage() }}</p>
            <p class="mb-1">Jumlah Data : {{ $categories->total() }}</p>
            <p class="mb-0">Data Per Halaman : {{ $categories->perPage() }}</p>
        </div>
    </div>
</div>

@endsection
