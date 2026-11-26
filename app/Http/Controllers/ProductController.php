<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    // Menampilkan daftar produk
    public function index()
    {
        $data_toko = [
            'nama_toko'   => 'Tulis Nama Kamu',
            'alamat_toko' => 'Jl. Terus Jadian Kagak',
            'status_toko' => 'Belum Pasti'
        ];

        $data_produk = Product::all();

        return view('pages.product.show', compact('data_toko', 'data_produk'));
    }

    // Menampilkan halaman form tambah produk
    public function addProduct()
    {
        $data_kategori = DB::table('category_product')->get();

        return view('pages.product.addProduct', compact('data_kategori'));
    }

    // Menyimpan data produk baru dengan validasi
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name_product'  => 'required|min:4|max:20',
            'stock_product' => 'required|integer|min:0',
            'price_product' => 'required|integer|min:0',
            'desc_product'  => 'required',
            'id_category'   => 'required',
        ]);

        Product::create($validated);

        return redirect('/product')->with('success', 'Produk berhasil ditambahkan!');
    }

    // Menampilkan detail produk berdasarkan ID
    public function show($id)
    {
        $product = Product::findOrFail($id);

        return view('pages.product.detailProduct', compact('product'));
    }

    // Menampilkan form edit produk
    public function edit($id)
    {
        $product = Product::findOrFail($id);
        $data_kategori = DB::table('category_product')->get();

        return view('pages.product.editProduct', compact('product', 'data_kategori'));
    }

    // Memperbarui data produk di database
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'name_product'  => 'required|min:4|max:20',
            'stock_product' => 'required|integer|min:0',
            'price_product' => 'required|integer|min:0',
            'desc_product'  => 'required',
            'id_category'   => 'required',
        ]);

        $product = Product::findOrFail($id);
        $product->update($validated);

        return redirect('/product')->with('success', 'Data Berhasil Diupdate');
    }

    // Menghapus data produk
    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        $product->delete();

        return redirect('/product')->with('success', 'Data Berhasil Dihapus');
    }
}
