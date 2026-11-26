<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CategoryController extends Controller
{
    /**
     * Menampilkan daftar kategori produk
     */
    public function index()
    {
        $categories = DB::table('category_product')->paginate(5);

        return view('pages.category.index', compact('categories'));
    }

    public function create()
    {
        return view('pages.category.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'category_name' => 'required',
            'description'   => 'required',
        ]);

        DB::table('category_product')->insert([
            'category_name' => $request->category_name,
            'description'   => $request->description,
            'created_at'    => now(),
            'updated_at'    => now(),
        ]);

        return redirect('/category')->with('success', 'Kategori berhasil ditambahkan!');
    }

    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        $category = DB::table('category_product')->where('id_category', $id)->first();
        return view('pages.category.edit', compact('category'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'category_name' => 'required',
            'description'   => 'required',
        ]);

        DB::table('category_product')->where('id_category', $id)->update([
            'category_name' => $request->category_name,
            'description'   => $request->description,
            'updated_at'    => now(),
        ]);

        return redirect('/category')->with('success', 'Kategori berhasil diperbarui!');
    }

    public function destroy(string $id)
    {
        DB::table('category_product')->where('id_category', $id)->delete();
        return redirect('/category')->with('success', 'Kategori berhasil dihapus!');
    }
}
