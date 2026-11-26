<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class MahasiswaController extends Controller
{
    public function index()
    {
        // Mengambil data mahasiswa dari database laravelproject
        $mahasiswa = DB::table('mahasiswa')->pluck('nama');

        return view('pages.mahasiswa', [
            'mahasiswa' => $mahasiswa,
        ]);
    }
}
